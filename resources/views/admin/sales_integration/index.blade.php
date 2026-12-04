@extends('layouts.master')

@section('content')
<div class="content-header pt-3">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
      <div>
        <h3 class="peams-page-title m-0">Sales &amp; Inventory Integration Logs</h3>
        <p class="text-muted small mb-0">Brew &amp; Bake sales activity and the live Laracarte POS catalog in one place</p>
      </div>
      <div class="d-flex flex-wrap align-items-center" style="gap: .5rem;">
        <span class="badge badge-soft-success"><i class="fas fa-plug mr-1"></i> Brew &amp; Bake API</span>
        <span class="badge badge-soft-{{ empty($catalogError) ? 'success' : 'danger' }}">
          <i class="fas fa-coffee mr-1"></i> Laracarte {{ empty($catalogError) ? 'Live' : 'Unavailable' }}
        </span>
        <span class="badge badge-soft-{{ !empty($quickbuyError) ? 'danger' : (!empty($quickbuyFallback) ? 'warning' : 'success') }}">
          <i class="fas fa-bolt mr-1"></i> QuickBuy {{ !empty($quickbuyError) ? 'Unavailable' : (!empty($quickbuyFallback) ? 'Fallback' : 'Live') }}
        </span>
      </div>
    </div>
  </div>
</div>

<div class="content">
  <div class="container-fluid">
    @include('layouts.partials.error-message')

    <ul class="nav nav-tabs peams-integration-tabs mb-3" role="tablist">
      <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'brew' ? 'active' : '' }}" id="brew-tab" data-toggle="tab" href="#brew-panel" role="tab" aria-controls="brew-panel" aria-selected="{{ $activeTab === 'brew' ? 'true' : 'false' }}">
          <i class="fas fa-bread-slice mr-1"></i> Brew &amp; Bake Integration Logs (Marchie)
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'catalog' ? 'active' : '' }}" id="catalog-tab" data-toggle="tab" href="#catalog-panel" role="tab" aria-controls="catalog-panel" aria-selected="{{ $activeTab === 'catalog' ? 'true' : 'false' }}">
          <i class="fas fa-mug-hot mr-1"></i> Laracarte POS Catalog (Angel)
          @if(!empty($products))
            <span class="badge badge-soft-primary ml-1">{{ count($products) }}</span>
          @endif
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'quickbuy' ? 'active' : '' }}" id="quickbuy-tab" data-toggle="tab" href="#quickbuy-panel" role="tab" aria-controls="quickbuy-panel" aria-selected="{{ $activeTab === 'quickbuy' ? 'true' : 'false' }}">
          <i class="fas fa-bolt mr-1"></i> QuickBuy Integration Logs (Jade)
        </a>
      </li>
    </ul>

    <div class="tab-content">
      {{-- Marchie: Brew & Bake activity feed --}}
      <div class="tab-pane fade {{ $activeTab === 'brew' ? 'show active' : '' }}" id="brew-panel" role="tabpanel" aria-labelledby="brew-tab">
        @if($marchieError)
          <div class="alert alert-warning d-flex align-items-center">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <span>{{ $marchieError }}</span>
          </div>
        @endif

        <div class="card peams-card">
          <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:.75rem;">
            <h5 class="card-title m-0"><i class="fas fa-user-clock text-primary mr-2"></i> Staff Activity &amp; Performance (Fetched via API)</h5>
            <span class="small text-muted">Source: Brew &amp; Bake Sales System</span>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover table-modern mb-0">
                <thead>
                  <tr>
                    <th>Staff Name</th>
                    <th>Role / Designation</th>
                    <th>Recent Action / Details</th>
                    <th>Timestamp</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($marchieActivities as $activity)
                    @php
                      $activityTime = $activity['timestamp'] ?? null;
                      if ($activityTime) {
                          try {
                              $activityTime = \Carbon\Carbon::parse($activityTime)->format('M d, Y h:i A');
                          } catch (\Exception $e) {
                              // Keep the raw value if it is not a parsable date.
                          }
                      }
                    @endphp
                    <tr>
                      <td><strong>{{ $activity['staff'] }}</strong></td>
                      <td class="text-muted">{{ $activity['role'] }}</td>
                      <td>{{ $activity['details'] }}</td>
                      <td class="text-muted small">{{ $activityTime ?? '—' }}</td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="4" class="text-center py-4 text-muted">
                        <i class="fas fa-inbox d-block mb-2" style="font-size:1.4rem;"></i>
                        No Brew &amp; Bake activity records are available yet.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      {{-- Angel: Laracarte POS live catalog --}}
      <div class="tab-pane fade {{ $activeTab === 'catalog' ? 'show active' : '' }}" id="catalog-panel" role="tabpanel" aria-labelledby="catalog-tab">
        <div class="card peams-card mb-3">
          <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:.75rem;">
            <div>
              <h5 class="card-title m-0"><i class="fas fa-coffee text-primary mr-2"></i> Laracarte POS Catalog</h5>
              <small class="text-muted">
                Live products from <a href="{{ $catalogUrl }}" target="_blank" rel="noopener">{{ $catalogUrl }}</a>
              </small>
            </div>
            <div class="d-flex align-items-center flex-wrap" style="gap:.75rem;">
              @if($catalogFetchedAt)
                <span class="small text-muted"><i class="fas fa-sync-alt mr-1"></i> Synced {{ $catalogFetchedAt->diffForHumans() }}</span>
              @endif
              <a href="{{ route('sales-integration', ['tab' => 'catalog', 'refresh' => 1]) }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-redo mr-1"></i> Refresh Catalog
              </a>
            </div>
          </div>
          @if(empty($catalogError) && !empty($products))
            @php
              $availableCount = 0;
              $categories = [];
              foreach ($products as $product) {
                  $needle = strtolower((string) ($product['availability'] ?? ''));
                  if (strpos($needle, 'out') === false && strpos($needle, 'unavailable') === false) {
                      $availableCount++;
                  }
                  $categories[$product['category'] ?? 'Uncategorized'] = true;
              }
            @endphp
            <div class="card-body py-3">
              <div class="d-flex flex-wrap" style="gap:1.5rem;">
                <span class="small text-muted"><strong class="text-dark">{{ count($products) }}</strong> products</span>
                <span class="small text-muted"><strong class="text-dark">{{ count($categories) }}</strong> categories</span>
                <span class="small text-muted"><strong class="text-success">{{ $availableCount }}</strong> available</span>
              </div>
            </div>
          @endif
        </div>

        @if($catalogError)
          <div class="alert alert-warning d-flex align-items-center">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <span>{{ $catalogError }}</span>
            <a href="{{ route('sales-integration', ['tab' => 'catalog', 'refresh' => 1]) }}" class="btn btn-sm btn-warning ml-auto">Retry</a>
          </div>
        @endif

        @if(!empty($products))
          <div class="row">
            @foreach($products as $product)
              @php
                $availability = (string) ($product['availability'] ?? 'Unknown');
                $needle = strtolower($availability);
                if (strpos($needle, 'out') !== false || strpos($needle, 'unavailable') !== false || $needle === 'inactive') {
                    $tone = 'danger';
                } elseif (strpos($needle, 'low') !== false) {
                    $tone = 'warning';
                } elseif (strpos($needle, 'available') !== false || strpos($needle, 'stock') !== false || $needle === 'active') {
                    $tone = 'success';
                } else {
                    $tone = 'secondary';
                }
                $price = $product['price'] ?? null;
              @endphp
              <div class="col-md-6 col-xl-4 mb-3">
                <div class="card peams-card h-100 mb-0">
                  <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start" style="gap:.75rem;">
                      <h5 class="font-weight-bold text-dark mb-1">{{ $product['name'] }}</h5>
                      <span class="badge badge-soft-{{ $tone }}">{{ ucfirst($availability) }}</span>
                    </div>
                    <div class="mb-2">
                      <span class="badge badge-soft-secondary">{{ $product['category'] ?? 'Uncategorized' }}</span>
                    </div>
                    @if(!empty($product['description']))
                      <p class="text-muted small mb-3">{{ $product['description'] }}</p>
                    @endif
                    <div class="mt-auto pt-2 d-flex justify-content-between align-items-center border-top" style="border-color:#f1f5f9 !important;">
                      <span class="small text-muted">Price</span>
                      <span class="font-weight-bold text-success" style="font-size:1.05rem;">
                        @if($price === null || $price === '')
                          —
                        @elseif(is_numeric($price))
                          ₱{{ number_format((float) $price, 2) }}
                        @else
                          {{ $price }}
                        @endif
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @elseif(empty($catalogError))
          <div class="card peams-card">
            <div class="card-body text-center py-5 text-muted">
              <i class="fas fa-box-open d-block mb-2" style="font-size:1.6rem;"></i>
              No products are currently available in the Laracarte POS catalog.
            </div>
          </div>
        @endif
      </div>

      {{-- QuickBuy integration activity --}}
      <div class="tab-pane fade {{ $activeTab === 'quickbuy' ? 'show active' : '' }}" id="quickbuy-panel" role="tabpanel" aria-labelledby="quickbuy-tab">
        @if($quickbuyError)
          <div class="alert alert-warning d-flex align-items-center">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <span>{{ $quickbuyError }}</span>
          </div>
        @elseif(!empty($quickbuyNotice))
          <div class="alert alert-info d-flex align-items-center">
            <i class="fas fa-info-circle mr-2"></i>
            <span>{{ $quickbuyNotice }}</span>
          </div>
        @endif

        <div class="card peams-card">
          <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:.75rem;">
            <h5 class="card-title m-0"><i class="fas fa-bolt text-primary mr-2"></i> QuickBuy Activity &mdash; Jade</h5>
            <span class="small text-muted">Source: {{ !empty($quickbuyFallback) ? 'Local order activity (fallback)' : ($quickbuyUrl ?: 'QuickBuy API') }}</span>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover table-modern mb-0">
                <thead>
                  <tr>
                    <th>Account / Customer</th>
                    <th>Type / Status</th>
                    <th>Recent Action / Details</th>
                    <th>Timestamp</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($quickbuyLogs as $log)
                    @php
                      $logTime = $log['timestamp'] ?? null;
                      if ($logTime) {
                          try {
                              $logTime = \Carbon\Carbon::parse($logTime)->format('M d, Y h:i A');
                          } catch (\Exception $e) {
                              // Keep the raw value if it is not a parsable date.
                          }
                      }
                    @endphp
                    <tr>
                      <td><strong>{{ $log['staff'] }}</strong></td>
                      <td class="text-muted">{{ $log['role'] }}</td>
                      <td>{{ $log['details'] }}</td>
                      <td class="text-muted small">{{ $logTime ?? '—' }}</td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="4" class="text-center py-4 text-muted">
                        <i class="fas fa-inbox d-block mb-2" style="font-size:1.4rem;"></i>
                        No QuickBuy activity records are available yet.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
  .peams-integration-tabs {
    border-bottom: 1px solid #e2e8f0;
    gap: .25rem;
  }
  .peams-integration-tabs .nav-link {
    border: 0;
    border-bottom: 2px solid transparent;
    border-radius: 0;
    color: #64748b;
    font-weight: 600;
    font-size: .9rem;
    padding: .75rem 1rem;
  }
  .peams-integration-tabs .nav-link:hover {
    color: #1d4ed8;
    background: transparent;
  }
  .peams-integration-tabs .nav-link.active {
    color: #1d4ed8;
    background: transparent;
    border-bottom-color: #2563eb;
  }
</style>
@endpush
