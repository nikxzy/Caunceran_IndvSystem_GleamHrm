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
     * Show the Integration Logs page across Marchie, Angel, Jade, and Crisel.
     */
    public function index(Request $request)
    {
        $requestedTab = $request->get('tab');
        $tabMap = [
            'brew'     => 'marchie',
            'marchie'  => 'marchie',
            'catalog'  => 'angel',
            'angel'    => 'angel',
            'quickbuy' => 'jade',
            'ordering' => 'jade',
            'jade'     => 'jade',
            'utang'    => 'crisel',
            'crisel'   => 'crisel',
        ];
        $activeTab = $tabMap[$requestedTab] ?? 'marchie';

        $catalog = $this->laracarteCatalog($request->boolean('refresh'));
        $marchie = $this->marchieActivities();
        $ordering = $this->orderingLogs();
        $crisel = $this->criselUtangLogs();

        return view('admin.sales_integration.index', [
            'activeTab'          => $activeTab,
            'products'           => $catalog['products'],
            'catalogError'       => $catalog['error'],
            'catalogFetchedAt'   => $catalog['fetched_at'],
            'catalogUrl'         => $catalog['url'],
            'marchieActivities'  => $marchie['activities'],
            'marchieError'       => $marchie['error'],
            'quickbuyLogs'       => $ordering['activities'],
            'orderingLogs'       => $ordering['activities'],
            'quickbuyError'      => $ordering['error'],
            'orderingError'      => $ordering['error'],
            'quickbuyNotice'     => $ordering['notice'],
            'orderingNotice'     => $ordering['notice'],
            'quickbuyFallback'   => $ordering['fallback'],
            'quickbuyUrl'        => $ordering['url'],
            'orderingUrl'        => $ordering['url'],
            'salesInventoryLogs' => $crisel['activities'],
            'creditLogs'         => $crisel['activities'],
            'criselError'        => $crisel['error'],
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
        $url = substr($base, -9) === '/products' ? $base : ($base !== '' ? $base.'/products' : '');
        $token = config('services.laracarte.token');

        $result = [
            'products'   => [],
            'error'      => null,
            'url'        => $url,
            'fetched_at' => now(),
        ];

        if ($url === '') {
            $result['error'] = 'Laracarte POS URL is not configured.';
            return $result;
        }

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

        $rows = data_get($payload, 'data.data')
            ?? data_get($payload, 'data')
            ?? data_get($payload, 'products')
            ?? data_get($payload, 'items')
            ?? $payload;

        if (!is_array($rows)) {
            return [];
        }

        $products = [];

        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }

            $name = data_get($row, 'name') ?? data_get($row, 'item_name') ?? data_get($row, 'product_name');
            if (!$name) {
                continue;
            }

            $category = data_get($row, 'category.name') ?? data_get($row, 'category') ?? 'Uncategorized';
            $availability = data_get($row, 'availability') ?? data_get($row, 'status');

            if ($availability === null && array_key_exists('is_available', $row)) {
                $availability = $row['is_available'] ? 'available' : 'unavailable';
            }

            $products[] = [
                'name'         => (string) $name,
                'category'     => is_string($category) && $category !== '' ? $category : 'Uncategorized',
                'price'        => data_get($row, 'price') ?? data_get($row, 'unit_price'),
                'availability' => $availability ? (string) $availability : 'Unknown',
                'description'  => data_get($row, 'description'),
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
     * Fetch Ordering (Jade) activity from configured endpoint, with local fallback if needed.
     */
    protected function orderingLogs()
    {
        $url = rtrim((string) (config('services.ordering.stream_url') ?: config('services.quickbuy.stream_url')), '/');
        $token = config('services.ordering.token') ?: config('services.quickbuy.token');

        $result = [
            'activities' => [],
            'error'      => null,
            'notice'     => null,
            'fallback'   => false,
            'url'        => $url !== '' ? $url : null,
        ];

        if ($url !== '') {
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
                    $rows = data_get($payload, 'data.data')
                        ?? data_get($payload, 'data')
                        ?? data_get($payload, 'logs')
                        ?? data_get($payload, 'activities')
                        ?? data_get($payload, 'orders')
                        ?? $payload;

                    if (!is_array($rows)) {
                        continue;
                    }

                    foreach (array_slice($rows, 0, 25) as $row) {
                        if (!is_array($row)) {
                            continue;
                        }

                        $result['activities'][] = [
                            'staff'     => data_get($row, 'staff_name')
                                ?? data_get($row, 'full_name')
                                ?? data_get($row, 'customer_name')
                                ?? data_get($row, 'employee.full_name')
                                ?? data_get($row, 'user.name')
                                ?? 'Ordering',
                            'role'      => data_get($row, 'role')
                                ?? data_get($row, 'type')
                                ?? data_get($row, 'status')
                                ?? 'Order',
                            'details'   => data_get($row, 'action')
                                ?? data_get($row, 'details')
                                ?? data_get($row, 'description')
                                ?? data_get($row, 'notes')
                                ?? (data_get($row, 'total') !== null ? 'Total ₱'.number_format((float) data_get($row, 'total'), 2) : null)
                                ?? 'Activity recorded',
                            'timestamp' => data_get($row, 'timestamp')
                                ?? data_get($row, 'performed_at')
                                ?? data_get($row, 'created_at')
                                ?? data_get($row, 'date'),
                        ];
                    }

                    if (!empty($result['activities'])) {
                        $result['url'] = $endpoint;
                        return $result;
                    }
                } catch (Throwable $e) {
                    Log::warning('Ordering log fetch failed for '.$endpoint.': '.$e->getMessage());
                }
            }
        }

        return $this->orderingFallbackFeed($result);
    }

    protected function orderingFallbackFeed(array $result)
    {
        try {
            $orders = Order::with('client')->latest()->limit(10)->get();

            foreach ($orders as $order) {
                $client = $order->client ? $order->client->name : null;
                $total = $order->total_amount !== null
                    ? '₱'.number_format((float) $order->total_amount, 2)
                    : null;

                $result['activities'][] = [
                    'staff'     => $client ?: 'Ordering',
                    'role'      => $order->status ?: 'Order',
                    'details'   => trim('Order '.$order->order_number.($total ? ' • '.$total : '')),
                    'timestamp' => $order->created_at,
                ];
            }

            if (!empty($result['activities'])) {
                $result['fallback'] = true;
                $result['notice'] = 'External ordering endpoint did not return live rows; showing recent local orders.';
            } else {
                $result['error'] = 'No live Ordering records returned from the external endpoint and no local orders found.';
            }
        } catch (Throwable $e) {
            Log::warning('Ordering fallback feed failed: '.$e->getMessage());
            $result['error'] = 'Unable to load Ordering records right now.';
        }

        return $result;
    }

    /**
     * Fetch Crisel (Utang / Credit) feed if configured.
     */
    protected function criselUtangLogs()
    {
        $url = config('services.utang.stream_url') ?? config('services.credit.stream_url');
        $token = config('services.utang.token') ?? config('services.credit.token');

        if (empty($url)) {
            return ['activities' => [], 'error' => null];
        }

        try {
            $request = Http::timeout(10)->acceptJson();

            if (!empty($token)) {
                $request = $request->withToken($token);
            }

            $response = $request->get($url);

            if (!$response->successful()) {
                return [
                    'activities' => [],
                    'error'      => 'Utang service returned HTTP '.$response->status().'.',
                ];
            }

            $payload = $response->json();
            $rows = data_get($payload, 'data.data')
                ?? data_get($payload, 'data')
                ?? data_get($payload, 'credits')
                ?? data_get($payload, 'utang')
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
                    'staff'     => data_get($row, 'customer_name')
                        ?? data_get($row, 'account_name')
                        ?? data_get($row, 'name')
                        ?? 'Account',
                    'role'      => data_get($row, 'status')
                        ?? data_get($row, 'type')
                        ?? 'Credit',
                    'details'   => data_get($row, 'details')
                        ?? data_get($row, 'description')
                        ?? (data_get($row, 'balance') !== null ? 'Balance ₱'.number_format((float) data_get($row, 'balance'), 2) : null)
                        ?? 'Record synced',
                    'timestamp' => data_get($row, 'timestamp')
                        ?? data_get($row, 'created_at')
                        ?? data_get($row, 'updated_at'),
                ];
            }

            return ['activities' => $activities, 'error' => null];
        } catch (Throwable $e) {
            Log::warning('Utang feed fetch failed: '.$e->getMessage());

            return [
                'activities' => [],
                'error'      => 'Unable to reach the Utang feed right now.',
            ];
        }
    }

    /**
     * Brew & Bake (Marchie) staff activity feed.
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
            $rows = data_get($payload, 'data.data')
                ?? data_get($payload, 'data')
                ?? data_get($payload, 'activities')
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
                    'staff'     => data_get($row, 'staff_name')
                        ?? data_get($row, 'full_name')
                        ?? data_get($row, 'staff_on_duty')
                        ?? data_get($row, 'employee.full_name')
                        ?? data_get($row, 'user.name')
                        ?? 'Staff',
                    'role'      => data_get($row, 'role')
                        ?? data_get($row, 'designation')
                        ?? data_get($row, 'employee.designation')
                        ?? data_get($row, 'user.designation')
                        ?? 'Staff',
                    'details'   => data_get($row, 'action')
                        ?? data_get($row, 'details')
                        ?? data_get($row, 'activity')
                        ?? data_get($row, 'notes')
                        ?? data_get($row, 'description')
                        ?? 'Activity recorded',
                    'timestamp' => data_get($row, 'timestamp')
                        ?? data_get($row, 'performed_at')
                        ?? data_get($row, 'created_at')
                        ?? data_get($row, 'date'),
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