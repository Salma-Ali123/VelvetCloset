@extends('layouts.app')

@section('headTitle', 'My Cart')
@section('title', 'Shopping Cart')

@section('content')
<div class="cart-section py-5">
    <div class="container">
        <!-- Page Header -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h1 class="cart-title">Shopping Cart</h1>
                <div class="cart-divider"></div>
                <p class="cart-subtitle">Review and manage your selected items</p>
            </div>
        </div>

        @if(empty($cart))
            <!-- Empty Cart State -->
            <div class="empty-cart text-center py-5">
                <div class="empty-cart-icon mb-4">
                    <i class="fas fa-shopping-bag fa-4x"></i>
                </div>
                <h3 class="mb-3">Your cart is empty</h3>
                <p class="text-muted mb-4">Looks like you haven't added any items to your cart yet.</p>
                <a href="{{ route('products.index') }}" class="btn-continue-shopping">
                    <i class="fas fa-arrow-left me-2"></i> Start Shopping
                </a>
            </div>
        @else
            <div class="row g-4">
                <!-- Cart Items Table -->
                <div class="col-lg-8">
                    <div class="cart-items-card">
                        <div class="cart-items-header">
                            <div class="row">
                                <div class="col-5">Product</div>
                                <div class="col-2 text-center">Price</div>
                                <div class="col-3 text-center">Quantity</div>
                                <div class="col-2 text-end">Subtotal</div>
                            </div>
                        </div>
                        
                        <div class="cart-items-body">
                            @foreach($cart as $id => $item)
                                <div class="cart-item">
                                    <div class="row align-items-center">
                                        <!-- Product Info -->
                                        <div class="col-5">
                                            <div class="product-info">
                                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="product-image">
                                                <div class="product-details">
                                                    <h6 class="product-name">{{ $item['name'] }}</h6>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Price -->
                                        <div class="col-2 text-center">
                                            <span class="product-price">${{ number_format($item['price'], 2) }}</span>
                                        </div>
                                        
                                        <!-- Quantity Form -->
                                        <div class="col-3">
                                            <form action="{{ route('cart.update', $id) }}" method="POST" class="quantity-form">
                                                @csrf
                                                @method('PUT')
                                                <div class="quantity-wrapper">
                                                    <button type="button" class="quantity-btn minus" onclick="updateQuantity(this, -1)">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" 
                                                           min="1" class="quantity-input" onchange="this.form.submit()">
                                                    <button type="button" class="quantity-btn plus" onclick="updateQuantity(this, 1)">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                        
                                        <!-- Subtotal & Remove -->
                                        <div class="col-2 text-end">
                                            <div class="product-subtotal">
                                                ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                            </div>
                                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="remove-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="remove-btn" title="Remove item">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Cart Actions -->
                        <div class="cart-items-footer">
                            <a href="{{ route('products.index') }}" class="btn-continue">
                                <i class="fas fa-arrow-left me-2"></i> Continue Shopping
                            </a>
                            <button class="btn-clear-cart" onclick="clearCart()">
                                <i class="fas fa-trash-alt me-2"></i> Clear Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="order-summary-card">
                        <h4 class="summary-title">Order Summary</h4>
                        
                        <div class="summary-details">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping</span>
                                <span class="free-shipping">Free</span>
                            </div>
                            <div class="summary-row">
                                <span>Tax</span>
                                <span>Calculated at checkout</span>
                            </div>
                            <div class="summary-divider"></div>
                            <div class="summary-total">
                                <span>Total</span>
                                <span class="total-amount">${{ number_format($total, 2) }}</span>
                            </div>
                        </div>
                        
                        <div class="summary-actions">
                            <a href="{{ route('checkout.index') }}" class="btn-checkout">
                                <i class="fas fa-lock me-2"></i> Proceed to Checkout
                            </a>
                        </div>
                        
                        <div class="payment-methods">
                            <p class="mb-2">Secure payment methods</p>
                            <div class="payment-icons">
                                <i class="fab fa-cc-visa"></i>
                                <i class="fab fa-cc-mastercard"></i>
                                <i class="fab fa-cc-amex"></i>
                                <i class="fab fa-cc-paypal"></i>
                                <i class="fab fa-cc-stripe"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    .cart-section {
        background-color: #fdfaf0;
        min-height: calc(100vh - 200px);
        padding: 60px 0;
    }

    /* Header Styles */
    .cart-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        color: #7a281e;
        margin-bottom: 0.5rem;
    }

    .cart-divider {
        width: 60px;
        height: 2px;
        background: #7a281e;
        margin: 1rem auto;
    }

    .cart-subtitle {
        color: #8d6e63;
        font-size: 0.9rem;
    }

    /* Empty Cart */
    .empty-cart {
        background: white;
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .empty-cart-icon {
        color: #e0d5c0;
    }

    .btn-continue-shopping {
        display: inline-block;
        background: #7a281e;
        color: white;
        padding: 12px 30px;
        border-radius: 40px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-continue-shopping:hover {
        background: #5d1c14;
        color: white;
        transform: translateY(-2px);
    }

    /* Cart Items Card */
    .cart-items-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .cart-items-header {
        background: #fef8f0;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #eee5d8;
        font-weight: 600;
        color: #5d4037;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .cart-items-body {
        padding: 0 1.5rem;
    }

    .cart-item {
        padding: 1.5rem 0;
        border-bottom: 1px solid #eee5d8;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    /* Product Info */
    .product-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .product-image {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 12px;
        background: #f5efe5;
    }

    .product-details {
        flex: 1;
    }

    .product-name {
        font-family: 'Playfair Display', serif;
        font-size: 1rem;
        font-weight: 600;
        color: #2c2c2c;
        margin-bottom: 0.25rem;
    }

    .product-price {
        font-weight: 500;
        color: #7a281e;
    }

    /* Quantity Controls */
    .quantity-form {
        display: flex;
        justify-content: center;
    }

    .quantity-wrapper {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #fef8f0;
        border-radius: 30px;
        padding: 3px;
    }

    .quantity-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: none;
        background: white;
        color: #7a281e;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
    }

    .quantity-btn:hover {
        background: #7a281e;
        color: white;
    }

    .quantity-input {
        width: 50px;
        text-align: center;
        border: none;
        background: transparent;
        font-weight: 500;
        padding: 5px;
    }

    .quantity-input:focus {
        outline: none;
    }

    /* Subtotal & Remove */
    .product-subtotal {
        font-weight: 700;
        color: #7a281e;
        margin-bottom: 5px;
    }

    .remove-btn {
        background: transparent;
        border: none;
        color: #e0d5c0;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 0.85rem;
    }

    .remove-btn:hover {
        color: #dc3545;
    }

    /* Cart Footer */
    .cart-items-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        background: #fef8f0;
        border-top: 1px solid #eee5d8;
    }

    .btn-continue {
        background: transparent;
        border: 1px solid #7a281e;
        color: #7a281e;
        padding: 10px 20px;
        border-radius: 40px;
        text-decoration: none;
        font-size: 0.85rem;
        transition: all 0.3s;
    }

    .btn-continue:hover {
        background: #7a281e;
        color: white;
    }

    .btn-clear-cart {
        background: transparent;
        border: none;
        color: #dc3545;
        padding: 10px 20px;
        border-radius: 40px;
        font-size: 0.85rem;
        transition: all 0.3s;
        cursor: pointer;
    }

    .btn-clear-cart:hover {
        background: #dc3545;
        color: white;
    }

    /* Order Summary Card */
    .order-summary-card {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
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

    .summary-details {
        margin-bottom: 1.5rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.75rem;
        font-size: 0.9rem;
        color: #5d4037;
    }

    .free-shipping {
        color: #28a745;
    }

    .summary-divider {
        height: 1px;
        background: #eee5d8;
        margin: 1rem 0;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        font-weight: 700;
        font-size: 1.1rem;
        color: #2c2c2c;
    }

    .total-amount {
        color: #7a281e;
        font-size: 1.2rem;
    }

    .btn-checkout {
        display: block;
        width: 100%;
        background: #7a281e;
        color: white;
        text-align: center;
        padding: 14px;
        border-radius: 40px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        margin-bottom: 1rem;
    }

    .btn-checkout:hover {
        background: #5d1c14;
        transform: translateY(-2px);
    }

    .payment-methods {
        text-align: center;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #eee5d8;
    }

    .payment-methods p {
        font-size: 0.7rem;
        color: #8d6e63;
        margin-bottom: 0.5rem;
    }

    .payment-icons {
        display: flex;
        justify-content: center;
        gap: 12px;
        font-size: 1.2rem;
        color: #b5a48b;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .cart-section {
            padding: 40px 0;
        }

        .cart-title {
            font-size: 2rem;
        }

        .order-summary-card {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .cart-items-header {
            display: none;
        }

        .cart-item .row {
            flex-direction: column;
            gap: 1rem;
        }

        .product-info {
            width: 100%;
        }

        .product-info .col-5,
        .cart-item [class*="col-"] {
            width: 100%;
            text-align: left;
        }

        .quantity-form {
            justify-content: flex-start;
        }

        .cart-items-footer {
            flex-direction: column;
            gap: 1rem;
        }

        .btn-continue,
        .btn-clear-cart {
            width: 100%;
            text-align: center;
        }

        .cart-title {
            font-size: 1.8rem;
        }
    }
</style>

@push('scripts')
<script>
    function updateQuantity(button, change) {
        const wrapper = button.closest('.quantity-wrapper');
        const input = wrapper.querySelector('.quantity-input');
        let newValue = parseInt(input.value) + change;
        
        if (newValue >= 1) {
            input.value = newValue;
            input.form.submit();
        }
    }
    
    function clearCart() {
        if (confirm('Are you sure you want to clear your entire cart?')) {
            const forms = document.querySelectorAll('.remove-form');
            forms.forEach(form => {
                form.submit();
            });
        }
    }
</script>
@endpush
@endsection