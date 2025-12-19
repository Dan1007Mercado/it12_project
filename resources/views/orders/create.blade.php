@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-6 fw-bold text-primary">
            <i class="bi bi-cart-plus me-2"></i>Create New Order
        </h1>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Orders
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

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form id="orderForm" method="POST" action="{{ route('orders.store') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <h5 class="card-title text-primary mb-3">Customer Information</h5>
                            
                            <div class="form-group mb-3">
                                <label for="customer_search" class="form-label">Customer <span class="text-danger">*</span></label>
                                <div class="position-relative">
                                    <input type="text" 
                                           class="form-control @error('customer_id') is-invalid @enderror" 
                                           id="customer_search" 
                                           name="customer_search" 
                                           value="{{ old('customer_search') }}"
                                           placeholder="Type to search or select customer..."
                                           autocomplete="off"
                                           required>
                                    <input type="hidden" id="customer_id" name="customer_id" value="{{ old('customer_id') }}">
                                    <div id="customerSuggestions" class="list-group position-absolute w-100" style="z-index: 1000; max-height: 300px; overflow-y: auto; display: none; margin-top: 2px;"></div>
                                    @error('customer_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="form-text text-muted">Start typing to search for a customer. If not found, you can add a new one.</small>
                                <button type="button" id="addNewCustomerBtn" class="btn btn-sm btn-outline-primary mt-2" data-bs-toggle="modal" data-bs-target="#addCustomerModal" style="display: none;">
                                    <i class="bi bi-person-plus me-1"></i> Add New Customer
                                </button>
                            </div>
                        
                            <div id="customerDetails" class="bg-light p-3 rounded mb-3" style="display: none;">
                                <div class="row">
                                    <div class="col-12 col-sm-6 mb-2 mb-sm-0">
                                        <p class="mb-1"><strong>Phone:</strong> <span id="customerPhone"></span></p>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <p class="mb-1"><strong>Address:</strong> <span id="customerAddress"></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="card-title text-primary mb-3">Order Details</h5>
                            
                            <div class="form-group mb-3">
                                <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" min="1" value="{{ old('quantity', 1) }}" required>
                                    <span class="input-group-text">container(s)</span>
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="water_type" class="form-label">Water Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('water_type') is-invalid @enderror" id="water_type" name="water_type" required>
                                    <option value="distilled" {{ old('water_type', 'distilled') == 'distilled' ? 'selected' : '' }}>Distilled (₱25.00)</option>
                                    <option value="alkaline" {{ old('water_type') == 'alkaline' ? 'selected' : '' }}>Alkaline (₱35.00)</option>
                                </select>
                                @error('water_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="water_price" class="form-label">Water Price per Container <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">₱</span>
                                    <input type="number" step="0.01" class="form-control @error('water_price') is-invalid @enderror" id="water_price" name="water_price" min="0" value="{{ old('water_price', 25.00) }}" required readonly>
                                    @error('water_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="form-text text-muted">Price is automatically set based on water type</small>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="order_status" class="form-label">Order Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('order_status') is-invalid @enderror" id="order_status" name="order_status" required>
                                    <option value="pending" {{ old('order_status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="completed" {{ old('order_status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ old('order_status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                @error('order_status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="form-label d-block">Delivery Type</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_delivery" name="is_delivery" value="1" {{ old('is_delivery') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_delivery">
                                        Delivery (₱5.00 per container, FREE for 3+ containers)
                                    </label>
                                </div>
                            </div>
                            
                            <div id="deliveryFields" class="mb-3" style="{{ old('is_delivery') ? '' : 'display: none;' }}">
                                <label for="delivery_user_id" class="form-label">Assign Delivery Personnel <span class="text-danger">*</span></label>
                                <select class="form-select @error('delivery_user_id') is-invalid @enderror" id="delivery_user_id" name="delivery_user_id" {{ old('is_delivery') ? 'required' : '' }}>
                                    <option value="">Select personnel</option>
                                    @foreach($deliveryPersonnel as $personnel)
                                        <option value="{{ $personnel->id }}" {{ old('delivery_user_id') == $personnel->id ? 'selected' : '' }}>
                                            {{ $personnel->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('delivery_user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-4">
                                <h5 class="card-title text-primary mb-3">Tax & Discount</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="is_senior_pwd" name="is_senior_pwd" value="1" {{ old('is_senior_pwd') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_senior_pwd">
                                                    <i class="bi bi-person-badge me-1"></i> Senior Citizen / PWD
                                                </label>
                                            </div>
                                            <div class="form-text">20% discount will be applied to subtotal</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="apply_vat" name="apply_vat" value="1" {{ old('apply_vat', true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="apply_vat">
                                                <i class="bi bi-percent me-1"></i> Apply 12% VAT
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div id="seniorPwdFields" class="row mb-3" style="{{ old('is_senior_pwd') ? '' : 'display: none;' }}">
                                    <div class="col-md-6">
                                        <label for="senior_pwd_id" class="form-label">Senior/PWD ID Number</label>
                                        <input type="text" class="form-control @error('senior_pwd_id') is-invalid @enderror" id="senior_pwd_id" name="senior_pwd_id" value="{{ old('senior_pwd_id') }}">
                                        @error('senior_pwd_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="discount_type" class="form-label">Discount Type</label>
                                        <select class="form-select @error('discount_type') is-invalid @enderror" id="discount_type" name="discount_type">
                                            <option value="">Select type</option>
                                            <option value="senior" {{ old('discount_type') == 'senior' ? 'selected' : '' }}>Senior Citizen</option>
                                            <option value="pwd" {{ old('discount_type') == 'pwd' ? 'selected' : '' }}>PWD</option>
                                        </select>
                                        @error('discount_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <input type="hidden" id="vat_percentage" name="vat_percentage" value="12">
                                <input type="hidden" id="discount_percentage" name="discount_percentage" value="20">
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="payment_status" class="form-label">Payment Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('payment_status') is-invalid @enderror" id="payment_status" name="payment_status" required>
                                    <option value="paid" {{ old('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="unpaid" {{ old('payment_status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                </select>
                                @error('payment_status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div id="paymentFields" class="{{ old('payment_status') == 'unpaid' ? 'd-none' : '' }}">
                                <div class="form-group mb-3">
                                    <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                                    <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method">
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="gcash" {{ old('payment_method') == 'gcash' ? 'selected' : '' }}>GCash</option>
                                    </select>
                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div id="gcashFields" class="form-group mb-3 {{ old('payment_method') != 'gcash' ? 'd-none' : '' }}">
                                    <label for="payment_reference" class="form-label">GCash Reference Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('payment_reference') is-invalid @enderror" id="payment_reference" name="payment_reference" value="{{ old('payment_reference') }}">
                                    @error('payment_reference')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Submit Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-lg-4 mt-4 mt-lg-0">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Water (<span id="summaryQuantity">1</span> x ₱<span id="summaryWaterPrice">25.00</span>)</span>
                        <span id="waterTotal">₱25.00</span>
                    </div>
                    
                    <div id="deliveryFeeRow" class="d-flex justify-content-between mb-2" style="display: none;">
                        <span>Delivery Fee (<span id="deliveryQuantity">1</span> x <span id="deliveryFeePerUnit">₱5.00</span>)</span>
                        <span id="deliveryTotal">₱5.00</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2 border-top pt-2">
                        <span class="fw-semibold">Subtotal</span>
                        <span id="subtotalAmount" class="fw-semibold">₱25.00</span>
                    </div>
                    
                    <div id="discountRow" class="d-flex justify-content-between mb-2" style="display: none;">
                        <span class="text-success">
                            <i class="bi bi-person-badge me-1"></i>
                            Senior/PWD Discount (<span id="discountPercentage">20</span>%)
                        </span>
                        <span id="discountAmount" class="text-success fw-semibold">-₱0.00</span>
                    </div>
                    
                    <div id="vatRow" class="d-flex justify-content-between mb-2">
                        <span class="text-info">
                            <i class="bi bi-percent me-1"></i>
                            VAT (<span id="vatPercentage">12</span>%)
                        </span>
                        <span id="vatAmount" class="text-info fw-semibold">₱3.00</span>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-2">
                        <span>Total</span>
                        <span id="orderTotal">₱28.00</span>
                    </div>
                    
                    <div class="mt-3 text-muted small">
                        <div id="vatNote" class="mb-1">
                            <i class="bi bi-info-circle me-1"></i>VAT included in total
                        </div>
                        <div id="discountNote" class="mb-1" style="display: none;">
                            <i class="bi bi-info-circle me-1"></i>20% discount applied for Senior/PWD
                        </div>
                        <div id="freeDeliveryNote" class="mb-1" style="display: none;">
                            <i class="bi bi-info-circle me-1"></i>Free delivery for 3+ containers
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm bg-light">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-info-circle me-2"></i>Order Tips
                    </h5>
                    <ul class="card-text">
                        <li>For regular customers, ensure their details are up-to-date</li>
                        <li>Senior/PWD discount (20%) applies before VAT calculation</li>
                        <li>VAT (12%) is calculated on the discounted amount</li>
                        <li>Delivery is free for orders of 3 or more containers</li>
                        <li>Unpaid orders will be marked as "pending"</li>
                        <li>Delivery orders will appear in the Deliveries section</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Customer Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCustomerModalLabel">
                    <i class="bi bi-person-plus me-2"></i>Add New Customer
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addCustomerForm">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>Customer will be added and automatically selected for this order.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="new_customer_name" class="form-label">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="new_customer_name" name="name" required>
                            <div class="invalid-feedback" id="name_error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="new_customer_phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="new_customer_phone" name="phone" required>
                            <div class="invalid-feedback" id="phone_error"></div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-primary">Address Information</h6>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label for="new_customer_block" class="form-label">Block/Lot/Unit</label>
                                <input type="text" class="form-control" id="new_customer_block" name="block">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="new_customer_street" class="form-label">Street</label>
                                <input type="text" class="form-control" id="new_customer_street" name="street">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="new_customer_barangay" class="form-label">Barangay</label>
                                <input type="text" class="form-control" id="new_customer_barangay" name="barangay">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="new_customer_city" class="form-label">City/Municipality</label>
                                <input type="text" class="form-control" id="new_customer_city" name="city">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="new_customer_province" class="form-label">Province</label>
                                <input type="text" class="form-control" id="new_customer_province" name="province">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="new_customer_zip_code" class="form-label">Zip Code</label>
                                <input type="text" class="form-control" id="new_customer_zip_code" name="zip_code">
                            </div>
                        </div>
                        
                        <div class="mb-2">
                            <label for="new_customer_address" class="form-label">Additional Address Details</label>
                            <textarea class="form-control" id="new_customer_address" name="address" rows="2" placeholder="Landmarks, building name, or additional directions"></textarea>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="new_customer_is_regular" name="is_regular" value="1">
                            <label class="form-check-label" for="new_customer_is_regular">
                                Regular Customer
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveCustomerBtn">
                        <span id="saveCustomerText">Save Customer</span>
                        <span id="saveCustomerSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
.list-group-item.list-group-item-primary:hover {
    background-color: #cfe2ff;
    border-color: #b6d4fe;
}

#customerSuggestions {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    border-radius: 0.375rem;
    border: 1px solid #dee2e6;
}

#customerSuggestions .list-group-item {
    border-left: none;
    border-right: none;
    border-radius: 0;
    cursor: pointer;
}

#customerSuggestions .list-group-item:first-child {
    border-top: none;
}

#customerSuggestions .list-group-item:last-child {
    border-bottom: none;
}

#customerSuggestions .list-group-item:hover {
    background-color: #f8f9fa;
}

.invalid-feedback {
    display: none;
}

.modal-backdrop {
    z-index: 1040 !important;
}

.modal {
    z-index: 1050 !important;
}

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

.text-success {
    color: #198754 !important;
}

.text-info {
    color: #0dcaf0 !important;
}

.badge-senior {
    background-color: #ff6b6b;
    color: white;
}

.badge-pwd {
    background-color: #4ecdc4;
    color: white;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Constants
    const VAT_PERCENTAGE = 12;
    const DISCOUNT_PERCENTAGE = 20;
    const FREE_DELIVERY_THRESHOLD = 3;
    
    // Customer search and selection handling
    const customerSearch = document.getElementById('customer_search');
    const customerIdInput = document.getElementById('customer_id');
    const customerSuggestions = document.getElementById('customerSuggestions');
    const customerDetails = document.getElementById('customerDetails');
    const customerPhone = document.getElementById('customerPhone');
    const customerAddress = document.getElementById('customerAddress');
    const addNewCustomerBtn = document.getElementById('addNewCustomerBtn');
    const addCustomerForm = document.getElementById('addCustomerForm');
    const addCustomerModal = document.getElementById('addCustomerModal');
    const saveCustomerBtn = document.getElementById('saveCustomerBtn');
    const saveCustomerText = document.getElementById('saveCustomerText');
    const saveCustomerSpinner = document.getElementById('saveCustomerSpinner');
    
    // Order calculation elements
    const quantityInput = document.getElementById('quantity');
    const waterTypeSelect = document.getElementById('water_type');
    const waterPriceInput = document.getElementById('water_price');
    const isDeliveryCheckbox = document.getElementById('is_delivery');
    const deliveryFields = document.getElementById('deliveryFields');
    const deliveryPersonnel = document.getElementById('delivery_user_id');
    
    // VAT & Discount elements
    const isSeniorPwdCheckbox = document.getElementById('is_senior_pwd');
    const applyVatCheckbox = document.getElementById('apply_vat');
    const seniorPwdFields = document.getElementById('seniorPwdFields');
    const seniorPwdIdInput = document.getElementById('senior_pwd_id');
    const discountTypeSelect = document.getElementById('discount_type');
    const discountRow = document.getElementById('discountRow');
    const vatRow = document.getElementById('vatRow');
    
    // Payment fields
    const paymentStatus = document.getElementById('payment_status');
    const paymentFields = document.getElementById('paymentFields');
    const paymentMethod = document.getElementById('payment_method');
    const gcashFields = document.getElementById('gcashFields');
    
    // Summary elements
    const summaryQuantity = document.getElementById('summaryQuantity');
    const summaryWaterPrice = document.getElementById('summaryWaterPrice');
    const deliveryFeeRow = document.getElementById('deliveryFeeRow');
    const deliveryQuantity = document.getElementById('deliveryQuantity');
    const deliveryFeePerUnit = document.getElementById('deliveryFeePerUnit');
    const waterTotal = document.getElementById('waterTotal');
    const deliveryTotal = document.getElementById('deliveryTotal');
    const subtotalAmount = document.getElementById('subtotalAmount');
    const discountAmount = document.getElementById('discountAmount');
    const discountPercentage = document.getElementById('discountPercentage');
    const vatAmount = document.getElementById('vatAmount');
    const vatPercentage = document.getElementById('vatPercentage');
    const orderTotal = document.getElementById('orderTotal');
    
    // Information notes
    const vatNote = document.getElementById('vatNote');
    const discountNote = document.getElementById('discountNote');
    const freeDeliveryNote = document.getElementById('freeDeliveryNote');
    
    // Water type prices
    const waterPrices = {
        'distilled': 25.00,
        'alkaline': 35.00
    };
    
    // Store all customers data
    const customers = @json($customers);
    
    let customerSearchTimeout;
    
    // ========== CUSTOMER SEARCH FUNCTIONS ==========
    // Show "Add New Customer" button only when searching
    customerSearch.addEventListener('input', function() {
        const searchTerm = this.value.trim();
        addNewCustomerBtn.style.display = searchTerm.length > 0 ? 'inline-block' : 'none';
    });
    
    // Customer search input handler
    customerSearch.addEventListener('input', function() {
        const searchTerm = this.value.trim();
        
        if (searchTerm.length < 2) {
            customerSuggestions.style.display = 'none';
            customerIdInput.value = '';
            customerDetails.style.display = 'none';
            return;
        }
        
        clearTimeout(customerSearchTimeout);
        
        customerSearchTimeout = setTimeout(function() {
            const filtered = customers.filter(customer => 
                customer.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
                (customer.phone && customer.phone.includes(searchTerm))
            );
            
            customerSuggestions.innerHTML = '';
            
            // Add "Add New Customer" option at the top if no exact match
            if (filtered.length === 0) {
                const addNewOption = document.createElement('a');
                addNewOption.href = '#';
                addNewOption.className = 'list-group-item list-group-item-action list-group-item-primary';
                addNewOption.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-person-plus me-2"></i>
                            <span class="fw-bold">Add New Customer: "${searchTerm}"</span>
                        </div>
                        <small class="text-muted">Click to add</small>
                    </div>
                `;
                
                addNewOption.addEventListener('click', function(e) {
                    e.preventDefault();
                    // Pre-fill the customer name in the modal
                    document.getElementById('new_customer_name').value = searchTerm;
                    // Show the modal
                    const modal = new bootstrap.Modal(document.getElementById('addCustomerModal'));
                    modal.show();
                    customerSuggestions.style.display = 'none';
                });
                
                customerSuggestions.appendChild(addNewOption);
            } else {
                // Show existing customers
                filtered.slice(0, 10).forEach(customer => {
                    const item = document.createElement('a');
                    item.href = '#';
                    item.className = 'list-group-item list-group-item-action';
                    item.innerHTML = `
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">${customer.name}</div>
                                <small class="text-muted">${customer.phone || 'No phone'}</small>
                            </div>
                            ${customer.is_regular ? '<span class="badge bg-success">Regular</span>' : ''}
                        </div>
                    `;
                    
                    item.addEventListener('click', function(e) {
                        e.preventDefault();
                        // Store the full customer object for reference
                        const selectedCustomer = customer;
                        customerSearch.value = selectedCustomer.name;
                        customerIdInput.value = selectedCustomer.id;
                        customerPhone.textContent = selectedCustomer.phone || 'Not provided';
                        customerAddress.textContent = selectedCustomer.full_address || 'Not provided';
                        customerDetails.style.display = 'block';
                        customerSuggestions.style.display = 'none';
                        addNewCustomerBtn.style.display = 'none';
                    });
                    
                    customerSuggestions.appendChild(item);
                });
            }
            
            customerSuggestions.style.display = 'block';
        }, 300);
    });
    
    // Close suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!customerSearch.contains(e.target) && !customerSuggestions.contains(e.target)) {
            customerSuggestions.style.display = 'none';
        }
    });
    
    // ========== CUSTOMER MODAL FUNCTIONS ==========
    // Handle "Add New Customer" button click
    addNewCustomerBtn.addEventListener('click', function() {
        // Pre-fill customer name if search field has value
        const searchValue = customerSearch.value.trim();
        if (searchValue) {
            document.getElementById('new_customer_name').value = searchValue;
        }
    });
    
    // Handle modal form submission
    addCustomerForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show loading state
        saveCustomerBtn.disabled = true;
        saveCustomerText.classList.add('d-none');
        saveCustomerSpinner.classList.remove('d-none');
        
        // Clear previous errors
        clearFormErrors();
        
        // Submit form via AJAX
        fetch('{{ route("orders.storeCustomerFromOrder") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                name: document.getElementById('new_customer_name').value,
                phone: document.getElementById('new_customer_phone').value,
                block: document.getElementById('new_customer_block').value,
                street: document.getElementById('new_customer_street').value,
                barangay: document.getElementById('new_customer_barangay').value,
                city: document.getElementById('new_customer_city').value,
                province: document.getElementById('new_customer_province').value,
                zip_code: document.getElementById('new_customer_zip_code').value,
                address: document.getElementById('new_customer_address').value,
                is_regular: document.getElementById('new_customer_is_regular').checked ? 1 : 0
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Add new customer to the customers array
                customers.push(data.customer);
                
                // Auto-select the new customer
                customerSearch.value = data.customer.name;
                customerIdInput.value = data.customer.id;
                customerPhone.textContent = data.customer.phone || 'Not provided';
                customerAddress.textContent = data.customer.full_address || 'Not provided';
                customerDetails.style.display = 'block';
                
                // Hide the "Add New Customer" button
                addNewCustomerBtn.style.display = 'none';
                
                // Close modal
                const modal = bootstrap.Modal.getInstance(addCustomerModal);
                modal.hide();
                
                // Reset form
                addCustomerForm.reset();
                
                // Show success message
                showToast('Customer added successfully!', 'success');
            } else {
                // Handle validation errors
                if (data.errors) {
                    Object.keys(data.errors).forEach(field => {
                        const errorElement = document.getElementById(field + '_error');
                        if (errorElement) {
                            errorElement.textContent = data.errors[field][0];
                            errorElement.style.display = 'block';
                            const inputField = document.getElementById('new_customer_' + field);
                            if (inputField) {
                                inputField.classList.add('is-invalid');
                            }
                        }
                    });
                } else {
                    showToast(data.message || 'An error occurred', 'error');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred while saving the customer', 'error');
        })
        .finally(() => {
            // Reset button state
            saveCustomerBtn.disabled = false;
            saveCustomerText.classList.remove('d-none');
            saveCustomerSpinner.classList.add('d-none');
        });
    });
    
    // Clear customer search when modal is opened
    addCustomerModal.addEventListener('show.bs.modal', function() {
        // Pre-fill with current search value if any
        const searchValue = customerSearch.value.trim();
        if (searchValue && !document.getElementById('new_customer_name').value) {
            document.getElementById('new_customer_name').value = searchValue;
        }
    });
    
    // Reset form when modal is hidden
    addCustomerModal.addEventListener('hidden.bs.modal', function() {
        addCustomerForm.reset();
        clearFormErrors();
    });
    
    // ========== ORDER CALCULATION FUNCTIONS ==========
    // Event listeners for order calculation
    isDeliveryCheckbox.addEventListener('change', function() {
        deliveryFields.style.display = this.checked ? 'block' : 'none';
        deliveryPersonnel.required = this.checked;
        updateOrderSummary();
    });
    
    isSeniorPwdCheckbox.addEventListener('change', function() {
        seniorPwdFields.style.display = this.checked ? 'block' : 'none';
        discountNote.style.display = this.checked ? 'block' : 'none';
        
        if (this.checked) {
            seniorPwdIdInput.focus();
            discountTypeSelect.required = true;
        } else {
            discountTypeSelect.required = false;
            seniorPwdIdInput.value = '';
            discountTypeSelect.value = '';
        }
        
        updateOrderSummary();
    });
    
    applyVatCheckbox.addEventListener('change', function() {
        vatNote.style.display = this.checked ? 'block' : 'none';
        updateOrderSummary();
    });
    
    // Payment status change
    paymentStatus.addEventListener('change', function() {
        paymentFields.classList.toggle('d-none', this.value === 'unpaid');
        paymentMethod.required = this.value === 'paid';
        
        if (this.value === 'unpaid') {
            // Set a hidden default value for payment_method when unpaid
            if (!document.getElementById('payment_method_hidden')) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.id = 'payment_method_hidden';
                hiddenInput.name = 'payment_method';
                hiddenInput.value = 'none';
                document.getElementById('orderForm').appendChild(hiddenInput);
            }
        } else {
            // Remove hidden input if it exists
            const hiddenInput = document.getElementById('payment_method_hidden');
            if (hiddenInput) hiddenInput.remove();
        }
    });
    
    // Payment method change
    paymentMethod.addEventListener('change', function() {
        gcashFields.classList.toggle('d-none', this.value !== 'gcash');
        document.getElementById('payment_reference').required = this.value === 'gcash';
    });
    
    // Water type change handler
    waterTypeSelect.addEventListener('change', function() {
        const selectedType = this.value;
        const price = waterPrices[selectedType];
        waterPriceInput.value = price.toFixed(2);
        summaryWaterPrice.textContent = price.toFixed(2);
        updateOrderSummary();
    });
    
    // Quantity change
    quantityInput.addEventListener('input', updateOrderSummary);
    
    // Update order summary calculation
    function updateOrderSummary() {
        const quantity = parseInt(quantityInput.value) || 1;
        const isDelivery = isDeliveryCheckbox.checked;
        const isSeniorPwd = isSeniorPwdCheckbox.checked;
        const applyVat = applyVatCheckbox.checked;
        const waterPrice = parseFloat(waterPriceInput.value) || waterPrices[waterTypeSelect.value] || 25.00;
        const defaultDeliveryFee = 5.00;
        
        // Calculate delivery fee: Free if quantity is 3 or more
        let deliveryFee = 0;
        let isFreeDelivery = false;
        if (isDelivery) {
            if (quantity >= FREE_DELIVERY_THRESHOLD) {
                deliveryFee = 0; // Free delivery for 3 or more containers
                isFreeDelivery = true;
            } else {
                deliveryFee = defaultDeliveryFee; // Charge delivery fee for less than 3 containers
                isFreeDelivery = false;
            }
        }
        
        // Calculate subtotal
        const waterTotalAmount = quantity * waterPrice;
        const deliveryTotalAmount = isDelivery ? (quantity * deliveryFee) : 0;
        const subtotal = waterTotalAmount + deliveryTotalAmount;
        
        // Calculate discount
        let discount = 0;
        if (isSeniorPwd) {
            discount = subtotal * (DISCOUNT_PERCENTAGE / 100);
        }
        
        // Calculate amount after discount
        const amountAfterDiscount = subtotal - discount;
        
        // Calculate VAT
        let vat = 0;
        if (applyVat) {
            vat = amountAfterDiscount * (VAT_PERCENTAGE / 100);
        }
        
        // Calculate final total
        const total = amountAfterDiscount + vat;
        
        // Update summary display
        summaryQuantity.textContent = quantity;
        waterTotal.textContent = `₱${waterTotalAmount.toFixed(2)}`;
        subtotalAmount.textContent = `₱${subtotal.toFixed(2)}`;
        
        // Update discount display
        if (isSeniorPwd) {
            discountPercentage.textContent = DISCOUNT_PERCENTAGE;
            discountAmount.textContent = `-₱${discount.toFixed(2)}`;
            discountRow.style.display = 'flex';
        } else {
            discountRow.style.display = 'none';
        }
        
        // Update VAT display
        if (applyVat) {
            vatPercentage.textContent = VAT_PERCENTAGE;
            vatAmount.textContent = `₱${vat.toFixed(2)}`;
            vatRow.style.display = 'flex';
        } else {
            vatRow.style.display = 'none';
        }
        
        // Update delivery display
        if (isDelivery) {
            deliveryQuantity.textContent = quantity;
            if (isFreeDelivery) {
                deliveryFeePerUnit.textContent = 'FREE';
                deliveryTotal.textContent = 'FREE';
                freeDeliveryNote.style.display = 'block';
            } else {
                deliveryFeePerUnit.textContent = `₱${defaultDeliveryFee.toFixed(2)}`;
                deliveryTotal.textContent = `₱${deliveryTotalAmount.toFixed(2)}`;
                freeDeliveryNote.style.display = 'none';
            }
            deliveryFeeRow.style.display = 'flex';
        } else {
            deliveryFeeRow.style.display = 'none';
            freeDeliveryNote.style.display = 'none';
        }
        
        orderTotal.textContent = `₱${total.toFixed(2)}`;
    }
    
    // ========== HELPER FUNCTIONS ==========
    // Clear form errors function
    function clearFormErrors() {
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        document.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = '';
            el.style.display = 'none';
        });
    }
    
    // Show toast notification function
    function showToast(message, type = 'success') {
        const toastContainer = document.getElementById('toastContainer');
        if (!toastContainer) {
            // Create toast container if it doesn't exist
            const container = document.createElement('div');
            container.id = 'toastContainer';
            container.className = 'position-fixed bottom-0 end-0 p-3';
            container.style.zIndex = '1050';
            document.body.appendChild(container);
        }
        
        const toastId = 'toast-' + Date.now();
        const toast = document.createElement('div');
        toast.id = toastId;
        toast.className = `toast align-items-center text-bg-${type === 'success' ? 'success' : 'danger'} border-0`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi ${type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        `;
        
        document.getElementById('toastContainer').appendChild(toast);
        
        const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
        bsToast.show();
        
        // Remove toast after it's hidden
        toast.addEventListener('hidden.bs.toast', function() {
            toast.remove();
        });
    }
    
    // ========== FORM VALIDATION & SUBMISSION ==========
    // Form validation before submit
    document.getElementById('orderForm').addEventListener('submit', function(e) {
        // Validate customer selection
        if (!customerIdInput.value) {
            e.preventDefault();
            alert('Please select or add a customer');
            customerSearch.focus();
            return;
        }
        
        // Validate delivery personnel if delivery is selected
        if (isDeliveryCheckbox.checked && !deliveryPersonnel.value) {
            e.preventDefault();
            alert('Please select delivery personnel');
            deliveryPersonnel.focus();
            return;
        }
        
        // Validate payment method if paid
        if (paymentStatus.value === 'paid' && !paymentMethod.value) {
            e.preventDefault();
            alert('Please select a payment method');
            paymentMethod.focus();
            return;
        }
        
        // Validate GCash reference if GCash is selected
        if (paymentMethod.value === 'gcash' && !document.getElementById('payment_reference').value) {
            e.preventDefault();
            alert('Please enter GCash reference number');
            document.getElementById('payment_reference').focus();
            return;
        }
        
        // Validate discount type if senior/PWD is selected
        if (isSeniorPwdCheckbox.checked && !discountTypeSelect.value) {
            e.preventDefault();
            alert('Please select discount type (Senior Citizen or PWD)');
            discountTypeSelect.focus();
            return;
        }
        
        // Add hidden fields for calculated values
        const subtotal = parseFloat(subtotalAmount.textContent.replace('₱', ''));
        const discount = isSeniorPwdCheckbox.checked ? parseFloat(discountAmount.textContent.replace('-₱', '') || 0) : 0;
        const vat = applyVatCheckbox.checked ? parseFloat(vatAmount.textContent.replace('₱', '') || 0) : 0;
        const total = parseFloat(orderTotal.textContent.replace('₱', ''));
        
        // Remove existing hidden inputs if any
        ['subtotal_amount', 'discount_amount', 'vat_amount', 'total_amount'].forEach(key => {
            const existingInput = document.querySelector(`input[name="${key}"]`);
            if (existingInput) existingInput.remove();
        });
        
        // Add new hidden inputs for calculated values
        const hiddenInputs = {
            'subtotal_amount': subtotal,
            'discount_amount': discount,
            'vat_amount': vat,
            'total_amount': total
        };
        
        Object.entries(hiddenInputs).forEach(([key, value]) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value.toFixed(2);
            this.appendChild(input);
        });
    });
    
    // ========== INITIALIZATION ==========
    // Initialize customer details if already selected
    @if(old('customer_id'))
        const selectedCustomer = customers.find(c => c.id == {{ old('customer_id') }});
        if (selectedCustomer) {
            customerSearch.value = selectedCustomer.name;
            customerIdInput.value = selectedCustomer.id;
            customerPhone.textContent = selectedCustomer.phone || 'Not provided';
            customerAddress.textContent = selectedCustomer.full_address || 'Not provided';
            customerDetails.style.display = 'block';
        }
    @endif
    
    // Initialize form state
    const initialWaterType = waterTypeSelect.value;
    waterPriceInput.value = waterPrices[initialWaterType].toFixed(2);
    summaryWaterPrice.textContent = waterPrices[initialWaterType].toFixed(2);
    
    // Set initial display states
    deliveryFields.style.display = isDeliveryCheckbox.checked ? 'block' : 'none';
    deliveryPersonnel.required = isDeliveryCheckbox.checked;
    
    seniorPwdFields.style.display = isSeniorPwdCheckbox.checked ? 'block' : 'none';
    discountRow.style.display = isSeniorPwdCheckbox.checked ? 'flex' : 'none';
    discountNote.style.display = isSeniorPwdCheckbox.checked ? 'block' : 'none';
    
    vatRow.style.display = applyVatCheckbox.checked ? 'flex' : 'none';
    vatNote.style.display = applyVatCheckbox.checked ? 'block' : 'none';
    
    gcashFields.classList.toggle('d-none', paymentMethod.value !== 'gcash');
    document.getElementById('payment_reference').required = paymentMethod.value === 'gcash';
    
    // Initialize order summary
    updateOrderSummary();
});
</script>
@endsection