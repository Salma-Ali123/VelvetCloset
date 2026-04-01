@extends('layouts.app')

@section('headTitle', $product->name)
@section('title', $product->name)

@section('content')
<div class="product-detail-section py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Product Image Column -->
            <div class="col-lg-6">
                <div class="product-image-wrapper">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-main-image">
                    @if($product->is_featured)
                        <span class="featured-badge">Featured</span>
                    @endif
                </div>
            </div>

            <!-- Product Info Column -->
            <div class="col-lg-6">
                <div class="product-info-card">
                    @if($product->category)
                        <span class="product-category">{{ $product->category->name }}</span>
                    @endif
                    
                    <h1 class="product-title">{{ $product->name }}</h1>
                    
                    <div class="product-price-section">
                        <span class="product-price">${{ number_format($product->price, 2) }}</span>
                        @if($product->stock > 0)
                            <span class="stock-badge in-stock">In Stock</span>
                        @else
                            <span class="stock-badge out-of-stock">Out of Stock</span>
                        @endif
                    </div>
                    
                    <div class="product-description">
                        <h4>Description</h4>
                        <p>{{ $product->description }}</p>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="product-actions">
                        <!-- Add to Cart Form -->
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="cart-form">
                            @csrf
                            <div class="quantity-group">
                                <label for="quantity" class="quantity-label">Quantity:</label>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" 
                                       max="{{ $product->stock }}" class="quantity-input">
                            </div>
                            <button type="submit" class="btn-cart">
                                <i class="fas fa-shopping-bag me-2"></i> Add to Cart
                            </button>
                        </form>
                        
                        <!-- Wishlist Button -->
                        @auth
                            @if($inWishlist)
                                <form action="{{ route('wishlist.remove', $product) }}" method="POST" class="wishlist-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-wishlist active">
                                        <i class="fas fa-heart me-2"></i> Remove from Wishlist
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('wishlist.add', $product) }}" method="POST" class="wishlist-form">
                                    @csrf
                                    <button type="submit" class="btn-wishlist">
                                        <i class="far fa-heart me-2"></i> Add to Wishlist
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-wishlist login-link">
                                <i class="far fa-heart me-2"></i> Login to Wishlist
                            </a>
                        @endauth
                    </div>
                    
                    <!-- Additional Info -->
                    <div class="product-extras">
                        <div class="extra-item">
                            <i class="fas fa-truck"></i>
                            <span>Free shipping on orders over E.G 2000</span>
                        </div>
                        <div class="extra-item">
                            <i class="fas fa-undo-alt"></i>
                            <span>30-day easy returns</span>
                        </div>
                        <div class="extra-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>Secure checkout</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
            <div class="related-products mt-5 pt-4">
                <div class="section-header">
                    <h3 class="related-title">You May Also Like</h3>
                    <div class="divider"></div>
                </div>
                <div class="row g-4 mt-2">
                    @foreach($relatedProducts as $related)
                        <div class="col-md-3 col-6">
                            <div class="related-card">
                                <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="related-image">
                                <div class="related-info">
                                    <h5 class="related-name">{{ $related->name }}</h5>
                                    <p class="related-price">${{ number_format($related->price, 2) }}</p>
                                    <a href="{{ route('products.show', $related) }}" class="related-link">View Details →</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    .product-detail-section {
        background-color: #fdfaf0;
        padding: 80px 0;
        min-height: 100vh;
    }

    /* Product Image */
    .product-image-wrapper {
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        background: #f5efe5;
        box-shadow: 0 20px 35px rgba(0,0,0,0.1);
    }

    .product-main-image {
        width: 100%;
        height: auto;
        display: block;
        transition: transform 0.5s ease;
    }

    .product-image-wrapper:hover .product-main-image {
        transform: scale(1.03);
    }

    .featured-badge {
        position: absolute;
        top: 20px;
        left: 20px;
        background: #6B241E;
        color: #FBFCEE;
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        z-index: 5;
    }

    /* Product Info Card */
    .product-info-card {
        background: white;
        border-radius: 24px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .product-category {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #6B241E;
        display: inline-block;
        margin-bottom: 12px;
        font-weight: 500;
    }

    .product-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        font-weight: 700;
        color: #2c2c2c;
        margin-bottom: 15px;
        line-height: 1.3;
    }

    .product-price-section {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .product-price {
        font-size: 1.8rem;
        font-weight: 700;
        color: #6B241E;
    }

    .stock-badge {
        font-size: 0.8rem;
        padding: 5px 12px;
        border-radius: 30px;
        font-weight: 500;
    }

    .stock-badge.in-stock {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .stock-badge.out-of-stock {
        background: #ffebee;
        color: #c62828;
    }

    /* Description */
    .product-description {
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee5d8;
    }

    .product-description h4 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #6B241E;
        margin-bottom: 12px;
    }

    .product-description p {
        color: #5a5a5a;
        line-height: 1.7;
        font-size: 0.95rem;
    }

    /* Action Buttons */
    .product-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 30px;
    }

    .cart-form {
        flex: 1;
        min-width: 200px;
    }

    .quantity-group {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .quantity-label {
        font-weight: 500;
        color: #2c2c2c;
    }

    .quantity-input {
        width: 70px;
        padding: 8px 10px;
        border: 1px solid #e0d5c0;
        border-radius: 12px;
        text-align: center;
        font-size: 0.9rem;
    }

    .quantity-input:focus {
        outline: none;
        border-color: #6B241E;
        box-shadow: 0 0 0 2px rgba(107, 36, 30, 0.1);
    }

    .btn-cart {
        width: 100%;
        background: #6B241E;
        color: #FBFCEE;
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
    }

    .btn-cart:hover {
        background: #8b3a32;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(107, 36, 30, 0.3);
    }

    .wishlist-form {
        flex: 1;
        min-width: 200px;
    }

    .btn-wishlist {
        width: 100%;
        background: transparent;
        border: 2px solid #6B241E;
        color: #6B241E;
        padding: 12px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }

    .btn-wishlist:hover {
        background: #6B241E;
        color: #FBFCEE;
    }

    .btn-wishlist.active {
        background: #6B241E;
        color: #FBFCEE;
    }

    .btn-wishlist.active:hover {
        background: #8b3a32;
    }

    .login-link {
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Product Extras */
    .product-extras {
        background: #fef8f0;
        border-radius: 16px;
        padding: 1rem;
        margin-top: 20px;
    }

    .extra-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        color: #4a4a4a;
        font-size: 0.85rem;
    }

    .extra-item:not(:last-child) {
        border-bottom: 1px solid #eee5d8;
    }

    .extra-item i {
        width: 28px;
        color: #6B241E;
        font-size: 1rem;
    }

    /* Related Products */
    .related-products {
        margin-top: 60px;
        padding-top: 40px;
        border-top: 1px solid #eee5d8;
    }

    .section-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .related-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        color: #2c2c2c;
        margin-bottom: 10px;
    }

    .divider {
        width: 60px;
        height: 2px;
        background: #6B241E;
        margin: 0 auto;
    }

    .related-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        text-align: center;
    }

    .related-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .related-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s;
    }

    .related-card:hover .related-image {
        transform: scale(1.02);
    }

    .related-info {
        padding: 1rem;
    }

    .related-name {
        font-family: 'Playfair Display', serif;
        font-size: 0.9rem;
        font-weight: 600;
        color: #2c2c2c;
        margin-bottom: 5px;
    }

    .related-price {
        color: #6B241E;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 10px;
    }

    .related-link {
        font-size: 0.75rem;
        color: #6B241E;
        text-decoration: none;
        border-bottom: 1px solid transparent;
        transition: all 0.3s;
    }

    .related-link:hover {
        border-bottom-color: #6B241E;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .product-detail-section {
            padding: 50px 0;
        }

        .product-title {
            font-size: 1.8rem;
        }

        .product-price {
            font-size: 1.5rem;
        }

        .product-info-card {
            padding: 1.5rem;
        }

        .product-actions {
            flex-direction: column;
        }

        .cart-form, .wishlist-form {
            min-width: 100%;
        }
    }

    @media (max-width: 768px) {
        .related-image {
            height: 150px;
        }

        .product-extras {
            padding: 0.8rem;
        }

        .extra-item {
            font-size: 0.75rem;
        }
    }
</style>
@endsection