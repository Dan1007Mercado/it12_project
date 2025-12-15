@extends('layouts.app')

@section('content')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #00B8D4, #01579B);
        border-radius: 1rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 8px 25px rgba(0, 184, 212, 0.2);
    }
    
    .dashboard-header h1 {
        color: white;
        margin: 0;
        font-size: 2.5rem;
        font-weight: 800;
    }
    
    .date-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 0.5rem 1.5rem;
        border-radius: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .stat-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border-left: 4px solid;
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }
    
    .stat-card.primary {
        border-left-color: #00B8D4;
    }
    
    .stat-card.secondary {
        border-left-color: #0097A7;
    }
    
    .stat-card.success {
        border-left-color: #16a34a;
    }
    
    .stat-card.warning {
        border-left-color: #d97706;
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 1rem;
    }
    
    .stat-icon.primary {
        background: linear-gradient(135deg, #00B8D4, #4DD0E1);
        color: white;
    }
    
    .stat-icon.secondary {
        background: linear-gradient(135deg, #0097A7, #26C6DA);
        color: white;
    }
    
    .stat-icon.success {
        background: linear-gradient(135deg, #16a34a, #22c55e);
        color: white;
    }
    
    .stat-icon.warning {
        background: linear-gradient(135deg, #d97706, #f59e0b);
        color: white;
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: #01579B;
        margin: 0.5rem 0;
        text-align: right;
    }
    
    .stat-label {
        color: #606f7b;
        font-size: 0.9rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .stat-subtext {
        color: #CFD8DC;
        font-size: 0.85rem;
        margin-top: 0.5rem;
    }
    
    .content-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        height: 100%;
    }
    
    .content-card-header {
        background: linear-gradient(135deg, #F5F5F5, #CFD8DC);
        padding: 1.25rem 1.5rem;
        border-bottom: 2px solid #CFD8DC;
    }
    
    .content-card-header h5 {
        color: #01579B;
        font-weight: 700;
        margin: 0;
    }
    
    .table-modern {
        margin: 0;
    }
    
    .table-modern thead {
        background: #CFD8DC;
    }
    
    .table-modern thead th {
        color: #01579B;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        padding: 1rem;
        border: none;
    }
    
    .table-modern tbody td {
        padding: 1rem;
        border-bottom: 1px solid #F5F5F5;
        vertical-align: middle;
    }
    
    .table-modern tbody tr:hover {
        background: #F5F5F5;
    }
    
    .badge-modern {
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.85rem;
    }
    
    .badge-success-modern {
        background: #16a34a;
        color: white;
    }
    
    .badge-warning-modern {
        background: #d97706;
        color: white;
    }
    
    .badge-danger-modern {
        background: #e3342f;
        color: white;
    }
    
    .alert-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #d97706;
        overflow: hidden;
    }
    
    .alert-card-header {
        background: linear-gradient(135deg, #F5F5F5, #CFD8DC);
        padding: 1rem 1.5rem;
        border-bottom: 2px solid #CFD8DC;
    }
    
    .alert-item {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #F5F5F5;
        transition: background 0.2s;
    }
    
    .alert-item:hover {
        background: #F5F5F5;
    }
    
    .alert-item:last-child {
        border-bottom: none;
    }
    
    .quick-action-btn {
        background: white;
        border: 2px solid #CFD8DC;
        border-radius: 0.75rem;
        padding: 1rem;
        text-align: center;
        text-decoration: none;
        color: #01579B;
        font-weight: 600;
        transition: all 0.3s ease;
        display: block;
    }
    
    .quick-action-btn:hover {
        background: linear-gradient(135deg, #00B8D4, #01579B);
        color: white;
        border-color: #00B8D4;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 184, 212, 0.3);
    }
    
    .quick-action-btn i {
        display: block;
        font-size: 2rem;
        margin-bottom: 0.5rem;
        color: #00B8D4;
    }
    
    .quick-action-btn:hover i {
        color: white;
    }
    
    .search-control {
        border: 2px solid #CFD8DC;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
    }
    
    .search-control:focus {
        border-color: #00B8D4;
        box-shadow: 0 0 0 0.2rem rgba(0, 184, 212, 0.15);
    }
    
    .btn-filter {
        background: white;
        border: 2px solid #CFD8DC;
        color: #01579B;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
    }
    
    .btn-filter:hover {
        background: #00B8D4;
        border-color: #00B8D4;
        color: white;
    }

    .content-card:last-child {
    height: auto !important;
    }
    
    .notification-item {
        transition: all 0.3s ease;
    }
    
    .notification-item:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    /* Responsive Styles */
    @media (max-width: 768px) {
        .dashboard-header {
            padding: 1.5rem;
        }
        
        .dashboard-header h1 {
            font-size: 1.75rem;
        }
        
        .date-badge {
            margin-top: 1rem;
            padding: 0.4rem 1rem;
            font-size: 0.9rem;
        }
        
        .stat-card {
            margin-bottom: 1rem;
        }
        
        .stat-value {
            font-size: 1.5rem;
        }
        
        .quick-action-btn {
            padding: 0.75rem;
            font-size: 0.9rem;
        }
        
        .quick-action-btn i {
            font-size: 1.5rem;
        }
        
        .content-card-header h5 {
            font-size: 1rem;
        }
        
        .table-modern thead th,
        .table-modern tbody td {
            padding: 0.5rem;
            font-size: 0.85rem;
        }
    }
    
    @media (max-width: 576px) {
        .dashboard-header {
            padding: 1rem;
        }
        
        .dashboard-header h1 {
            font-size: 1.5rem;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
        }
        
        .stat-value {
            font-size: 1.25rem;
        }
        
        .stat-label {
            font-size: 0.8rem;
        }
    }
</style>

<div class="container py-4">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h1>
                    <i class="bi bi-grid-3x3-gap me-2"></i>Dashboard
                </h1>
                <p class="mb-0 mt-2" style="opacity: 0.9;">Welcome back! Here's your business overview</p>
            </div>
            <div class="date-badge">
                <i class="bi bi-calendar3 me-2"></i>
                <strong>{{ now()->format('M d, Y') }}</strong>
            </div>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="row g-4 mb-4">
        <!-- Sales Card with Filter -->
        <div class="col-12">
            <div class="content-card">
                <div class="content-card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                    <h5 class="mb-0">
                        <i class="bi bi-cash-stack me-2"></i>Sales Overview
                    </h5>
                    <form action="{{ route('dashboard') }}" method="GET" class="d-flex align-items-center gap-2">
                        <input type="hidden" name="order_period" value="{{ $orderPeriod }}">
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        <input type="hidden" name="per_page" value="{{ $perPage }}">
                        <select name="sales_period" class="form-select form-select-sm search-control" style="min-width: 150px;" onchange="this.form.submit()">
                            <option value="today" {{ $salesPeriod == 'today' ? 'selected' : '' }}>Today</option>
                            <option value="week" {{ $salesPeriod == 'week' ? 'selected' : '' }}>This Week</option>
                            <option value="month" {{ $salesPeriod == 'month' ? 'selected' : '' }}>This Month</option>
                        </select>
                    </form>
                </div>
                <div class="p-4">
                    @php
                        $change = $previousSales > 0 ? (($sales - $previousSales) / $previousSales * 100) : 0;
                    @endphp
                    <div class="row g-4">
                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="stat-icon primary me-3" style="width: 70px; height: 70px;">
                                    <i class="bi bi-cash-stack" style="font-size: 2rem;"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="stat-label mb-1">{{ ucfirst($salesPeriod) }} Sales</div>
                                    <a href="{{ $salesReportLink }}" 
                                       class="stat-value mb-0 text-decoration-none d-block" 
                                       style="font-size: 2.5rem; color: #01579B; transition: all 0.2s; cursor: pointer;"
                                       onmouseover="this.style.color='#00B8D4'; this.style.transform='scale(1.05)'"
                                       onmouseout="this.style.color='#01579B'; this.style.transform='scale(1)'"
                                       title="View Sales Report">
                                        ₱{{ number_format($sales, 2) }}
                                        <i class="bi bi-arrow-right-circle ms-2" style="font-size: 1.5rem;"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-3 pt-3" style="border-top: 1px solid #e0e0e0;">
                                <div>
                                    <div style="font-size: 0.85rem; color: #606f7b;">Orders</div>
                                    <a href="{{ $ordersLink }}" 
                                       class="fw-bold text-decoration-none d-inline-block" 
                                       style="color: #01579B; font-size: 1.25rem; transition: all 0.2s; cursor: pointer;"
                                       onmouseover="this.style.color='#00B8D4'; this.style.transform='translateX(5px)'"
                                       onmouseout="this.style.color='#01579B'; this.style.transform='translateX(0)'"
                                       title="View Orders">
                                        {{ $ordersCount }}
                                        <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                                @if($previousSales > 0)
                                <div class="text-end">
                                    <div style="font-size: 0.85rem; color: #606f7b;">Previous {{ ucfirst($salesPeriod) }}</div>
                                    <div class="fw-bold" style="color: #606f7b; font-size: 1.1rem;">₱{{ number_format($previousSales, 2) }}</div>
                                    <div class="mt-1" style="font-size: 0.85rem; color: {{ $change >= 0 ? '#16a34a' : '#e3342f' }};">
                                        <i class="bi bi-arrow-{{ $change >= 0 ? 'up' : 'down' }}"></i>
                                        {{ number_format(abs($change), 1) }}%
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="d-flex flex-column h-100 justify-content-center">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span style="font-size: 0.9rem; color: #606f7b; font-weight: 600;">Sales Performance</span>
                                        @if($previousSales > 0)
                                        <span style="font-size: 0.85rem; color: {{ $change >= 0 ? '#16a34a' : '#e3342f' }};">
                                            {{ $change >= 0 ? '+' : '' }}{{ number_format($change, 1) }}%
                                        </span>
                                        @endif
                                    </div>
                                    @if($previousSales > 0)
                                    <div class="progress" style="height: 12px; background: #CFD8DC; border-radius: 0.5rem;">
                                        @php
                                            $maxSales = max($sales, $previousSales);
                                            $salesPercent = $maxSales > 0 ? ($sales / $maxSales * 100) : 0;
                                        @endphp
                                        <div class="progress-bar" style="background: linear-gradient(135deg, #00B8D4, #01579B); width: {{ $salesPercent }}%; border-radius: 0.5rem;"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-2" style="font-size: 0.75rem; color: #606f7b;">
                                        <span>Current: ₱{{ number_format($sales, 2) }}</span>
                                        <span>Previous: ₱{{ number_format($previousSales, 2) }}</span>
                                    </div>
                                    @else
                                    <div class="text-center py-3" style="color: #CFD8DC;">
                                        <i class="bi bi-info-circle me-1"></i>No previous data for comparison
                                    </div>
                                    @endif
                                </div>
                                <div class="mt-3 pt-3" style="border-top: 1px solid #e0e0e0;">
                                    <a href="{{ $salesReportLink }}" class="btn w-100" style="background: #00B8D4; color: white; border: none;">
                                        <i class="bi bi-graph-up-arrow me-2"></i>View Detailed Sales Report
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Delivery Notifications -->
        <div class="col-12 col-lg-8">
            <div class="content-card">
                <div class="content-card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                    <h5>
                        <i class="bi bi-bell me-2"></i>Delivery Notifications
                    </h5>
                    <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2 w-100 w-md-auto">
                        <form action="{{ route('dashboard') }}" method="GET" class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2 w-100 w-md-auto">
                            <input type="text" name="search" class="form-control form-control-sm search-control" placeholder="Search customer" value="{{ request('search') }}" style="min-width: 150px;">
                            <select name="order_period" class="form-select form-select-sm search-control" style="min-width: 140px;">
                                <option value="today" {{ request('order_period', 'today') == 'today' ? 'selected' : '' }}>Today</option>
                                <option value="week" {{ request('order_period') == 'week' ? 'selected' : '' }}>This Week</option>
                                <option value="month" {{ request('order_period') == 'month' ? 'selected' : '' }}>This Month</option>
                            </select>
                            <input type="hidden" name="per_page" value="{{ $perPage }}">
                            <button type="submit" class="btn btn-sm w-100 w-sm-auto" style="background: #00B8D4; color: white; border: none;">
                                <i class="bi bi-search me-1"></i> Search
                            </button>
                            <a href="{{ route('deliveries.index', ['status' => 'pending']) }}" class="btn btn-sm w-100 w-sm-auto" style="background: #00B8D4; color: white; border: none;">
                                View All
                            </a>
                        </form>
                    </div>
                </div>
                <div class="p-3" style="max-height: 600px; overflow-y: auto;">
                    @forelse($deliveryNotifications as $delivery)
                    <div class="notification-item mb-3 p-3" style="background: {{ $delivery->payment_status == 'unpaid' ? '#fff3cd' : '#f8f9fa' }}; border-left: 4px solid {{ $delivery->payment_status == 'unpaid' ? '#d97706' : '#00B8D4' }}; border-radius: 0.5rem; transition: all 0.2s;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="avatar-circle me-3" style="background: #00B8D4; color: white; width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.2rem;">
                                        {{ substr($delivery->customer->name, 0, 1) }}
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <h6 class="mb-0 fw-bold" style="color: #01579B;">{{ $delivery->customer->name }}</h6>
                                            <span class="badge-modern badge-warning-modern">Pending Delivery</span>
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center gap-3" style="font-size: 0.9rem; color: #606f7b;">
                                            <span><i class="bi bi-hash me-1"></i>Order #{{ $delivery->id }}</span>
                                            <span><i class="bi bi-cart me-1"></i>{{ $delivery->quantity }} gallon(s)</span>
                                            <span><i class="bi bi-cash-coin me-1"></i>₱{{ number_format($delivery->total_amount, 2) }}</span>
                                        </div>
                                        @if($delivery->customer->phone)
                                        <div class="mt-2" style="font-size: 0.85rem; color: #606f7b;">
                                            <i class="bi bi-telephone me-1"></i>{{ $delivery->customer->phone }}
                                        </div>
                                        @endif
                                        @if($delivery->deliveryPerson)
                                        <div class="mt-2" style="font-size: 0.85rem; color: #606f7b;">
                                            <i class="bi bi-person-badge me-1"></i>Assigned to: {{ $delivery->deliveryPerson->name }}
                                        </div>
                                        @else
                                        <div class="mt-2" style="font-size: 0.85rem; color: #d97706;">
                                            <i class="bi bi-exclamation-triangle me-1"></i>No delivery person assigned
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-2 pt-2" style="border-top: 1px solid #e0e0e0;">
                                    <div style="font-size: 0.85rem; color: #606f7b;">
                                        <i class="bi bi-clock me-1"></i>{{ $delivery->created_at->diffForHumans() }}
                                    </div>
                                    <div class="d-flex gap-2">
                                        <span class="badge-modern {{ $delivery->payment_status == 'paid' ? 'badge-success-modern' : 'badge-warning-modern' }}">
                                            <i class="bi bi-{{ $delivery->payment_status == 'paid' ? 'check-circle' : 'exclamation-circle' }} me-1"></i>{{ ucfirst($delivery->payment_status) }}
                                        </span>
                                        <a href="{{ route('deliveries.show', $delivery->id) }}" class="btn btn-sm" style="background: #00B8D4; color: white; border: none; padding: 0.25rem 0.75rem;">
                                            <i class="bi bi-eye me-1"></i>View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="bi bi-bell-slash" style="font-size: 3rem; color: #CFD8DC;"></i>
                        <p class="mt-3 text-muted">
                            @if(request('search'))
                                No delivery notifications found for "{{ request('search') }}"
                            @else
                                No pending delivery notifications for {{ request('order_period', 'today') == 'today' ? 'today' : (request('order_period') == 'week' ? 'this week' : 'this month') }}
                            @endif
                        </p>
                        <a href="{{ route('deliveries.index', ['status' => 'pending']) }}" class="btn mt-2" style="background: #00B8D4; color: white; border: none;">
                            View All Deliveries
                        </a>
                    </div>
                    @endforelse
                </div>
                @if($deliveryNotifications->hasPages() || $deliveryNotifications->count() > 0)
                <div class="px-4 py-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3" style="background: #F5F5F5;">
                    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-2">
                        <span style="color: #606f7b;">Show:</span>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('dashboard', array_merge(request()->except('per_page', 'page'), ['per_page' => 10])) }}" 
                               class="btn {{ $perPage == 10 ? 'btn-primary' : 'btn-outline-secondary' }}" 
                               style="{{ $perPage == 10 ? 'background: #00B8D4; border-color: #00B8D4;' : '' }}">10</a>
                            <a href="{{ route('dashboard', array_merge(request()->except('per_page', 'page'), ['per_page' => 25])) }}" 
                               class="btn {{ $perPage == 25 ? 'btn-primary' : 'btn-outline-secondary' }}"
                               style="{{ $perPage == 25 ? 'background: #00B8D4; border-color: #00B8D4;' : '' }}">25</a>
                            <a href="{{ route('dashboard', array_merge(request()->except('per_page', 'page'), ['per_page' => 50])) }}" 
                               class="btn {{ $perPage == 50 ? 'btn-primary' : 'btn-outline-secondary' }}"
                               style="{{ $perPage == 50 ? 'background: #00B8D4; border-color: #00B8D4;' : '' }}">50</a>
                        </div>
                    </div>
                    <div>
                        {{ $deliveryNotifications->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-12 col-lg-4">
            <!-- Quick Actions -->
            <div class="content-card">
                <div class="content-card-header">
                    <h5>
                        <i class="bi bi-lightning-charge me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="p-3">
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="{{ route('orders.create') }}" class="quick-action-btn">
                                <i class="bi bi-plus-circle"></i>
                                <span>New Order</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('orders.walkin') }}" class="quick-action-btn">
                                <i class="bi bi-person-plus"></i>
                                <span>Walk-in</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('customers.create') }}" class="quick-action-btn">
                                <i class="bi bi-person-add"></i>
                                <span>Add Customer</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('deliveries.index') }}" class="quick-action-btn">
                                <i class="bi bi-truck"></i>
                                <span>Deliveries</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
