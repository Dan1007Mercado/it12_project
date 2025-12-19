@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-6 fw-bold text-primary">
            <i class="bi bi-pencil-square me-2"></i>Edit Order #{{ $order->id }}
        </h1>
        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Order
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex">
                <div class="me-3">
                    <i class="bi bi-exclamation-triangle-fill fs-3"></i>
                </div>
                <div>
                    <h5 class="alert-heading">Please fix the following errors:</h5>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('orders.update', $order->id) }}">
                @csrf
                @method('PUT')
                
                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <h5 class="card-title text-primary mb-3">Order Details</h5>
                        
                        <div class="mb-3">
                            <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                            <select class="form-select @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" required>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} ({{ $customer->phone }})
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ old('quantity', $order->quantity) }}" min="1" required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="water_type" class="form-label">Water Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('water_type') is-invalid @enderror" id="water_type" name="water_type" required>
                                <option value="distilled" {{ old('water_type', $order->water_type) == 'distilled' ? 'selected' : '' }}>Distilled</option>
                                <option value="alkaline" {{ old('water_type', $order->water_type) == 'alkaline' ? 'selected' : '' }}>Alkaline</option>
                            </select>
                            @error('water_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="water_price" class="form-label">Water Price (per unit) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" class="form-control @error('water_price') is-invalid @enderror" id="water_price" name="water_price" value="{{ old('water_price', $order->water_price) }}" min="0" step="0.01" required>
                                @error('water_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Price per container</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="order_status" class="form-label">Order Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('order_status') is-invalid @enderror" id="order_status" name="order_status" required>
                                <option value="pending" {{ old('order_status', $order->order_status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ old('order_status', $order->order_status) == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="completed" {{ old('order_status', $order->order_status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ old('order_status', $order->order_status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('order_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_delivery" name="is_delivery" value="1" {{ old('is_delivery', $order->is_delivery) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_delivery">
                                    Delivery Order
                                </label>
                            </div>
                        </div>
                        
                        <div id="deliverySection" class="{{ old('is_delivery', $order->is_delivery) ? '' : 'd-none' }}">
                            <div class="mb-3">
                                <label for="delivery_user_id" class="form-label">Delivery Personnel</label>
                                <select class="form-select @error('delivery_user_id') is-invalid @enderror" id="delivery_user_id" name="delivery_user_id">
                                    <option value="">Select delivery personnel</option>
                                    @foreach($deliveryPersonnel as $personnel)
                                        <option value="{{ $personnel->id }}" {{ old('delivery_user_id', $order->delivery_user_id) == $personnel->id ? 'selected' : '' }}>
                                            {{ $personnel->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('delivery_user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="delivery_fee" class="form-label">Delivery Fee</label>
                                <div class="input-group">
                                    <span class="input-group-text">₱</span>
                                    <input type="number" class="form-control @error('delivery_fee') is-invalid @enderror" id="delivery_fee" name="delivery_fee" value="{{ old('delivery_fee', $order->delivery_fee) }}" min="0" step="0.01">
                                    @error('delivery_fee')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text">Leave as 0 for free delivery</div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $order->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-12 col-md-6">
                        <h5 class="card-title text-primary mb-3">Payment & Discount Details</h5>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_senior_pwd" name="is_senior_pwd" value="1" {{ old('is_senior_pwd', $order->is_senior_pwd) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_senior_pwd">
                                    Senior Citizen/PWD
                                </label>
                            </div>
                        </div>
                        
                        <div id="seniorPwdSection" class="{{ old('is_senior_pwd', $order->is_senior_pwd) ? '' : 'd-none' }}">
                            <div class="mb-3">
                                <label for="senior_pwd_id" class="form-label">Senior/PWD ID Number</label>
                                <input type="text" class="form-control @error('senior_pwd_id') is-invalid @enderror" id="senior_pwd_id" name="senior_pwd_id" value="{{ old('senior_pwd_id', $order->senior_pwd_id) }}">
                                @error('senior_pwd_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="discount_type" class="form-label">Discount Type</label>
                                <select class="form-select @error('discount_type') is-invalid @enderror" id="discount_type" name="discount_type">
                                    <option value="">No Discount</option>
                                    <option value="senior" {{ old('discount_type', $order->discount_type) == 'senior' ? 'selected' : '' }}>Senior Citizen (20%)</option>
                                    <option value="pwd" {{ old('discount_type', $order->discount_type) == 'pwd' ? 'selected' : '' }}>PWD (20%)</option>
                                </select>
                                @error('discount_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="discount_amount" class="form-label">Discount Amount</label>
                                <div class="input-group">
                                    <span class="input-group-text">₱</span>
                                    <input type="number" class="form-control @error('discount_amount') is-invalid @enderror" id="discount_amount" name="discount_amount" value="{{ old('discount_amount', $order->discount_amount) }}" min="0" step="0.01">
                                    @error('discount_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="payment_status" class="form-label">Payment Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('payment_status') is-invalid @enderror" id="payment_status" name="payment_status" required>
                                <option value="pending" {{ old('payment_status', $order->payment_status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ old('payment_status', $order->payment_status) == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="partially_paid" {{ old('payment_status', $order->payment_status) == 'partially_paid' ? 'selected' : '' }}>Partially Paid</option>
                            </select>
                            @error('payment_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div id="paymentMethodSection" class="{{ old('payment_status', $order->payment_status) == 'pending' ? 'd-none' : '' }}">
                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Payment Method</label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method">
                                    <option value="">Select payment method</option>
                                    <option value="cash" {{ old('payment_method', $order->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="gcash" {{ old('payment_method', $order->payment_method) == 'gcash' ? 'selected' : '' }}>GCash</option>
                                    <option value="card" {{ old('payment_method', $order->payment_method) == 'card' ? 'selected' : '' }}>Credit/Debit Card</option>
                                    <option value="bank_transfer" {{ old('payment_method', $order->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div id="paymentReferenceSection" class="{{ in_array(old('payment_method', $order->payment_method), ['gcash', 'card', 'bank_transfer']) ? '' : 'd-none' }}">
                                <div class="mb-3">
                                    <label for="payment_reference" class="form-label">Payment Reference Number</label>
                                    <input type="text" class="form-control @error('payment_reference') is-invalid @enderror" id="payment_reference" name="payment_reference" value="{{ old('payment_reference', $order->payment_reference) }}">
                                    @error('payment_reference')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subtotal_amount" class="form-label">Subtotal Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" class="form-control @error('subtotal_amount') is-invalid @enderror" id="subtotal_amount" name="subtotal_amount" value="{{ old('subtotal_amount', $order->subtotal_amount) }}" min="0" step="0.01" readonly>
                                @error('subtotal_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="total_amount" class="form-label">Total Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" class="form-control @error('total_amount') is-invalid @enderror" id="total_amount" name="total_amount" value="{{ old('total_amount', $order->total_amount) }}" min="0" step="0.01" required>
                                @error('total_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="alert alert-info mt-4">
                            <div class="d-flex">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                <div>
                                    <h6 class="mb-1">Order Calculation</h6>
                                    <div class="small">
                                        <div class="mb-1">Subtotal = (Quantity × Water Price) + Delivery Fee</div>
                                        <div class="mb-1">Total = Subtotal - Discount</div>
                                        <div>Change any field to update amounts automatically.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Update Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form elements
    const quantityInput = document.getElementById('quantity');
    const waterPriceInput = document.getElementById('water_price');
    const deliveryFeeInput = document.getElementById('delivery_fee');
    const discountAmountInput = document.getElementById('discount_amount');
    const subtotalInput = document.getElementById('subtotal_amount');
    const totalInput = document.getElementById('total_amount');
    const isDeliveryCheckbox = document.getElementById('is_delivery');
    const deliverySection = document.getElementById('deliverySection');
    const isSeniorPwdCheckbox = document.getElementById('is_senior_pwd');
    const seniorPwdSection = document.getElementById('seniorPwdSection');
    const discountTypeSelect = document.getElementById('discount_type');
    const paymentStatus = document.getElementById('payment_status');
    const paymentMethodSection = document.getElementById('paymentMethodSection');
    const paymentMethod = document.getElementById('payment_method');
    const paymentReferenceSection = document.getElementById('paymentReferenceSection');
    
    // Calculate amounts
    function calculateAmounts() {
        const quantity = parseFloat(quantityInput.value) || 0;
        const waterPrice = parseFloat(waterPriceInput.value) || 0;
        const deliveryFee = parseFloat(deliveryFeeInput.value) || 0;
        const discountAmount = parseFloat(discountAmountInput.value) || 0;
        
        // Calculate subtotal
        const waterTotal = quantity * waterPrice;
        const subtotal = waterTotal + deliveryFee;
        
        // Calculate total
        const total = Math.max(0, subtotal - discountAmount);
        
        // Update fields
        subtotalInput.value = subtotal.toFixed(2);
        totalInput.value = total.toFixed(2);
        
        // Auto-apply senior/PWD discount
        if (isSeniorPwdCheckbox.checked && discountTypeSelect.value) {
            const discountPercentage = discountTypeSelect.value === 'senior' || discountTypeSelect.value === 'pwd' ? 0.20 : 0;
            const calculatedDiscount = subtotal * discountPercentage;
            discountAmountInput.value = calculatedDiscount.toFixed(2);
            
            // Recalculate total with new discount
            const newTotal = Math.max(0, subtotal - calculatedDiscount);
            totalInput.value = newTotal.toFixed(2);
        }
    }
    
    // Toggle delivery section
    isDeliveryCheckbox.addEventListener('change', function() {
        if (this.checked) {
            deliverySection.classList.remove('d-none');
            deliveryFeeInput.setAttribute('required', 'required');
        } else {
            deliverySection.classList.add('d-none');
            deliveryFeeInput.removeAttribute('required');
            deliveryFeeInput.value = 0;
        }
        calculateAmounts();
    });
    
    // Toggle senior/PWD section
    isSeniorPwdCheckbox.addEventListener('change', function() {
        if (this.checked) {
            seniorPwdSection.classList.remove('d-none');
        } else {
            seniorPwdSection.classList.add('d-none');
            discountTypeSelect.value = '';
            discountAmountInput.value = 0;
        }
        calculateAmounts();
    });
    
    // Auto-calculate discount when discount type changes
    discountTypeSelect.addEventListener('change', function() {
        if (this.value) {
            calculateAmounts();
        }
    });
    
    // Toggle payment method section
    paymentStatus.addEventListener('change', function() {
        if (this.value === 'pending') {
            paymentMethodSection.classList.add('d-none');
            paymentMethod.removeAttribute('required');
            // Add hidden field for payment method 'none'
            if (!document.getElementById('payment_method_hidden')) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.id = 'payment_method_hidden';
                hiddenInput.name = 'payment_method';
                hiddenInput.value = 'none';
                paymentMethodSection.appendChild(hiddenInput);
            }
        } else {
            paymentMethodSection.classList.remove('d-none');
            paymentMethod.setAttribute('required', 'required');
            // Remove hidden field if exists
            const hiddenInput = document.getElementById('payment_method_hidden');
            if (hiddenInput) {
                hiddenInput.remove();
            }
        }
    });
    
    // Toggle payment reference section
    paymentMethod.addEventListener('change', function() {
        if (['gcash', 'card', 'bank_transfer'].includes(this.value)) {
            paymentReferenceSection.classList.remove('d-none');
            document.getElementById('payment_reference').setAttribute('required', 'required');
        } else {
            paymentReferenceSection.classList.add('d-none');
            document.getElementById('payment_reference').removeAttribute('required');
        }
    });
    
    // Initialize payment method hidden field if status is pending
    if (paymentStatus.value === 'pending' && !document.getElementById('payment_method_hidden')) {
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.id = 'payment_method_hidden';
        hiddenInput.name = 'payment_method';
        hiddenInput.value = 'none';
        paymentMethodSection.appendChild(hiddenInput);
    }
    
    // Auto-calculate on input changes
    [quantityInput, waterPriceInput, deliveryFeeInput, discountAmountInput].forEach(input => {
        input.addEventListener('input', calculateAmounts);
    });
    
    // Calculate on page load
    calculateAmounts();
    
    // Initialize sections based on current values
    if (!isDeliveryCheckbox.checked) {
        deliverySection.classList.add('d-none');
    }
    
    if (!isSeniorPwdCheckbox.checked) {
        seniorPwdSection.classList.add('d-none');
    }
    
    if (paymentStatus.value === 'pending') {
        paymentMethodSection.classList.add('d-none');
    }
    
    if (!['gcash', 'card', 'bank_transfer'].includes(paymentMethod.value)) {
        paymentReferenceSection.classList.add('d-none');
    }
});
</script>
@endsection