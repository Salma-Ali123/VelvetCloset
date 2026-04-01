@extends('layouts.app')

@section('headTitle', 'Checkout')
@section('title', 'Secure Checkout')

@section('content')
<div class="checkout-section py-5">
    <div class="container">
        <!-- Page Header -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h1 class="checkout-title">Secure Checkout</h1>
                <div class="checkout-divider"></div>
                <p class="checkout-subtitle">Complete your purchase with confidence</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Order Summary Column -->
            <div class="col-lg-5 order-lg-2">
                <div class="order-summary-card">
                    <h4 class="summary-title">Order Summary</h4>
                    
                    <div class="order-items">
                        @foreach($cart as $id => $item)
                            <div class="order-item">
                                <div class="item-info">
                                    <span class="item-name">{{ $item['name'] }}</span>
                                    <span class="item-quantity">x {{ $item['quantity'] }}</span>
                                </div>
                                <span class="item-price">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="order-total">
                        <div class="total-row">
                            <span>Subtotal</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="total-row">
                            <span>Shipping</span>
                            <span class="free-text">Free</span>
                        </div>
                        <div class="total-row">
                            <span>Tax</span>
                            <span>Calculated at checkout</span>
                        </div>
                        <div class="total-divider"></div>
                        <div class="total-row grand-total">
                            <span>Total</span>
                            <span class="grand-total-amount">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                    
                    <div class="secure-badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure transaction</span>
                    </div>
                </div>
            </div>

            <!-- Checkout Form Column -->
            <div class="col-lg-7 order-lg-1">
                <div class="checkout-form-card">
                    <h4 class="form-title">Your Details</h4>
                    
                    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name *</label>
                                <div class="input-group">
                                    <span class="input-group-icon"><i class="fas fa-user"></i></span>
                                    <input type="text" name="name" id="name" class="form-control" 
                                           placeholder="John Doe" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <div class="input-group">
                                    <span class="input-group-icon"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" id="email" class="form-control" 
                                           placeholder="hello@example.com" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-icon"><i class="fas fa-phone"></i></span>
                                    <input type="tel" name="phone" id="phone" class="form-control" 
                                           placeholder="+1 234 567 890">
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="address" class="form-label">Shipping Address *</label>
                                <div class="input-group">
                                    <span class="input-group-icon"><i class="fas fa-map-marker-alt"></i></span>
                                    <textarea name="address" id="address" rows="1" class="form-control" 
                                              placeholder="123 Main St, City, Country" required></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Optional: Additional fields for better UX -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">City</label>
                                <input type="text" name="city" id="city" class="form-control" placeholder="Cairo">
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="state" class="form-label">State</label>
                                <input type="text" name="state" id="state" class="form-control" placeholder="NY">
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="zip" class="form-label">Zip Code</label>
                                <input type="text" name="zip" id="zip" class="form-control" placeholder="10001">
                            </div>
                        </div>
                        
                        <!-- Order Notes -->
                        <div class="mb-4">
                            <label for="notes" class="form-label">Order Notes (Optional)</label>
                            <textarea name="notes" id="notes" rows="2" class="form-control" 
                                      placeholder="Special instructions or delivery notes..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn-place-order">
                            <i class="fas fa-check-circle me-2"></i> Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Trust Badges -->
        <div class="trust-badges mt-5 pt-4">
            <div class="row text-center">
                <div class="col-md-4 mb-3">
                    <div class="trust-item">
                        <i class="fas fa-lock"></i>
                        <span>Secure Payment</span>
                        <small>256-bit SSL encryption</small>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="trust-item">
                        <i class="fas fa-undo-alt"></i>
                        <span>Easy Returns</span>
                        <small>30-day money-back guarantee</small>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="trust-item">
                        <i class="fas fa-headset"></i>
                        <span>24/7 Support</span>
                        <small>We're here to help</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .checkout-section {
        background: linear-gradient(135deg, #fdfaf0 0%, #fef8f0 100%);
        min-height: calc(100vh - 200px);
        padding: 60px 0;
    }

    /* Header Styles */
    .checkout-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        color: #7a281e;
        margin-bottom: 0.5rem;
    }

    .checkout-divider {
        width: 60px;
        height: 2px;
        background: #7a281e;
        margin: 1rem auto;
    }

    .checkout-subtitle {
        color: #8d6e63;
        font-size: 0.9rem;
    }

    /* Order Summary Card */
    .order-summary-card {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        position: sticky;
        top: 100px;
    }

    .summary-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.3rem;
        color: #7a281e;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #eee5d8;
    }

    .order-items {
        margin-bottom: 1.5rem;
        max-height: 300px;
        overflow-y: auto;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0ebe2;
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .item-info {
        display: flex;
        gap: 0.5rem;
        align-items: baseline;
    }

    .item-name {
        font-weight: 500;
        color: #2c2c2c;
    }

    .item-quantity {
        font-size: 0.8rem;
        color: #b5a48b;
    }

    .item-price {
        font-weight: 600;
        color: #7a281e;
    }

    .order-total {
        background: #fef8f0;
        border-radius: 12px;
        padding: 1rem;
        margin: 1rem 0;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.75rem;
        font-size: 0.9rem;
        color: #5d4037;
    }

    .free-text {
        color: #28a745;
    }

    .total-divider {
        height: 1px;
        background: #e0d5c0;
        margin: 0.75rem 0;
    }

    .grand-total {
        font-weight: 700;
        font-size: 1.1rem;
        color: #2c2c2c;
        margin-bottom: 0;
    }

    .grand-total-amount {
        color: #7a281e;
        font-size: 1.2rem;
        font-weight: 800;
    }

    .secure-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem;
        background: #fef8f0;
        border-radius: 40px;
        margin-top: 1rem;
        font-size: 0.8rem;
        color: #28a745;
    }

    .secure-badge i {
        font-size: 1rem;
    }

    /* Checkout Form Card */
    .checkout-form-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .form-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.3rem;
        color: #7a281e;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #eee5d8;
    }

    .form-label {
        font-weight: 500;
        font-size: 0.85rem;
        color: #5d4037;
        margin-bottom: 0.5rem;
    }

    .input-group {
        display: flex;
        align-items: stretch;
    }

    .input-group-icon {
        background: #fef8f0;
        border: 1px solid #e0d5c0;
        border-right: none;
        padding: 0 1rem;
        display: flex;
        align-items: center;
        border-radius: 12px 0 0 12px;
        color: #7a281e;
    }

    .form-control {
        border: 1px solid #e0d5c0;
        border-left: none;
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
        border-radius: 0 12px 12px 0;
        background: white;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: #7a281e;
        box-shadow: none;
        outline: none;
    }

    textarea.form-control {
        border-left: 1px solid #e0d5c0;
        border-radius: 12px;
    }

    textarea.form-control + .input-group-icon {
        display: none;
    }

    /* Button */
    .btn-place-order {
        width: 100%;
        background: #7a281e;
        color: white;
        border: none;
        padding: 14px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 1rem;
    }

    .btn-place-order:hover {
        background: #5d1c14;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(122, 40, 30, 0.3);
    }

    /* Trust Badges */
    .trust-badges {
        border-top: 1px solid #eee5d8;
    }

    .trust-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        padding: 1rem;
    }

    .trust-item i {
        font-size: 1.5rem;
        color: #7a281e;
    }

    .trust-item span {
        font-weight: 600;
        color: #2c2c2c;
        font-size: 0.9rem;
    }

    .trust-item small {
        font-size: 0.7rem;
        color: #b5a48b;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .checkout-section {
            padding: 40px 0;
        }

        .checkout-title {
            font-size: 2rem;
        }

        .order-summary-card {
            position: static;
            margin-bottom: 1.5rem;
        }

        .checkout-form-card {
            padding: 1.5rem;
        }
    }

    @media (max-width: 768px) {
        .checkout-title {
            font-size: 1.8rem;
        }

        .form-title, .summary-title {
            font-size: 1.2rem;
        }

        .btn-place-order {
            padding: 12px;
            font-size: 0.9rem;
        }

        .trust-item i {
            font-size: 1.2rem;
        }
    }
</style>

@push('scripts')
<script>
    // Form validation before submit
    document.getElementById('checkoutForm')?.addEventListener('submit', function(e) {
        let name = document.getElementById('name');
        let email = document.getElementById('email');
        let address = document.getElementById('address');
        let isValid = true;
        
        if (!name.value.trim()) {
            name.classList.add('is-invalid');
            isValid = false;
        } else {
            name.classList.remove('is-invalid');
        }
        
        if (!email.value.trim() || !email.value.includes('@')) {
            email.classList.add('is-invalid');
            isValid = false;
        } else {
            email.classList.remove('is-invalid');
        }
        
        if (!address.value.trim()) {
            address.classList.add('is-invalid');
            isValid = false;
        } else {
            address.classList.remove('is-invalid');
        }
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });
</script>
@endpush
@endsection