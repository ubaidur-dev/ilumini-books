@extends('admin.layouts.app')
@section('content')
@php
    $isDev = auth()->user()->hasRole('developer');
    function canSee($user, $isDev, $perm) { return $isDev || $user->can($perm); }
    $u = auth()->user();
@endphp

<div class="content">
    @include('admin.layouts.partials.topbar')

    
    @hasrole('vendor')
    @php
        $authVendor = auth()->user()->vendor;
        if ($authVendor) {
            $mandatoryVendorFields = ['name', 'email', 'phone', 'business_name', 'address'];
            $optionalVendorFields  = ['logo', 'description', 'tax_number', 'bank_name', 'account_holder', 'account_number', 'iban_swift', 'website', 'registration_number'];
            $allVendorFields       = array_merge($mandatoryVendorFields, $optionalVendorFields);
            $filledVendorFields    = collect($allVendorFields)->filter(fn($f) => !empty($authVendor->$f))->count();
            $vendorProfileScore    = round(($filledVendorFields / count($allVendorFields)) * 100);
            $missingMandatory      = collect($mandatoryVendorFields)->filter(fn($f) => empty($authVendor->$f))->values();
            $vendorSub             = $authVendor->vendorSubscriptions()->where('status', 'active')->with('package')->first();
        }
    @endphp
    @if(isset($authVendor) && $authVendor)
    <div class="card mb-3 border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <h6 class="mb-0 fw-semibold">Profile Completion</h6>
                    <p class="text-muted fs-11 mb-0">Complete your vendor profile to build trust with customers.</p>
                </div>
                <span class="fw-bold fs-10 {{ $vendorProfileScore === 100 ? 'text-success' : ($vendorProfileScore >= 60 ? 'text-warning' : 'text-danger') }}">
                    {{ $vendorProfileScore }}%
                </span>
            </div>
            <div class="progress mb-2" style="height:8px;">
                <div class="progress-bar {{ $vendorProfileScore === 100 ? 'bg-success' : ($vendorProfileScore >= 60 ? 'bg-warning' : 'bg-danger') }}"
                     style="width:{{ $vendorProfileScore }}%"></div>
            </div>
            @if($missingMandatory->count() > 0)
            <p class="text-danger fs-11 mb-2">
                <i class="fas fa-exclamation-circle me-1"></i>
                Required fields missing:
                <strong>{{ $missingMandatory->map(fn($f) => ucwords(str_replace('_', ' ', $f)))->join(', ') }}</strong>
            </p>
            @endif
            @if($vendorSub)
            <div class="d-flex gap-3 fs-11 text-muted mt-2">
                <span><i class="fas fa-layer-group me-1 text-primary"></i>Package: <strong>{{ $vendorSub->package->name }}</strong></span>
                <span><i class="fas fa-box me-1 text-info"></i>Max Products: <strong>{{ $vendorSub->package->max_products }}</strong></span>
                <span class="{{ $vendorSub->package->has_featured_permission ? 'text-warning' : 'text-muted' }}">
                    <i class="fas fa-star me-1"></i>Featured: {{ $vendorSub->package->has_featured_permission ? 'Up to '.$vendorSub->package->max_featured_limit : 'Not included' }}
                </span>
                <span class="{{ $vendorSub->package->has_ai_access ? 'text-success' : 'text-muted' }}">
                    <i class="fas fa-robot me-1"></i>AI: {{ $vendorSub->package->has_ai_access ? 'Enabled' : 'Not included' }}
                </span>
                @if($vendorSub->package->priority_rank !== 'low')
                <span class="text-primary"><i class="fas fa-bolt me-1"></i>Search: {{ ucfirst($vendorSub->package->priority_rank) }} Priority</span>
                @endif
            </div>
            @else
            <p class="text-muted fs-11 mb-0"><i class="fas fa-info-circle me-1"></i>No active subscription package assigned. Contact your administrator.</p>
            @endif
        </div>
    </div>
    @endif
    @endhasrole

    


    <div class="row g-3 mb-3">

        
        @if(canSee($u, $isDev, 'view_dashboard_revenue'))
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-500 mb-1">Total Revenue</h6>
                            <h4 class="mb-1 fw-bold">${{ number_format($totalRevenue, 0) }}</h4>
                            <p class="fs-13 mb-0 text-muted">
                                @if($revenueChange !== null)
                                    <span class="badge {{ $revenueChange >= 0 ? 'badge-subtle-success' : 'badge-subtle-danger' }} rounded-pill me-1">
                                        <i class="fas fa-caret-{{ $revenueChange >= 0 ? 'up' : 'down' }} me-1"></i>{{ abs($revenueChange) }}%
                                    </span>
                                    vs last month
                                @else
                                    ${{ number_format($revenueThisMonth, 0) }} this month
                                @endif
                            </p>
                        </div>
                        <div class="icon-circle bg-primary-subtle text-primary">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        
        @if(canSee($u, $isDev, 'view_dashboard_orders'))
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-500 mb-1">Total Orders</h6>
                            <h4 class="mb-1 fw-bold">{{ number_format($totalOrders) }}</h4>
                            <p class="fs-13 mb-0 text-muted">
                                <span class="badge badge-subtle-info rounded-pill me-1">+{{ $ordersThisMonth }}</span>
                                this month
                            </p>
                        </div>
                        <div class="icon-circle bg-info-subtle text-info">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        
        @if($ecommerceInstalled && canSee($u, $isDev, 'view_dashboard_products'))
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-500 mb-1">Total Products</h6>
                            <h4 class="mb-1 fw-bold">{{ number_format($totalProducts) }}</h4>
                            <p class="fs-13 mb-0 text-muted">
                                @if($lowStockCount > 0)
                                    <span class="badge badge-subtle-warning rounded-pill me-1">{{ $lowStockCount }} low stock</span>
                                @elseif($totalProducts > 0)
                                    <span class="text-success"><i class="fas fa-check me-1"></i>All stocked</span>
                                @endif
                            </p>
                        </div>
                        <div class="icon-circle bg-warning-subtle text-warning">
                            <i class="fas fa-box"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        
        @if($ecommerceInstalled && canSee($u, $isDev, 'view_dashboard_suppliers'))
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-500 mb-1">Total Suppliers</h6>
                            <h4 class="mb-1 fw-bold">{{ number_format($totalVendors) }}</h4>
                            <p class="fs-13 mb-0 text-muted">Active suppliers</p>
                        </div>
                        <div class="icon-circle bg-success-subtle text-success">
                            <i class="fas fa-store"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        
        @if(canSee($u, $isDev, 'view_dashboard_pending_orders'))
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-500 mb-1">Pending Orders</h6>
                            <h4 class="mb-1 fw-bold">{{ number_format($pendingOrders) }}</h4>
                            <p class="fs-13 mb-0 text-muted">
                                @if($pendingOrders > 0)
                                    <span class="badge badge-subtle-danger rounded-pill me-1">Needs attention</span>
                                @else
                                    <span class="text-success"><i class="fas fa-check me-1"></i>All cleared</span>
                                @endif
                            </p>
                        </div>
                        <div class="icon-circle bg-danger-subtle text-danger">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        
        @if($ecommerceInstalled && canSee($u, $isDev, 'view_dashboard_purchases'))
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-500 mb-1">Total Purchases</h6>
                            <h4 class="mb-1 fw-bold">{{ number_format($totalPurchases) }}</h4>
                            <p class="fs-13 mb-0 text-muted">
                                ${{ number_format($purchasesTotal, 0) }} total cost
                            </p>
                        </div>
                        <div class="icon-circle bg-primary-subtle text-primary">
                            <i class="fas fa-truck-loading"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        
        @if(canSee($u, $isDev, 'view_dashboard_users'))
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-500 mb-1">Total Customers</h6>
                            <h4 class="mb-1 fw-bold">{{ number_format($totalUsers) }}</h4>
                            <p class="fs-13 mb-0 text-muted">
                                @if($newUsersToday > 0)
                                    <span class="badge badge-subtle-success rounded-pill me-1">+{{ $newUsersToday }} new today</span>
                                @else
                                    No new users today
                                @endif
                            </p>
                        </div>
                        <div class="icon-circle bg-info-subtle text-info">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        
        @if(canSee($u, $isDev, 'view_dashboard_website_pages'))
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-500 mb-1">Website Pages</h6>
                            <h4 class="mb-1 fw-bold">{{ number_format($totalPages) }}</h4>
                            <p class="fs-13 mb-0 text-muted">
                            </p>
                        </div>
                        <div class="icon-circle bg-success-subtle text-success">
                            <i class="fas fa-file-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        
        @if(canSee($u, $isDev, 'view_dashboard_forecast_week'))
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-500 mb-1">Expected Revenue <small class="fs-12">(7 days)</small></h6>
                            <h4 class="mb-1 fw-bold">${{ number_format($forecastWeek, 0) }}</h4>
                            <p class="fs-13 mb-0">
                                <span class="badge badge-subtle-{{ $fTrendClass }} rounded-pill">{{ $fTrendLabel }}</span>
                                @if(($forecastMethod ?? 'linear') === 'ai')
                                    <span class="badge badge-subtle-info rounded-pill ms-1"><i class="fas fa-robot me-1"></i>AI</span>
                                @endif
                            </p>
                        </div>
                        <div class="icon-circle bg-success-subtle text-success">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        
        @if(canSee($u, $isDev, 'view_dashboard_forecast_month'))
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-500 mb-1">Expected Revenue <small class="fs-12">(30 days)</small></h6>
                            <h4 class="mb-1 fw-bold">${{ number_format($forecastMonth, 0) }}</h4>
                            <p class="fs-13 mb-0 text-muted">
                                @if(($forecastMethod ?? 'linear') === 'ai')
                                    <span class="badge badge-subtle-info rounded-pill"><i class="fas fa-robot me-1"></i>AI Enhanced</span>
                                @else
                                    Based on 90-day trend
                                @endif
                            </p>
                        </div>
                        <div class="icon-circle bg-primary-subtle text-primary">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>

    


    @if(canSee($u, $isDev, 'view_dashboard_revenue_chart') || canSee($u, $isDev, 'view_dashboard_status_chart'))
    <div class="row g-3 mb-3">

        @if(canSee($u, $isDev, 'view_dashboard_revenue_chart'))
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header bg-body-tertiary">
                    <h6 class="mb-0">Monthly Revenue <small class="text-muted fw-normal">(last 6 months)</small></h6>
                </div>
                <div class="card-body">
                    <div id="revenueChart" style="height: 280px;"></div>
                </div>
            </div>
        </div>
        @endif

        @if(canSee($u, $isDev, 'view_dashboard_status_chart'))
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header bg-body-tertiary">
                    <h6 class="mb-0">Orders by Status</h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-center">
                    <div id="statusChart" style="height: 240px;"></div>
                    @php
                        $statusColors = ['paid' => '#27bcfd', 'pending' => '#f5803e', 'completed' => '#00d27a', 'cancelled' => '#e63757', 'processing' => '#748194'];
                    @endphp
                    <div class="mt-3">
                        @forelse($ordersByStatus as $status => $count)
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="d-flex align-items-center">
                                <span class="dot me-2" style="background:{{ $statusColors[$status] ?? '#748194' }}"></span>
                                <span class="fs-12 text-capitalize">{{ $status }}</span>
                            </div>
                            <span class="fs-12 fw-semi-bold">{{ $count }}</span>
                        </div>
                        @empty
                        <p class="text-muted text-center fs-13 mb-0">No orders yet</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
    @endif

    


    @if(canSee($u, $isDev, 'view_dashboard_forecast_chart'))
    <div class="row g-3 mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        Sales Forecast
                        <small class="text-muted fw-normal">(last 30 days actual + next 30 days projected)</small>
                    </h6>
                    <div class="d-flex gap-2 align-items-center">
                        @if(($forecastMethod ?? 'linear') === 'ai')
                            <span class="badge badge-subtle-info rounded-pill"><i class="fas fa-robot me-1"></i>AI Enhanced</span>
                        @else
                            <span class="badge badge-subtle-secondary rounded-pill"><i class="fas fa-chart-line me-1"></i>Linear Regression</span>
                        @endif
                        <span class="badge badge-subtle-{{ $fTrendClass }} rounded-pill">
                            <i class="fas fa-{{ $fSlope > 0 ? 'arrow-up' : ($fSlope < 0 ? 'arrow-down' : 'minus') }} me-1"></i>
                            {{ $fTrendLabel }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div id="forecastChart" style="height: 300px;"></div>
                </div>
            </div>
        </div>
    </div>
    @endif

    


    @if(canSee($u, $isDev, 'view_dashboard_top_products_chart') || canSee($u, $isDev, 'view_dashboard_category_chart'))
    <div class="row g-3 mb-3">

        @if(canSee($u, $isDev, 'view_dashboard_top_products_chart'))
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-body-tertiary">
                    <h6 class="mb-0">Top Products by Sales</h6>
                </div>
                <div class="card-body">
                    <div id="topProductsChart" style="height: 260px;"></div>
                </div>
            </div>
        </div>
        @endif

        @if($ecommerceInstalled && canSee($u, $isDev, 'view_dashboard_category_chart'))
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-body-tertiary">
                    <h6 class="mb-0">Products by Category</h6>
                </div>
                <div class="card-body">
                    <div id="categoryChart" style="height: 260px;"></div>
                </div>
            </div>
        </div>
        @endif

    </div>
    @endif

    


    @if(canSee($u, $isDev, 'view_dashboard_recent_orders') || canSee($u, $isDev, 'view_dashboard_recent_purchases'))
    <div class="row g-3 mb-3">

        @if(canSee($u, $isDev, 'view_dashboard_recent_orders'))
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Recent Orders</h6>
                    


                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0 fs-12">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">#</th>
                                    <th>Customer</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-center">Status</th>
                                    <th class="pe-3 text-end">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                <tr>
                                    <td class="ps-3 fw-semi-bold">{{ $order->id }}</td>
                                    <td>{{ $order->user?->name ?? 'Guest' }}</td>
                                    <td class="text-end fw-semi-bold">${{ number_format($order->total_amount, 2) }}</td>
                                    <td class="text-center">
                                        @php
                                            $sc = ['paid'=>'success','pending'=>'warning','completed'=>'success','cancelled'=>'danger','processing'=>'info'];
                                            $cls = $sc[$order->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-subtle-{{ $cls }} rounded-pill text-capitalize">{{ $order->status }}</span>
                                    </td>
                                    <td class="pe-3 text-end text-500">{{ us_date($order->created_at) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">No orders yet</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if($ecommerceInstalled && canSee($u, $isDev, 'view_dashboard_recent_purchases'))
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Recent Purchases</h6>
                    @can('view_purchase')
                    @if (\Illuminate\Support\Facades\Route::has('admin.purchase.index'))
                    <a href="{{ route('admin.purchase.index') }}" class="fs-12 text-primary">View all</a>
                    @endif
                    @endcan
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0 fs-12">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Ref #</th>
                                    <th>Supplier</th>
                                    <th class="text-end">Total</th>
                                    <th class="pe-3 text-end">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentPurchases as $purchase)
                                <tr>
                                    <td class="ps-3 fw-semi-bold text-primary">{{ $purchase->reference_no }}</td>
                                    <td>{{ $purchase->vendor?->name ?? '—' }}</td>
                                    <td class="text-end fw-semi-bold">${{ number_format($purchase->grand_total, 2) }}</td>
                                    <td class="pe-3 text-end text-500">{{ us_date($purchase->purchase_date) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">No purchases yet</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
    @endif

    


    @if(canSee($u, $isDev, 'view_dashboard_reorder_predictions') || canSee($u, $isDev, 'view_dashboard_new_users'))
    <div class="row g-3 mb-3">

        @if($ecommerceInstalled && canSee($u, $isDev, 'view_dashboard_reorder_predictions'))
        <div class="col-lg-6">
            <div class="card h-100 border-danger border-start border-3">
                <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-danger">
                        <i class="fas fa-boxes me-2"></i>Reorder Predictions
                        @if($reorderSuggestions->isNotEmpty())
                            <span class="badge bg-danger ms-2">{{ $reorderSuggestions->count() }}</span>
                        @endif
                    </h6>
                    <div class="d-flex gap-2 align-items-center">
                        @if(($reorderMethod ?? 'math') === 'ai')
                            <span class="badge badge-subtle-info rounded-pill fs-12"><i class="fas fa-robot me-1"></i>AI Enhanced</span>
                        @else
                            <span class="badge badge-subtle-secondary rounded-pill fs-12"><i class="fas fa-calculator me-1"></i>Math</span>
                        @endif
                        @can('view_product')
                        @if (\Illuminate\Support\Facades\Route::has('admin.products.index'))
                        <a href="{{ route('admin.products.index') }}" class="fs-12 text-primary">View all</a>
                        @endif
                        @endcan
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($reorderSuggestions->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-check-circle fs-4 text-success d-block mx-auto mb-2"></i>
                            All products have sufficient stock — no reorders needed
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0 fs-12">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Product</th>
                                        <th class="text-center">Stock</th>
                                        <th class="text-center">Velocity</th>
                                        <th class="text-center">Days Left</th>
                                        <th class="text-center">Urgency</th>
                                        @if(($reorderMethod ?? 'math') === 'ai')
                                        <th class="text-center">AI Reason</th>
                                        @endif
                                        <th class="text-center pe-3">Order Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reorderSuggestions as $item)
                                    @php
                                        $uc = match($item->urgency) {
                                            'critical'  => ['class' => 'danger',   'label' => 'Critical',  'icon' => 'fa-fire'],
                                            'high'      => ['class' => 'warning',  'label' => 'High',      'icon' => 'fa-exclamation-triangle'],
                                            'medium'    => ['class' => 'info',     'label' => 'Medium',    'icon' => 'fa-clock'],
                                            default     => ['class' => 'secondary','label' => 'Low Stock', 'icon' => 'fa-box'],
                                        };
                                    @endphp
                                    <tr>
                                        <td class="ps-3 fw-semibold">{{ $item->name }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $item->stock <= 0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                                {{ $item->stock }}
                                            </span>
                                        </td>
                                        <td class="text-center text-500">
                                            {{ $item->velocity > 0 ? $item->velocity.'/d' : '—' }}
                                        </td>
                                        <td class="text-center fw-semibold">
                                            @if($item->days_left !== null)
                                                <span class="{{ $item->days_left < 3 ? 'text-danger' : ($item->days_left < 7 ? 'text-warning' : 'text-info') }}">
                                                    {{ $item->days_left }}d
                                                </span>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-subtle-{{ $uc['class'] }} rounded-pill">
                                                <i class="fas {{ $uc['icon'] }} me-1"></i>{{ $uc['label'] }}
                                            </span>
                                        </td>
                                        @if(($reorderMethod ?? 'math') === 'ai')
                                        <td class="text-center text-muted fs-12" style="max-width:120px">
                                            {{ $item->reason ?: '—' }}
                                        </td>
                                        @endif
                                        <td class="text-center pe-3">
                                            <span class="fw-bold text-primary fs-10">{{ number_format($item->recommended_qty) }}</span>
                                            @can('create_purchase')
                                            @if (\Illuminate\Support\Facades\Route::has('admin.purchase.create'))
                                            <a href="{{ route('admin.purchase.create') }}" class="btn btn-falcon-primary btn-sm py-0 px-2 fs-12 ms-1">Order</a>
                                            @endif
                                            @endcan
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if(canSee($u, $isDev, 'view_dashboard_new_users'))
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">New Customers <small class="text-muted fw-normal">(last 7 days)</small></h6>
                    @can('view_user')
                    <a href="{{ route('admin.users.index') }}" class="fs-12 text-primary">View all</a>
                    @endcan
                </div>
                <div class="card-body">
                    <div id="newUsersChart" style="height: 200px;"></div>
                    <div class="mt-3 text-center">
                        <span class="fs-5 fw-bold text-primary">{{ array_sum($newUsersData) }}</span>
                        <span class="text-muted fs-12 ms-1">new customers this week</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
    @endif


    
    @can('view_ai_insight')
    @include('admin.dashboard.ai-insights')
    @endcan

</div>
@endsection

@push('custom-script')
<script>
document.addEventListener('DOMContentLoaded', function () {


    @if(canSee($u, $isDev, 'view_dashboard_revenue_chart'))
    var revenueEl = document.getElementById('revenueChart');
    if (revenueEl) {
        var revenueChart = echarts.init(revenueEl);
        revenueChart.setOption({
            tooltip: { trigger: 'axis', formatter: function(params) { return params[0].name + '<br/>$' + params[0].value.toLocaleString(); } },
            grid: { top: 20, bottom: 40, left: 60, right: 20 },
            xAxis: {
                type: 'category',
                data: @json($monthlyLabels),
                axisLine: { lineStyle: { color: '#748194' } },
                axisLabel: { color: '#748194', fontSize: 11 }
            },
            yAxis: {
                type: 'value',
                axisLabel: { color: '#748194', fontSize: 11, formatter: function(v) { return '$' + v.toLocaleString(); } },
                splitLine: { lineStyle: { color: '#e9ecef' } }
            },
            series: [{
                data: @json($monthlyRevenue),
                type: 'line',
                smooth: true,
                symbol: 'circle',
                symbolSize: 6,
                lineStyle: { width: 3, color: '#2c7be5' },
                itemStyle: { color: '#2c7be5' },
                areaStyle: { color: { type: 'linear', x: 0, y: 0, x2: 0, y2: 1, colorStops: [{ offset: 0, color: 'rgba(44,123,229,0.25)' }, { offset: 1, color: 'rgba(44,123,229,0)' }] } }
            }]
        });
        window.addEventListener('resize', function() { revenueChart.resize(); });
    }
    @endif


    @if(canSee($u, $isDev, 'view_dashboard_status_chart'))
    var statusEl = document.getElementById('statusChart');
    if (statusEl) {
        var statusData = @json(collect($ordersByStatus)->map(fn($v, $k) => ['name' => ucfirst($k), 'value' => $v])->values());
        if (statusData.length === 0) {
            statusData = [{ name: 'No Orders', value: 1 }];
        }
        var statusChart = echarts.init(statusEl);
        statusChart.setOption({
            tooltip: { trigger: 'item', formatter: '{b}: {c} ({d}%)' },
            series: [{
                type: 'pie',
                radius: ['50%', '75%'],
                center: ['50%', '50%'],
                data: statusData,
                label: { show: false },
                itemStyle: { borderRadius: 4, borderWidth: 2, borderColor: '#fff' }
            }],
            color: ['#27bcfd', '#f5803e', '#00d27a', '#e63757', '#748194']
        });
        window.addEventListener('resize', function() { statusChart.resize(); });
    }
    @endif


    @if(canSee($u, $isDev, 'view_dashboard_top_products_chart'))
    var topEl = document.getElementById('topProductsChart');
    if (topEl) {
        var topNames = @json($topProducts->pluck('product_name'));
        var topSold  = @json($topProducts->pluck('total_sold'));
        var topChart = echarts.init(topEl);
        topChart.setOption({
            tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
            grid: { top: 10, bottom: 60, left: 20, right: 20, containLabel: true },
            xAxis: {
                type: 'category',
                data: topNames.length ? topNames : ['No data'],
                axisLabel: { color: '#748194', fontSize: 10, rotate: 20, overflow: 'truncate', width: 80 }
            },
            yAxis: {
                type: 'value',
                axisLabel: { color: '#748194', fontSize: 11 },
                splitLine: { lineStyle: { color: '#e9ecef' } }
            },
            series: [{
                data: topSold.length ? topSold : [0],
                type: 'bar',
                barMaxWidth: 40,
                itemStyle: { color: '#2c7be5', borderRadius: [4, 4, 0, 0] }
            }]
        });
        window.addEventListener('resize', function() { topChart.resize(); });
    }
    @endif


    @if(canSee($u, $isDev, 'view_dashboard_category_chart'))
    var catEl = document.getElementById('categoryChart');
    if (catEl) {
        var catNames = @json($productsByCategory->pluck('name'));
        var catVals  = @json($productsByCategory->pluck('total'));
        var catChart = echarts.init(catEl);
        catChart.setOption({
            tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
            grid: { top: 10, bottom: 60, left: 20, right: 20, containLabel: true },
            xAxis: {
                type: 'category',
                data: catNames.length ? catNames : ['No data'],
                axisLabel: { color: '#748194', fontSize: 10, rotate: 20, overflow: 'truncate', width: 80 }
            },
            yAxis: {
                type: 'value',
                axisLabel: { color: '#748194', fontSize: 11 },
                splitLine: { lineStyle: { color: '#e9ecef' } }
            },
            series: [{
                data: catVals.length ? catVals : [0],
                type: 'bar',
                barMaxWidth: 40,
                itemStyle: { color: '#00d27a', borderRadius: [4, 4, 0, 0] }
            }]
        });
        window.addEventListener('resize', function() { catChart.resize(); });
    }
    @endif


    @if(canSee($u, $isDev, 'view_dashboard_forecast_chart'))
    var forecastEl = document.getElementById('forecastChart');
    if (forecastEl) {
        var forecastChart = echarts.init(forecastEl);
        var fLabels    = @json($forecastChartLabels);
        var fActual    = @json($forecastChartActual);
        var fProjected = @json($forecastChartProjected);
        forecastChart.setOption({
            tooltip: {
                trigger: 'axis',
                formatter: function(params) {
                    var out = params[0].axisValue + '<br/>';
                    params.forEach(function(p) {
                        if (p.value !== null && p.value !== undefined) {
                            out += p.marker + ' ' + p.seriesName + ': <b>$' + parseFloat(p.value).toLocaleString(undefined, {minimumFractionDigits: 0, maximumFractionDigits: 0}) + '</b><br/>';
                        }
                    });
                    return out;
                }
            },
            legend: {
                data: ['Actual Revenue', 'Projected Revenue'],
                bottom: 0,
                textStyle: { fontSize: 11, color: '#748194' }
            },
            grid: { top: 20, bottom: 50, left: 70, right: 20 },
            xAxis: {
                type: 'category',
                data: fLabels,
                boundaryGap: false,
                axisLabel: { color: '#748194', fontSize: 10, interval: 4 },
                axisLine: { lineStyle: { color: '#e9ecef' } }
            },
            yAxis: {
                type: 'value',
                axisLabel: { color: '#748194', fontSize: 11, formatter: function(v) { return '$' + v.toLocaleString(); } },
                splitLine: { lineStyle: { color: '#e9ecef' } }
            },
            series: [
                {
                    name: 'Actual Revenue',
                    type: 'line',
                    data: fActual,
                    connectNulls: false,
                    smooth: true,
                    symbol: 'none',
                    lineStyle: { width: 2.5, color: '#2c7be5' },
                    areaStyle: { color: { type: 'linear', x: 0, y: 0, x2: 0, y2: 1, colorStops: [{ offset: 0, color: 'rgba(44,123,229,0.2)' }, { offset: 1, color: 'rgba(44,123,229,0)' }] } },
                    markLine: {
                        silent: true,
                        symbol: ['none', 'none'],
                        lineStyle: { color: '#748194', type: 'dashed', width: 1 },
                        label: { formatter: 'Today', position: 'insideEndTop', color: '#748194', fontSize: 10 },
                        data: [{ xAxis: 29 }]
                    }
                },
                {
                    name: 'Projected Revenue',
                    type: 'line',
                    data: fProjected,
                    connectNulls: false,
                    smooth: true,
                    symbol: 'none',
                    lineStyle: { width: 2.5, color: '#00d27a', type: 'dashed' },
                    areaStyle: { color: { type: 'linear', x: 0, y: 0, x2: 0, y2: 1, colorStops: [{ offset: 0, color: 'rgba(0,210,122,0.15)' }, { offset: 1, color: 'rgba(0,210,122,0)' }] } }
                }
            ]
        });
        window.addEventListener('resize', function() { forecastChart.resize(); });
    }
    @endif


    @if(canSee($u, $isDev, 'view_dashboard_new_users'))
    var usersEl = document.getElementById('newUsersChart');
    if (usersEl) {
        var usersChart = echarts.init(usersEl);
        usersChart.setOption({
            tooltip: { trigger: 'axis' },
            grid: { top: 10, bottom: 30, left: 30, right: 20 },
            xAxis: {
                type: 'category',
                data: @json($newUsersLabels),
                axisLabel: { color: '#748194', fontSize: 11 }
            },
            yAxis: {
                type: 'value',
                minInterval: 1,
                axisLabel: { color: '#748194', fontSize: 11 },
                splitLine: { lineStyle: { color: '#e9ecef' } }
            },
            series: [{
                data: @json($newUsersData),
                type: 'bar',
                barMaxWidth: 30,
                itemStyle: { color: '#27bcfd', borderRadius: [4, 4, 0, 0] }
            }]
        });
        window.addEventListener('resize', function() { usersChart.resize(); });
    }
    @endif

});
</script>

<style>
.icon-circle {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}
</style>
@endpush
