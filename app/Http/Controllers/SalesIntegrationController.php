<?php

namespace App\Http\Controllers;

use App\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SalesIntegrationController extends Controller
{
    protected const CATALOG_CACHE_KEY = 'sales-integration.laracarte.catalog';

    /**
     * Show the Sales & Inventory Integration Logs page.
     */
    public function index(Request $request)
    {
        $activeTab = in_array($request->get('tab'), ['brew', 'catalog', 'quickbuy'], true)
            ? $request->get('tab')
            : 'brew';

        $catalog = $this->laracarteCatalog($request->boolean('refresh'));
        $marchie = $this->marchieActivities();
        $quickbuy = $this->quickbuyLogs();

        return view('admin.sales_integration.index', [
            'activeTab'          => $activeTab,
            'products'           => $catalog['products'],
            'catalogError'       => $catalog['error'],
            'catalogFetchedAt'   => $catalog['fetched_at'],
            'catalogUrl'         => $catalog['url'],
            'marchieActivities'  => $marchie['activities'],
            'marchieError'       => $marchie['error'],
            'quickbuyLogs'       => $quickbuy['activities'],
            'quickbuyError'      => $quickbuy['error'],
            'quickbuyNotice'     => $quickbuy['notice'],
            'quickbuyFallback'   => $quickbuy['fallback'],
            'quickbuyUrl'        => $quickbuy['url'],
        ]);
    }

    /**
     * Fetch the Laracarte POS catalog, caching successful responses.
     */
    protected function laracarteCatalog($forceRefresh = false)
    {
        if ($forceRefresh) {
            Cache::forget(self::CATALOG_CACHE_KEY);
        }

        $cached = Cache::get(self::CATALOG_CACHE_KEY);
        if ($cached) {
            return $cached;
        }

        $result = $this->fetchLaracarteCatalog();

        if (empty($result['error'])) {
            Cache::put(self::CATALOG_CACHE_KEY, $result, now()->addMinutes(10));
        }

        return $result;
    }

    /**
     * Call the Laracarte POS catalog endpoint and normalise the products.
     */
    protected function fetchLaracarteCatalog()
    {
        $base = rtrim((string) config('services.laracarte.catalog_url'), '/');
        // The configured URL is the API root (`.../api/v1`), which returns 404.
        // The catalog is served by the products resource.
        $url = substr($base, -9) === '/products' ? $base : $base.'/products';
        $token = config('services.laracarte.token');

        $result = [
            'products'   => [],
            'error'      => null,
            'url'        => $url,
            'fetched_at' => now(),
        ];

        try {
            $request = Http::timeout(15)->acceptJson();

            if (!empty($token)) {
                $request = $request->withToken($token);
            }

            $response = $request->get($url);

            if (!$response->successful()) {
                $result['error'] = 'Laracarte POS returned HTTP '.$response->status().'. Please try again shortly.';

                return $result;
            }

            $result['products'] = $this->parseCatalog($response->body(), $response->header('Content-Type'));

            if (empty($result['products'])) {
                $result['error'] = 'Connected to Laracarte POS, but no products were found in the catalog.';
            }
        } catch (Throwable $e) {
            Log::warning('Laracarte POS catalog fetch failed: '.$e->getMessage());

            $result['error'] = 'Unable to reach Laracarte POS right now. Please try again shortly.';
        }

        return $result;
    }

    /**
     * Laracarte serves an HTML catalog page, but accept a JSON payload too.
     */
    protected function parseCatalog($body, $contentType = null)
    {
        $trimmed = ltrim((string) $body);

        if (stripos((string) $contentType, 'json') !== false || strpos($trimmed, '{') === 0 || strpos($trimmed, '[') === 0) {
            $products = $this->parseCatalogJson($trimmed);

            if (!empty($products)) {
                return $products;
            }
        }

        return $this->parseCatalogHtml((string) $body);
    }

    protected function parseCatalogJson($body)
    {
        $payload = json_decode($body, true);

        if (!is_array($payload)) {
            return [];
        }

        $rows = $payload['data']['data']
            ?? $payload['data']
            ?? $payload['products']
            ?? $payload['items']
            ?? $payload;

        if (!is_array($rows)) {
            return [];
        }

        $products = [];

        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }

            $name = $row['name'] ?? $row['item_name'] ?? $row['product_name'] ?? null;
            if (!$name) {
                continue;
            }

            $category = $row['category']['name'] ?? $row['category'] ?? 'Uncategorized';
            $availability = $row['availability'] ?? $row['status'] ?? null;

            if ($availability === null && array_key_exists('is_available', $row)) {
                $availability = $row['is_available'] ? 'available' : 'unavailable';
            }

            $products[] = [
                'name'         => (string) $name,
                'category'     => is_string($category) && $category !== '' ? $category : 'Uncategorized',
                'price'        => $row['price'] ?? $row['unit_price'] ?? null,
                'availability' => $availability ? (string) $availability : 'Unknown',
                'description'  => $row['description'] ?? null,
            ];
        }

        return $products;
    }

    protected function parseCatalogHtml($html)
    {
        if (trim($html) === '' || !class_exists(\DOMDocument::class)) {
            return [];
        }

        $previous = libxml_use_internal_errors(true);

        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOWARNING | LIBXML_NOERROR);

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $xpath = new \DOMXPath($dom);
        $products = [];

        // The live catalog renders each product as a Bootstrap card.
        $cards = $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " card-body ")]');

        foreach ($cards as $card) {
            $name = trim($xpath->evaluate('string(.//h5[1])', $card));

            if ($name === '') {
                continue;
            }

            $category = trim($xpath->evaluate('string(.//h6[1])', $card));
            $category = trim(preg_replace('/^Category\s*:\s*/i', '', $category));

            $products[] = [
                'name'         => $name,
                'category'     => $category !== '' ? $category : 'Uncategorized',
                'price'        => trim($xpath->evaluate('string(.//*[contains(@class, "fw-bold")][1])', $card)),
                'availability' => trim($xpath->evaluate('string(.//*[contains(concat(" ", normalize-space(@class), " "), " badge ")][1])', $card)) ?: 'Unknown',
                'description'  => trim($xpath->evaluate('string(.//p[contains(@class, "card-text")][1])', $card)),
            ];
        }

        if (!empty($products)) {
            return $products;
        }

        // Fallback for catalog pages that render a plain table instead of cards.
        $rows = $xpath->query('//table//tbody/tr');

        foreach ($rows as $row) {
            $cells = $xpath->query('./td', $row);

            if ($cells->length < 2) {
                continue;
            }

            $products[] = [
                'name'         => trim($cells->item(0)->textContent),
                'category'     => trim($cells->item(1)->textContent) ?: 'Uncategorized',
                'price'        => $cells->length > 2 ? trim($cells->item(2)->textContent) : '',
                'availability' => $cells->length > 3 ? trim($cells->item(3)->textContent) : 'Unknown',
                'description'  => null,
            ];
        }

        return $products;
    }

    /**
     * Fetch QuickBuy integration activity.
     *
     * The configured base URL does not expose an activity resource, so several
     * resource paths are tried. When none respond, recent local order activity
     * is shown as a fallback feed instead of surfacing a 404.
     */
    protected function quickbuyLogs()
    {
        $url = rtrim((string) config('services.quickbuy.stream_url'), '/');
        $token = config('services.quickbuy.token');

        $result = [
            'activities' => [],
            'error'      => null,
            'notice'     => null,
            'fallback'   => false,
            'url'        => $url,
        ];

        if ($url === '') {
            return $this->quickbuyFallbackFeed($result);
        }

        $candidates = array_values(array_unique([
            $url,
            $url.'/orders',
            $url.'/sales',
            $url.'/transactions',
            $url.'/logs',
        ]));

        foreach ($candidates as $endpoint) {
            try {
                $request = Http::timeout(8)->acceptJson();

                if (!empty($token)) {
                    $request = $request->withToken($token);
                }

                $response = $request->get($endpoint);

                if (!$response->successful()) {
                    continue;
                }

                $payload = $response->json();
                $rows = $payload['data']['data']
                    ?? $payload['data']
                    ?? $payload['logs']
                    ?? $payload['activities']
                    ?? $payload['orders']
                    ?? $payload;

                if (!is_array($rows)) {
                    continue;
                }

                foreach (array_slice($rows, 0, 25) as $row) {
                    if (!is_array($row)) {
                        continue;
                    }

                    $result['activities'][] = [
                        'staff'     => $row['staff_name']
                            ?? $row['full_name']
                            ?? $row['customer_name']
                            ?? ($row['employee']['full_name'] ?? null)
                            ?? ($row['user']['name'] ?? null)
                            ?? 'QuickBuy',
                        'role'      => $row['role']
                            ?? $row['type']
                            ?? $row['status']
                            ?? 'Order',
                        'details'   => $row['action']
                            ?? $row['details']
                            ?? $row['description']
                            ?? $row['notes']
                            ?? (isset($row['total']) ? 'Total ₱'.number_format((float) $row['total'], 2) : null)
                            ?? 'Activity recorded',
                        'timestamp' => $row['timestamp']
                            ?? $row['performed_at']
                            ?? $row['created_at']
                            ?? $row['date']
                            ?? null,
                    ];
                }

                if (!empty($result['activities'])) {
                    $result['url'] = $endpoint;

                    return $result;
                }
            } catch (Throwable $e) {
                Log::warning('QuickBuy log fetch failed for '.$endpoint.': '.$e->getMessage());
            }
        }

        return $this->quickbuyFallbackFeed($result);
    }

    /**
     * Build a dynamic feed from recent local orders when QuickBuy is unreachable.
     */
    protected function quickbuyFallbackFeed(array $result)
    {
        $result['fallback'] = true;
        $result['notice'] = 'QuickBuy is not responding, so recent local order activity is shown as a fallback feed.';

        try {
            $orders = Order::with('client')->latest()->limit(10)->get();

            foreach ($orders as $order) {
                $client = $order->client ? $order->client->name : null;
                $total = $order->total_amount !== null
                    ? '₱'.number_format((float) $order->total_amount, 2)
                    : null;

                $result['activities'][] = [
                    'staff'     => $client ?: 'QuickBuy',
                    'role'      => $order->status ?: 'Order',
                    'details'   => trim('Order '.$order->order_number.($total ? ' • '.$total : '')),
                    'timestamp' => $order->created_at,
                ];
            }
        } catch (Throwable $e) {
            Log::warning('QuickBuy fallback feed failed: '.$e->getMessage());
        }

        return $result;
    }

    /**
     * Optional Brew & Bake (Marchie) staff activity feed.
     *
     * The original deployment hard-wired this feed, so it is exposed here via
     * BREW_BAKE_ACTIVITY_URL / BREW_BAKE_API_TOKEN instead of being hard-coded.
     */
    protected function marchieActivities()
    {
        $url = config('services.brew_bake.activity_url');

        if (empty($url)) {
            return ['activities' => [], 'error' => null];
        }

        try {
            $request = Http::timeout(10)->acceptJson();

            if ($token = config('services.brew_bake.token')) {
                $request = $request->withToken($token);
            }

            $response = $request->get($url);

            if (!$response->successful()) {
                return [
                    'activities' => [],
                    'error'      => 'Brew & Bake returned HTTP '.$response->status().'.',
                ];
            }

            $payload = $response->json();
            $rows = $payload['data']['data']
                ?? $payload['data']
                ?? $payload['activities']
                ?? $payload;

            if (!is_array($rows)) {
                return ['activities' => [], 'error' => null];
            }

            $activities = [];

            foreach (array_slice($rows, 0, 25) as $row) {
                if (!is_array($row)) {
                    continue;
                }

                $activities[] = [
                    'staff'     => $row['staff_name']
                        ?? $row['full_name']
                        ?? $row['staff_on_duty']
                        ?? ($row['employee']['full_name'] ?? null)
                        ?? ($row['user']['name'] ?? null)
                        ?? 'Staff',
                    'role'      => $row['role']
                        ?? $row['designation']
                        ?? ($row['employee']['designation'] ?? null)
                        ?? ($row['user']['designation'] ?? null)
                        ?? 'Staff',
                    'details'   => $row['action']
                        ?? $row['details']
                        ?? $row['activity']
                        ?? $row['notes']
                        ?? $row['description']
                        ?? 'Activity recorded',
                    'timestamp' => $row['timestamp']
                        ?? $row['performed_at']
                        ?? $row['created_at']
                        ?? $row['date']
                        ?? null,
                ];
            }

            return ['activities' => $activities, 'error' => null];
        } catch (Throwable $e) {
            Log::warning('Brew & Bake activity fetch failed: '.$e->getMessage());

            return [
                'activities' => [],
                'error'      => 'Unable to reach the Brew & Bake activity feed right now.',
            ];
        }
    }
}
