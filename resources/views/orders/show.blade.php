@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-6 fw-bold text-primary">
            <i class="bi bi-currency-dollar me-2"></i>Order #{{ $order->id }}
        </h1>
        <div>
            <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-primary me-2">
                <i class="bi bi-pencil me-1"></i> Edit Order
            </a>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to Orders
            </a>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Order Details</h5>
                        <div>
                            <span class="badge {{ $order->order_status === 'completed' ? 'bg-success' : ($order->order_status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                {{ ucfirst($order->order_status) }}
                            </span>
                            @if($order->is_senior_pwd)
                                <span class="badge {{ $order->discount_type === 'senior' ? 'badge-senior' : 'badge-pwd' }} ms-1">
                                    {{ $order->discount_type === 'senior' ? 'Senior' : 'PWD' }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-12 col-md-6 mb-4 mb-md-0">
                            <h6 class="text-muted mb-3">Customer Information</h6>
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-circle bg-primary me-3">
                                    {{ substr($order->customer->name, 0, 1) }}
                                </div>
                                <div>
                                    <h5 class="mb-1">{{ $order->customer->name }}</h5>
                                    <a href="{{ route('customers.show', $order->customer->id) }}" class="text-decoration-none">
                                        <i class="bi bi-person-circle me-1"></i> View Profile
                                    </a>
                                </div>
                            </div>
                            <p class="mb-1"><i class="bi bi-telephone me-2 text-muted"></i> {{ $order->customer->phone }}</p>
                            <p class="mb-3">
                                <i class="bi bi-geo-alt me-2 text-muted"></i>
                                @if($order->customer->block || $order->customer->street || $order->customer->barangay || $order->customer->city || $order->customer->province || $order->customer->zip_code)
                                    {{ $order->customer->block ?? '' }}{{ $order->customer->block && $order->customer->street ? ', ' : '' }}{{ $order->customer->street ?? '' }}{{ ($order->customer->block || $order->customer->street) && $order->customer->barangay ? ', ' : '' }}{{ $order->customer->barangay ?? '' }}{{ ($order->customer->block || $order->customer->street || $order->customer->barangay) && $order->customer->city ? ', ' : '' }}{{ $order->customer->city ?? '' }}{{ ($order->customer->block || $order->customer->street || $order->customer->barangay || $order->customer->city) && $order->customer->province ? ', ' : '' }}{{ $order->customer->province ?? '' }}{{ ($order->customer->block || $order->customer->street || $order->customer->barangay || $order->customer->city || $order->customer->province) && $order->customer->zip_code ? ' ' : '' }}{{ $order->customer->zip_code ?? '' }}{{ ($order->customer->block || $order->customer->street || $order->customer->barangay || $order->customer->city || $order->customer->province || $order->customer->zip_code) && $order->customer->address ? ' - ' : '' }}{{ $order->customer->address ?? '' }}
                                @else
                                    {{ $order->customer->address ?? 'No address provided' }}
                                @endif
                            </p>
                        </div>
                        <div class="col-12 col-md-6">
                            <h6 class="text-muted mb-3">Order Information</h6>
                            <p class="mb-1">
                                <span class="text-muted">Created By:</span>
                                <span class="ms-2">{{ $order->user->name }}</span>
                            </p>
                            <p class="mb-1">
                                <span class="text-muted">Created On:</span>
                                <span class="ms-2">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                            </p>
                            @if($order->is_delivery)
                            <p class="mb-1">
                                <span class="text-muted">Delivery Type:</span>
                                <span class="badge bg-info text-white ms-2">Delivery</span>
                            </p>
                            <p class="mb-1">
                                <span class="text-muted">Delivery Person:</span>
                                <span class="ms-2">{{ $order->deliveryPerson->name ?? 'Not Assigned' }}</span>
                            </p>
                            @if($order->delivery_date)
                            <p class="mb-1">
                                <span class="text-muted">Delivered On:</span>
                                <span class="ms-2">{{ Carbon\Carbon::parse($order->delivery_date)->format('M d, Y h:i A') }}</span>
                            </p>
                            @endif
                            @else
                            <p class="mb-1">
                                <span class="text-muted">Delivery Type:</span>
                                <span class="badge bg-secondary text-white ms-2">Pick-up</span>
                            </p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ ucfirst($order->water_type ?? 'distilled') }} Water Container</td>
                                    <td class="text-center">{{ $order->quantity }}</td>
                                    <td class="text-end">₱{{ number_format($order->water_price, 2) }}</td>
                                    <td class="text-end">₱{{ number_format($order->quantity * $order->water_price, 2) }}</td>
                                </tr>
                                @if($order->is_delivery)
                                <tr>
                                    <td>Delivery Fee</td>
                                    <td class="text-center">{{ $order->quantity }}</td>
                                    <td class="text-end">
                                        @if($order->delivery_fee == 0)
                                            <span class="text-success fw-bold">FREE</span>
                                            @if($order->quantity >= 3)
                                                <small class="text-muted d-block">(3+ containers)</small>
                                            @endif
                                        @else
                                            ₱{{ number_format($order->delivery_fee, 2) }}
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($order->delivery_fee == 0)
                                            <span class="text-success fw-bold">FREE</span>
                                        @else
                                            ₱{{ number_format($order->quantity * $order->delivery_fee, 2) }}
                                        @endif
                                    </td>
                                </tr>
                                @endif
                                
                                @if($order->is_senior_pwd && $order->discount_amount > 0)
                                <tr class="table-success">
                                    <td colspan="3" class="text-end fw-semibold">
                                        <i class="bi bi-person-badge me-1"></i>
                                        Senior/PWD Discount ({{ $order->discount_percentage ?? 20 }}%)
                                        @if($order->senior_pwd_id)
                                            <br><small class="text-muted fw-normal">ID: {{ $order->senior_pwd_id }}</small>
                                        @endif
                                    </td>
                                    <td class="text-end fw-semibold text-success">
                                        -₱{{ number_format($order->discount_amount, 2) }}
                                    </td>
                                </tr>
                                @endif
                                
                                @if($order->vat_amount > 0)
                                <tr class="table-info">
                                    <td colspan="3" class="text-end fw-semibold">
                                        <i class="bi bi-percent me-1"></i>
                                        VAT ({{ $order->vat_percentage ?? 12 }}%)
                                    </td>
                                    <td class="text-end fw-semibold text-info">₱{{ number_format($order->vat_amount, 2) }}</td>
                                </tr>
                                @endif
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <th colspan="3" class="text-end">Total</th>
                                    <th class="text-end fs-5">₱{{ number_format($order->total_amount, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                        
                        <div class="mt-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1">
                                        <span class="text-muted">Subtotal:</span>
                                        <span class="ms-2 fw-semibold">₱{{ number_format($order->subtotal_amount ?? ($order->quantity * $order->water_price) + ($order->is_delivery ? ($order->quantity * $order->delivery_fee) : 0), 2) }}</span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    @if($order->is_senior_pwd)
                                    <p class="mb-1">
                                        <span class="text-muted">Discount Applied:</span>
                                        <span class="ms-2 fw-semibold text-success">{{ $order->discount_percentage ?? 20 }}%</span>
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted me-2">Payment Status:</span>
                            <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                            
                            @if($order->payment_status === 'paid')
                            <span class="ms-3">
                                <span class="text-muted">Method:</span>
                                <span class="ms-1">{{ ucfirst($order->payment_method) }}</span>
                            </span>
                            
                            @if($order->payment_method === 'gcash' && $order->payment_reference)
                            <span class="ms-3">
                                <span class="text-muted">Reference:</span>
                                <span class="ms-1">{{ $order->payment_reference }}</span>
                            </span>
                            @endif
                            @endif
                        </div>
                        
                        @if($order->order_status === 'pending')
                        <div class="d-flex gap-2">
                            {{-- Show Mark Complete button based on conditions --}}
                            @if(
                                // Condition 1: Anyone can complete non-delivery orders (walk-in/pickup)
                                !$order->is_delivery ||
                                
                                // Condition 2: Anyone can complete paid orders
                                $order->payment_status == 'paid' ||
                                
                                // Condition 3: Delivery rider can complete their assigned unpaid orders
                                (auth()->user()->role == 'delivery' && $order->delivery_user_id == auth()->id()) ||
                                
                                // Condition 4: Admin/Helper can complete if no delivery rider assigned
                                !$order->delivery_user_id
                            )
                            <form method="POST" action="{{ route('orders.complete', $order->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-check-circle me-1"></i> Mark as Completed
                                </button>
                            </form>
                            @endif
                            
                            <form method="POST" action="{{ route('orders.cancel', $order->id) }}" onsubmit="return confirm('Are you sure you want to cancel this order?')">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-x-circle me-1"></i> Cancel Order
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            @if($order->notes)
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Order Notes</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $order->notes }}</p>
                </div>
            </div>
            @endif
            
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Inventory Transactions</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Quantity Change</th>
                                    <th>Date</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->inventoryTransactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->inventoryItem->name }}</td>
                                    <td>
                                        <span class="badge bg-danger">{{ $transaction->quantity_change }}</span>
                                    </td>
                                    <td>{{ $transaction->created_at->format('M d, Y h:i A') }}</td>
                                    <td>{{ $transaction->notes }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3">No inventory transactions found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-lg-4 mt-4 mt-lg-0">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Order Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-outline-primary">
                            <i class="bi bi-pencil me-1"></i> Edit Order
                        </a>
                        
                        @if($order->order_status === 'pending' && $order->is_delivery)
                        <a href="{{ route('deliveries.show', $order->id) }}" class="btn btn-outline-info">
                            <i class="bi bi-truck me-1"></i> Manage Delivery
                        </a>
                        @endif
                        
                        {{-- Show Print Receipt button only for completed or paid orders --}}
                        @if($order->order_status === 'completed' || $order->payment_status === 'paid')
                        <button type="button" class="btn btn-outline-success" onclick="printReceipt()">
                            <i class="bi bi-printer me-1"></i> Print Receipt
                        </button>
                        @endif
                        
                        {{-- Show Record Payment button for pending unpaid non-delivery orders --}}
                        @if($order->order_status === 'pending' && !$order->is_delivery && $order->payment_status === 'unpaid')
                        <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-outline-warning">
                            <i class="bi bi-cash me-1"></i> Record Payment
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Payment Summary</h5>
                        @if($order->is_senior_pwd)
                        <span class="badge {{ $order->discount_type === 'senior' ? 'badge-senior' : 'badge-pwd' }}">
                            {{ $order->discount_type === 'senior' ? 'Senior' : 'PWD' }}
                        </span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span>₱{{ number_format($order->subtotal_amount ?? ($order->quantity * $order->water_price) + ($order->is_delivery ? ($order->quantity * $order->delivery_fee) : 0), 2) }}</span>
                    </div>
                    
                    @if($order->is_senior_pwd && $order->discount_amount > 0)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">
                            <i class="bi bi-person-badge me-1"></i>
                            Discount ({{ $order->discount_percentage ?? 20 }}%)
                        </span>
                        <span class="text-success">-₱{{ number_format($order->discount_amount, 2) }}</span>
                    </div>
                    @endif
                    
                    @if($order->vat_amount > 0)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">
                            <i class="bi bi-percent me-1"></i>
                            VAT ({{ $order->vat_percentage ?? 12 }}%)
                        </span>
                        <span>₱{{ number_format($order->vat_amount, 2) }}</span>
                    </div>
                    @endif
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total Amount</span>
                        <span class="fs-5">₱{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                    
                    <hr>
                    
                    <div class="mt-3">
                        <p class="mb-1">
                            <span class="text-muted">Payment Status:</span>
                            <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }} ms-2">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </p>
                        
                        @if($order->payment_status === 'paid')
                        <p class="mb-1">
                            <span class="text-muted">Payment Method:</span>
                            <span class="ms-2">{{ ucfirst($order->payment_method) }}</span>
                        </p>
                        
                        @if($order->payment_method === 'gcash' && $order->payment_reference)
                        <p class="mb-0">
                            <span class="text-muted">Reference No:</span>
                            <span class="ms-2">{{ $order->payment_reference }}</span>
                        </p>
                        @endif
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Customer's Recent Orders</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($order->customer->orders()->where('id', '!=', $order->id)->latest()->take(5)->get() as $recentOrder)
                        <a href="{{ route('orders.show', $recentOrder->id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold">Order #{{ $recentOrder->id }}</div>
                                    <small>{{ $recentOrder->created_at->format('M d, Y') }}</small>
                                </div>
                                <div>
                                    <span class="badge {{ $recentOrder->order_status === 'completed' ? 'bg-success' : ($recentOrder->order_status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ ucfirst($recentOrder->order_status) }}
                                    </span>
                                    <div>₱{{ number_format($recentOrder->total_amount, 2) }}</div>
                                </div>
                            </div>
                        </a>
                        @endforeach
                        
                        @if($order->customer->orders()->where('id', '!=', $order->id)->count() === 0)
                        <div class="list-group-item text-center py-3">
                            <span class="text-muted">No other orders found</span>
                        </div>
                        @endif
                    </div>
                </div>
                @if($order->customer->orders()->where('id', '!=', $order->id)->count() > 0)
                <div class="card-footer bg-white">
                    <a href="{{ route('customers.show', $order->customer->id) }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-eye me-1"></i> View All Orders
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Receipt Print Template (Hidden) -->
<div id="receipt-template" class="d-none">
    <div style="max-width: 300px; font-family: 'Courier New', monospace; padding: 20px;">
        <div style="text-align: center; margin-bottom: 20px;">
            <h3 style="margin-bottom: 5px;"><span style="color: #01579B;">CLEAR</span><span style="color: #00B8D4;">pro</span> Water Station</h3>
            <p style="margin: 5px 0;">Refilling Station</p>
            <p style="margin: 5px 0;">{{ now()->format('M d, Y h:i A') }}</p>
        </div>
        
        <div style="margin-bottom: 15px;">
            <p style="margin: 2px 0;"><strong>Order #:</strong> {{ $order->id }}</p>
            <p style="margin: 2px 0;"><strong>Customer:</strong> {{ $order->customer->name }}</p>
            <p style="margin: 2px 0;"><strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
            @if($order->is_senior_pwd)
            <p style="margin: 2px 0;">
                <strong>Discount:</strong> {{ $order->discount_type === 'senior' ? 'Senior Citizen' : 'PWD' }}
                @if($order->senior_pwd_id)
                    <br>ID: {{ $order->senior_pwd_id }}
                @endif
            </p>
            @endif
        </div>
        
        <div style="margin-bottom: 15px;">
            <table style="width: 100%; border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 10px 0;">
                <tr>
                    <th style="text-align: left;">Item</th>
                    <th style="text-align: right;">Qty</th>
                    <th style="text-align: right;">Price</th>
                    <th style="text-align: right;">Total</th>
                </tr>
                <tr>
                    <td style="text-align: left;">{{ ucfirst($order->water_type ?? 'distilled') }} Water</td>
                    <td style="text-align: right;">{{ $order->quantity }}</td>
                    <td style="text-align: right;">₱{{ number_format($order->water_price, 2) }}</td>
                    <td style="text-align: right;">₱{{ number_format($order->quantity * $order->water_price, 2) }}</td>
                </tr>
                @if($order->is_delivery)
                <tr>
                    <td style="text-align: left;">Delivery</td>
                    <td style="text-align: right;">{{ $order->quantity }}</td>
                    <td style="text-align: right;">
                        @if($order->delivery_fee == 0)
                            FREE
                        @else
                            ₱{{ number_format($order->delivery_fee, 2) }}
                        @endif
                    </td>
                    <td style="text-align: right;">
                        @if($order->delivery_fee == 0)
                            FREE
                        @else
                            ₱{{ number_format($order->quantity * $order->delivery_fee, 2) }}
                        @endif
                    </td>
                </tr>
                @endif
                
                <!-- Subtotal Row -->
                <tr>
                    <td colspan="3" style="text-align: right; padding-top: 5px; border-top: 1px dashed #ccc;">
                        <strong>Subtotal</strong>
                    </td>
                    <td style="text-align: right; padding-top: 5px; border-top: 1px dashed #ccc;">
                        <strong>₱{{ number_format($order->subtotal_amount ?? ($order->quantity * $order->water_price) + ($order->is_delivery ? ($order->quantity * $order->delivery_fee) : 0), 2) }}</strong>
                    </td>
                </tr>
                
                @if($order->is_senior_pwd && $order->discount_amount > 0)
                <tr>
                    <td colspan="3" style="text-align: right;">
                        Discount ({{ $order->discount_percentage ?? 20 }}%)
                    </td>
                    <td style="text-align: right; color: #dc3545;">
                        -₱{{ number_format($order->discount_amount, 2) }}
                    </td>
                </tr>
                @endif
                
                @if($order->vat_amount > 0)
                <tr>
                    <td colspan="3" style="text-align: right;">
                        VAT ({{ $order->vat_percentage ?? 12 }}%)
                    </td>
                    <td style="text-align: right;">₱{{ number_format($order->vat_amount, 2) }}</td>
                </tr>
                @endif
                
                <tr>
                    <td colspan="3" style="text-align: right; padding-top: 10px; border-top: 1px dashed #000;">
                        <strong>TOTAL</strong>
                    </td>
                    <td style="text-align: right; padding-top: 10px; border-top: 1px dashed #000;">
                        <strong>₱{{ number_format($order->total_amount, 2) }}</strong>
                    </td>
                </tr>
            </table>
        </div>
        
        <div style="margin-bottom: 15px;">
            <p style="margin: 2px 0;"><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>
            @if($order->payment_status === 'paid')
            <p style="margin: 2px 0;"><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
            @if($order->payment_method === 'gcash' && $order->payment_reference)
            <p style="margin: 2px 0;"><strong>Reference:</strong> {{ $order->payment_reference }}</p>
            @endif
            @endif
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <p style="margin: 5px 0;">Thank you for your purchase!</p>
            <p style="margin: 5px 0;">Feel Free to Contact Us.</p>
            
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.avatar-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 1.2rem;
}

.badge-senior {
    background-color: #ff6b6b !important;
    color: white !important;
}

.badge-pwd {
    background-color: #4ecdc4 !important;
    color: white !important;
}

.table-success {
    background-color: rgba(40, 167, 69, 0.1) !important;
}

.table-success td {
    border-color: rgba(40, 167, 69, 0.2) !important;
}

.table-info {
    background-color: rgba(23, 162, 184, 0.1) !important;
}

.table-info td {
    border-color: rgba(23, 162, 184, 0.2) !important;
}

.list-group-item-action:hover {
    background-color: #f8f9fa;
}

@media print {
    body * {
        visibility: hidden;
    }
    #receipt-template, #receipt-template * {
        visibility: visible;
    }
    #receipt-template {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .no-print {
        display: none !important;
    }
}
</style>
@endsection

@section('scripts')
<script>
function printReceipt() {
    const receiptWindow = window.open('', '_blank');
    receiptWindow.document.write('<html><head><title>Order Receipt</title>');
    receiptWindow.document.write('<style>body { font-family: Arial, sans-serif; } @media print { body { margin: 0; padding: 0; } }</style>');
    receiptWindow.document.write('</head><body>');
    receiptWindow.document.write(document.getElementById('receipt-template').innerHTML);
    receiptWindow.document.write('</body></html>');
    receiptWindow.document.close();
    
    receiptWindow.onload = function() {
        receiptWindow.print();
    };
}
</script>
@endsection