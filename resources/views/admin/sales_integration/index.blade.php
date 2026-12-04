@extends('layouts.master')

@section('content')
@php
    $currentTab = $activeTab ?? 'marchie';
    if ($currentTab === 'brew') {
        $currentTab = 'marchie';
    } elseif ($currentTab === 'catalog') {
        $currentTab = 'angel';
    } elseif ($currentTab === 'quickbuy') {
        $currentTab = 'jade';
    }

    $brewList = $marchieActivities ?? [];
    $posProducts = $products ?? [];
    $jadeList = $orderingLogs ?? $quickbuyLogs ?? [];
    $jadeError = $orderingError ?? $quickbuyError ?? null;
    $jadeUrl = $orderingUrl ?? $quickbuyUrl ?? null;
    $criselList = $salesInventoryLogs ?? $creditLogs ?? [];
    $criselErr = $criselError ?? null;
@endphp

<div class="content-header pt-3">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
      <div>
        <h3 class="peams-page-title m-0">Sales &amp; Inventory Integration Logs</h3>
        <p class="text-muted small mb-0">Live integration feeds across Brew &amp; Bake, Laracarte POS, Ordering, and Utang / Credit</p>
      </div>
      <div class="d-flex flex-wrap align-items-center" style="gap: .5rem;">
        <span class="badge badge-soft-{{ empty($marchieError) ? 'success' : 'warning' }}">
          <i class="fas fa-store mr-1"></i> Brew &amp; Bake {{ empty($marchieError) ? 'Live' : 'Issue' }}
        </span>
        <span class="badge badge-soft-{{ empty($catalogError) ? 'success' : 'danger' }}">
          <i class="fas fa-coffee mr-1"></i> Laracarte {{ empty($catalogError) ? 'Live' : 'Unavailable' }}
        </span>
        <span class="badge badge-soft-{{ empty($jadeError) ? 'success' : 'warning' }}">
          <i class="fas fa-shopping-bag mr-1"></i> Ordering {{ empty($jadeError) ? 'Live' : 'Issue' }}
        </span>
        <span class="badge badge-soft-{{ empty($criselErr) ? 'success' : 'warning' }}">
          <i class="fas fa-file-invoice-dollar mr-1"></i> Utang {{ empty($criselErr) ? 'Live' : 'Issue' }}
        </span>
      </div>
    </div>
  </div>
</div>

<div class="content">
  <div class="container-fluid">
    @include('layouts.partials.error-message')

    <ul class="nav nav-tabs peams-integration-tabs mb-3" id="integrationTabs" role="tablist">
      <li class="nav-item">
        <a class="nav-link {{ $currentTab === 'marchie' ? 'active' : '' }}"
           id="marchie-tab"
           data-toggle="tab"
           href="#marchie-content"
           role="tab"
           aria-controls="marchie-content"
           aria-selected="{{ $currentTab === 'marchie' ? 'true' : 'false' }}">
          <i class="fas fa-store mr-1"></i> Brew &amp; Bake (Marchie)
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ $currentTab === 'angel' ? 'active' : '' }}"
           id="angel-tab"
           data-toggle="tab"
           href="#angel-content"
           role="tab"
           aria-controls="angel-content"
           aria-selected="{{ $currentTab === 'angel' ? 'true' : 'false' }}">
          <i class="fas fa-coffee mr-1"></i> Laracarte POS (Angel)
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ $currentTab === 'jade' ? 'active' : '' }}"
           id="jade-tab"
           data-toggle="tab"
           href="#jade-content"
           role="tab"
           aria-controls="jade-content"
           aria-selected="{{ $currentTab === 'jade' ? 'true' : 'false' }}">
          <i class="fas fa-shopping-bag mr-1"></i> Ordering (Jade)
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ $currentTab === 'crisel' ? 'active' : '' }}"
           id="crisel-tab"
           data-toggle="tab"
           href="#crisel-content"
           role="tab"
           aria-controls="crisel-content"
           aria-selected="{{ $currentTab === 'crisel' ? 'true' : 'false' }}">
          <i class="fas fa-file-invoice-dollar mr-1"></i> Utang (Crisel)
        </a>
      </li>
    </ul>

    <div class="tab-content" id="integrationTabsContent">
      {{-- 1. Brew & Bake (Marchie) --}}
      <div class="tab-pane fade {{ $currentTab === 'marchie' ? 'show active' : '' }}"
           id="marchie-content"
           role="tabpanel"
           aria-labelledby="marchie-tab">
        @if(!empty($marchieError))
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
                  @forelse($brewList as $activity)
                    @php
                      $activityTime = data_get($activity, 'timestamp', data_get($activity, 'created_at'));
                      if ($activityTime) {
                          try {
                              $activityTime = \Carbon\Carbon::parse($activityTime)->format('M d, Y h:i A');
                          } catch (\Exception $e) {
                              // Keep raw string if not a valid date.
                          }
                      }
                    @endphp
                    <tr>
                      <td><strong>{{ data_get($activity, 'staff', data_get($activity, 'staff_name', '—')) }}</strong></td>
                      <td class="text-muted">{{ data_get($activity, 'role', '—') }}</td>
                      <td>{{ data_get($activity, 'details', data_get($activity, 'action', '—')) }}</td>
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

      {{-- 2. Laracarte POS (Angel) --}}
      <div class="tab-pane fade {{ $currentTab === 'angel' ? 'show active' : '' }}"
           id="angel-content"
           role="tabpanel"
           aria-labelledby="angel-tab">
        <div class="card peams-card mb-3">
          <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:.75rem;">
            <div>
              <h5 class="card-title m-0"><i class="fas fa-coffee text-primary mr-2"></i> Laracarte POS Catalog</h5>
              @if(!empty($catalogUrl))
                <small class="text-muted">
                  Live products from <a href="{{ $catalogUrl }}" target="_blank" rel="noopener">{{ $catalogUrl }}</a>
                </small>
              @endif
            </div>
            <div class="d-flex align-items-center flex-wrap" style="gap:.75rem;">
              @if(!empty($catalogFetchedAt))
                <span class="small text-muted"><i class="fas fa-sync-alt mr-1"></i> Synced {{ $catalogFetchedAt->diffForHumans() }}</span>
              @endif
              <a href="{{ route('sales-integration', ['tab' => 'angel', 'refresh' => 1]) }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-redo mr-1"></i> Refresh Catalog
              </a>
            </div>
          </div>
          @if(empty($catalogError) && !empty($posProducts))
            @php
              $availableCount = 0;
              $categories = [];
              foreach ($posProducts as $product) {
                  $needle = strtolower((string) data_get($product, 'availability', ''));
                  if (strpos($needle, 'out') === false && strpos($needle, 'unavailable') === false) {
                      $availableCount++;
                  }
                  $categories[data_get($product, 'category') ?: 'Uncategorized'] = true;
              }
            @endphp
            <div class="card-body py-3">
              <div class="d-flex flex-wrap" style="gap:1.5rem;">
                <span class="small text-muted"><strong class="text-dark">{{ count($posProducts) }}</strong> products</span>
                <span class="small text-muted"><strong class="text-dark">{{ count($categories) }}</strong> categories</span>
                <span class="small text-muted"><strong class="text-success">{{ $availableCount }}</strong> available</span>
              </div>
            </div>
          @endif
        </div>

        @if(!empty($catalogError))
          <div class="alert alert-warning d-flex align-items-center">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <span>{{ $catalogError }}</span>
            <a href="{{ route('sales-integration', ['tab' => 'angel', 'refresh' => 1]) }}" class="btn btn-sm btn-warning ml-auto">Retry</a>
          </div>
        @endif

        @if(!empty($posProducts))
          <div class="row">
            @foreach($posProducts as $product)
              @php
                $availability = (string) data_get($product, 'availability', 'Unknown');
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
                $price = data_get($product, 'price');
              @endphp
              <div class="col-md-6 col-xl-4 mb-3">
                <div class="card peams-card h-100 mb-0">
                  <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start" style="gap:.75rem;">
                      <h5 class="font-weight-bold text-dark mb-1">{{ data_get($product, 'name', '—') }}</h5>
                      <span class="badge badge-soft-{{ $tone }}">{{ ucfirst($availability) }}</span>
                    </div>
                    <div class="mb-2">
                      <span class="badge badge-soft-secondary">{{ data_get($product, 'category') ?: 'Uncategorized' }}</span>
                    </div>
                    @if(data_get($product, 'description'))
                      <p class="text-muted small mb-3">{{ data_get($product, 'description') }}</p>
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

      {{-- 3. Ordering (Jade) --}}
      <div class="tab-pane fade {{ $currentTab === 'jade' ? 'show active' : '' }}"
           id="jade-content"
           role="tabpanel"
           aria-labelledby="jade-tab">
        @if(!empty($jadeError))
          <div class="alert alert-warning d-flex align-items-center">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <span>{{ $jadeError }}</span>
          </div>
        @elseif(!empty($orderingNotice) || !empty($quickbuyNotice))
          <div class="alert alert-info d-flex align-items-center">
            <i class="fas fa-info-circle mr-2"></i>
            <span>{{ $orderingNotice ?? $quickbuyNotice }}</span>
          </div>
        @endif

        <div class="card peams-card">
          <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:.75rem;">
            <h5 class="card-title m-0"><i class="fas fa-shopping-bag text-primary mr-2"></i> Ordering Activity &mdash; Jade</h5>
            <span class="small text-muted">Source: {{ $jadeUrl ?? 'Ordering System API' }}</span>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover table-modern mb-0">
                <thead>
                  <tr>
                    <th>Order / Customer</th>
                    <th>Type / Status</th>
                    <th>Recent Action / Details</th>
                    <th>Timestamp</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($jadeList as $log)
                    @php
                      $logTime = data_get($log, 'timestamp', data_get($log, 'created_at'));
                      if ($logTime) {
                          try {
                              $logTime = \Carbon\Carbon::parse($logTime)->format('M d, Y h:i A');
                          } catch (\Exception $e) {
                              // Keep raw string if not a valid date.
                          }
                      }
                    @endphp
                    <tr>
                      <td><strong>{{ data_get($log, 'staff', data_get($log, 'customer', data_get($log, 'order_number', '—'))) }}</strong></td>
                      <td class="text-muted">{{ data_get($log, 'role', data_get($log, 'status', '—')) }}</td>
                      <td>{{ data_get($log, 'details', data_get($log, 'action', '—')) }}</td>
                      <td class="text-muted small">{{ $logTime ?? '—' }}</td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="4" class="text-center py-4 text-muted">
                        <i class="fas fa-inbox d-block mb-2" style="font-size:1.4rem;"></i>
                        No Ordering activity records are available yet.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      {{-- 4. Utang (Crisel) --}}
      <div class="tab-pane fade {{ $currentTab === 'crisel' ? 'show active' : '' }}"
           id="crisel-content"
           role="tabpanel"
           aria-labelledby="crisel-tab">
        @if(!empty($criselErr))
          <div class="alert alert-warning d-flex align-items-center">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <span>{{ $criselErr }}</span>
          </div>
        @endif

        <div class="card peams-card">
          <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:.75rem;">
            <h5 class="card-title m-0"><i class="fas fa-file-invoice-dollar text-primary mr-2"></i> Utang / Credit Records &mdash; Crisel</h5>
            <span class="small text-muted">Source: Utang / Credit System</span>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover table-modern mb-0">
                <thead>
                  <tr>
                    <th>Account / Debtor</th>
                    <th>Status / Terms</th>
                    <th>Recent Action / Details</th>
                    <th>Timestamp</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($criselList as $item)
                    @php
                      $itemTime = data_get($item, 'timestamp', data_get($item, 'created_at', data_get($item, 'updated_at')));
                      if ($itemTime) {
                          try {
                              $itemTime = \Carbon\Carbon::parse($itemTime)->format('M d, Y h:i A');
                          } catch (\Exception $e) {
                              // Keep raw string if not a valid date.
                          }
                      }
                    @endphp
                    <tr>
                      <td><strong>{{ data_get($item, 'staff', data_get($item, 'name', data_get($item, 'customer', '—'))) }}</strong></td>
                      <td class="text-muted">{{ data_get($item, 'role', data_get($item, 'status', '—')) }}</td>
                      <td>{{ data_get($item, 'details', data_get($item, 'description', '—')) }}</td>
                      <td class="text-muted small">{{ $itemTime ?? '—' }}</td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="4" class="text-center py-4 text-muted">
                        <i class="fas fa-inbox d-block mb-2" style="font-size:1.4rem;"></i>
                        No Utang records are available yet.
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const tabLinks = document.querySelectorAll('#integrationTabs a[data-toggle="tab"]');

  tabLinks.forEach(function (link) {
    link.addEventListener('click', function (e) {
      if (window.jQuery && typeof window.jQuery.fn.tab === 'function') {
        return;
      }

      e.preventDefault();
      const targetSelector = this.getAttribute('href');
      const targetPane = document.querySelector(targetSelector);
      if (!targetPane) return;

      document.querySelectorAll('#integrationTabs .nav-link').forEach(function (el) {
        el.classList.remove('active');
        el.setAttribute('aria-selected', 'false');
      });

      document.querySelectorAll('#integrationTabsContent .tab-pane').forEach(function (pane) {
        pane.classList.remove('show', 'active');
      });

      this.classList.add('active');
      this.setAttribute('aria-selected', 'true');
      targetPane.classList.add('show', 'active');
    });
  });
});
</script>
@endpush