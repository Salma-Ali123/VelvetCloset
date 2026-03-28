@extends('layouts.app')

@section('title', 'Our Collection')

@section('content')
<div class="products-section py-5">
    <div class="container">
        <!-- Header -->
        <div class="row mb-5 text-center">
            <div class="col-12">
                <h1 class="section-title">Our Collection</h1>
                <p class="section-subtitle">Discover timeless pieces crafted for the modern woman</p>
                <div class="divider"></div>
            </div>
        </div>

        <!-- Search and Filter Bar -->
        <div class="row mb-5">
            <div class="col-md-8 mx-auto">
                <div class="search-filter-wrapper">
                    <!-- Search Form -->
                    <form action="{{ route('products.index') }}" method="GET" class="search-form">
                        <div class="input-group">
                            <input type="text" 
                                   name="search" 
                                   class="form-control search-input" 
                                   placeholder="Search products..." 
                                   value="{{ request()->search }}">
                            <button class="btn btn-search" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                        
                        <!-- Hidden fields to preserve other filters -->
                        @if(request()->has('category'))
                            <input type="hidden" name="category" value="{{ request()->category }}">
                        @endif
                        @if(request()->has('sort'))
                            <input type="hidden" name="sort" value="{{ request()->sort }}">
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <!-- Filter and Sort Row -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <!-- Categories Filter -->
                    <div class="categories-filter">
                        <a href="{{ route('products.index') }}" 
                           class="filter-badge {{ !request()->has('category') ? 'active' : '' }}">
                            All
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('products.index', array_merge(request()->except('category'), ['category' => $cat->slug])) }}" 
                               class="filter-badge {{ request()->category == $cat->slug ? 'active' : '' }}">
                                {{ $cat->name }}
                                <span class="count">({{ $cat->products_count }})</span>
                            </a>
                        @endforeach
                    </div>
                    
                    <!-- Sort Dropdown -->
                    <div class="sort-dropdown">
                        <form action="{{ route('products.index') }}" method="GET" id="sortForm">
                            @if(request()->has('search'))
                                <input type="hidden" name="search" value="{{ request()->search }}">
                            @endif
                            @if(request()->has('category'))
                                <input type="hidden" name="category" value="{{ request()->category }}">
                            @endif
                            <select name="sort" class="sort-select" onchange="document.getElementById('sortForm').submit()">
                                <option value="">Sort by</option>
                                <option value="newest" {{ request()->sort == 'newest' ? 'selected' : '' }}>Newest First</option>
                                <option value="oldest" {{ request()->sort == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                                <option value="price_asc" {{ request()->sort == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_desc" {{ request()->sort == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="name_asc" {{ request()->sort == 'name_asc' ? 'selected' : '' }}>Name: A to Z</option>
                                <option value="name_desc" {{ request()->sort == 'name_desc' ? 'selected' : '' }}>Name: Z to A</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Count -->
        <div class="row mb-4">
            <div class="col-12">
                <p class="results-count">Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} products</p>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="product-card">
                        <div class="product-image-wrapper position-relative">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
                            @if($product->is_featured)
                                <span class="featured-badge">Featured</span>
                            @endif
                        </div>
                        <div class="product-info">
                            @if($product->category)
                                <span class="product-category">{{ $product->category->name }}</span>
                            @endif
                            <h3 class="product-name">{{ $product->name }}</h3>
                            <p class="product-description">{{ Str::limit($product->description, 80) }}</p>
                            <div class="product-footer">
                                <span class="product-price">${{ number_format($product->price, 2) }}</span>
                                <div class="product-actions">
                                    <a href="{{ route('products.show', $product) }}" class="btn-view">Quick View</a>
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn-add">
                                            <i class="fas fa-shopping-bag"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h3>No products found</h3>
                    <p class="text-muted">Try adjusting your search or filter criteria.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-reset">Clear Filters</a>
                </div>
            @endforelse
        </div>
    </div>
</div>

<style>
    .products-section {
        background-color: #fdfaf0;
        padding: 80px 0;
        min-height: 100vh;
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        color: #5d4037;
        margin-bottom: 1rem;
    }

    .section-subtitle {
        font-size: 1.1rem;
        color: #8d6e63;
    }

    .divider {
        width: 60px;
        height: 2px;
        background: linear-gradient(90deg, #c4a747, #9e7e3a);
        margin: 1rem auto 0;
    }

    /* Search Form */
    .search-form {
        width: 100%;
    }

    .search-input {
        border: 1px solid #e0d5c0;
        border-right: none;
        padding: 12px 20px;
        border-radius: 50px 0 0 50px;
        font-size: 0.95rem;
        background: white;
    }

    .search-input:focus {
        box-shadow: none;
        border-color: #c4a747;
    }

    .btn-search {
        background: #c4a747;
        border: 1px solid #c4a747;
        border-radius: 0 50px 50px 0;
        color: white;
        padding: 12px 24px;
        transition: all 0.3s;
    }

    .btn-search:hover {
        background: #9e7e3a;
    }

    /* Filter Badges */
    .categories-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .filter-badge {
        display: inline-block;
        padding: 6px 18px;
        font-size: 0.85rem;
        text-decoration: none;
        color: #5d4037;
        background: white;
        border: 1px solid #e0d5c0;
        border-radius: 50px;
        transition: all 0.3s;
    }

    .filter-badge:hover,
    .filter-badge.active {
        background: #c4a747;
        color: white;
        border-color: #c4a747;
    }

    .filter-badge .count {
        font-size: 0.7rem;
        opacity: 0.8;
    }

    /* Sort Select */
    .sort-select {
        padding: 8px 16px;
        border: 1px solid #e0d5c0;
        border-radius: 50px;
        background: white;
        color: #5d4037;
        font-size: 0.85rem;
        cursor: pointer;
    }

    .sort-select:focus {
        outline: none;
        border-color: #c4a747;
    }

    /* Results Count */
    .results-count {
        font-size: 0.85rem;
        color: #8d6e63;
        margin: 0;
    }

    /* Product Card */
    .product-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.4s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    .product-image-wrapper {
        position: relative;
        overflow: hidden;
        aspect-ratio: 3 / 4;
        background: #f5efe5;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    .featured-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: #c4a747;
        color: white;
        padding: 5px 12px;
        border-radius: 25px;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .favorite-btn {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: white;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: all 0.3s;
        z-index: 10;
    }

    .favorite-btn i {
        font-size: 1.2rem;
        color: #ccc;
    }

    .favorite-btn.active i {
        color: #ff4d4d;
    }

    .favorite-btn:hover {
        transform: scale(1.1);
    }

    .product-info {
        padding: 1.5rem;
    }

    .product-category {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #c4a747;
        display: block;
        margin-bottom: 8px;
    }

    .product-name {
        font-family: 'Playfair Display', serif;
        font-size: 1.2rem;
        font-weight: 600;
        color: #5d4037;
        margin-bottom: 10px;
    }

    .product-description {
        font-size: 0.85rem;
        color: #8d6e63;
        margin-bottom: 15px;
        line-height: 1.5;
    }

    .product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .product-price {
        font-size: 1.2rem;
        font-weight: 700;
        color: #c4a747;
    }

    .product-actions {
        display: flex;
        gap: 8px;
    }

    .btn-view {
        background: transparent;
        border: 1px solid #e0d5c0;
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 0.75rem;
        color: #5d4037;
        text-decoration: none;
        transition: all 0.3s;
    }

    .btn-view:hover {
        background: #c4a747;
        border-color: #c4a747;
        color: white;
    }

    .btn-add {
        background: #c4a747;
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        color: white;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-add:hover {
        background: #9e7e3a;
        transform: scale(1.05);
    }

    .btn-reset {
        background: #c4a747;
        color: white;
        padding: 10px 24px;
        border-radius: 30px;
        text-decoration: none;
        display: inline-block;
        margin-top: 20px;
    }

    /* Pagination */
    .pagination-wrapper {
        text-align: center;
    }

    .pagination-wrapper .pagination {
        justify-content: center;
        gap: 5px;
    }

    .pagination-wrapper .page-item .page-link {
        color: #5d4037;
        border: 1px solid #e0d5c0;
        padding: 8px 14px;
        border-radius: 8px;
        transition: all 0.3s;
    }

    .pagination-wrapper .page-item.active .page-link {
        background-color: #c4a747;
        border-color: #c4a747;
        color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .products-section {
            padding: 50px 0;
        }
        
        .section-title {
            font-size: 2rem;
        }
        
        .categories-filter {
            justify-content: center;
        }
        
        .d-flex.flex-wrap {
            flex-direction: column;
            align-items: stretch !important;
        }
        
        .sort-dropdown select {
            width: 100%;
        }
    }
</style>

@push('scripts')
<script>
    function toggleFavorite(button, productId) {
        @auth
            const isActive = button.classList.contains('active');
            const url = `/favorites/toggle/${productId}`;
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            button.disabled = true;
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                button.innerHTML = '<i class="fas fa-heart"></i>';
                button.disabled = false;
                
                if (data.status === 'added') {
                    button.classList.add('active');
                    showToast('Added to favorites!', 'success');
                } else if (data.status === 'removed') {
                    button.classList.remove('active');
                    showToast('Removed from favorites!', 'success');
                }
                
                const favCount = document.getElementById('favoritesCount');
                if (favCount && data.count !== undefined) {
                    favCount.innerText = data.count;
                }
            })
            .catch(error => {
                button.innerHTML = '<i class="fas fa-heart"></i>';
                button.disabled = false;
                showToast('Something went wrong!', 'error');
            });
        @else
            window.location.href = "{{ route('login') }}";
        @endauth
    }
    
    function showToast(message, type) {
        let toast = document.querySelector('.toast-notification');
        if (toast) toast.remove();
        
        toast = document.createElement('div');
        toast.className = `toast-notification ${type}`;
        toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i><span>${message}</span>`;
        document.body.appendChild(toast);
        
        setTimeout(() => toast.classList.add('show'), 100);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
</script>

<style>
    .toast-notification {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: white;
        padding: 12px 20px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        transform: translateX(400px);
        transition: transform 0.3s ease;
        z-index: 9999;
    }
    
    .toast-notification.show {
        transform: translateX(0);
    }
    
    .toast-notification.success {
        border-left: 4px solid #28a745;
    }
    
    .toast-notification.success i {
        color: #28a745;
    }
    
    .toast-notification.error {
        border-left: 4px solid #dc3545;
    }
    
    .toast-notification.error i {
        color: #dc3545;
    }
</style>
@endpush
@endsection