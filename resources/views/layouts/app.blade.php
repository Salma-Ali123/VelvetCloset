<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET CLOSET | @yield('headTitle' , 'Home')</title>
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    {{--  Google Fonts  --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- Style Pages --}}
    <style>
        :root {
            --piege: #FBFCEE;
            --piege-dark: #A99C8C;
            --dark: #1a2a3a;
            --light-bg: #fefcf8;
            --text-dark: #2d2a24;
            --brand-tan: #b5a48b;
            --dark-red: #6B241E;
        }body {
            font-family: 'Inter', sans-serif;
            background-color: #FBFCEE;
            overflow-x: hidden;
            padding-top:75px;
        }
        .logo{
            height:65px;
        }
        /* TopButton */
        .top-btn{
            background-color: var(--dark-red);
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999999999;
            display: none;
        }

        /* Navbar Styling */
        .navbar {
            background: var(--dark-red);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 0.8rem 0;
            transition: all 0.3s;
        }.navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--piege);
            letter-spacing: -0.5px;
        }.navbar-brand span {
            color: var(--text-dark);
        }.nav-link {
            color: var(--light-bg);
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: color 0.3s;
            position: relative;
        }.nav-link:hover,
        .nav-link.active {
            color: var(--piege-dark);
        }.nav-link i {
            margin-right: 6px;
            font-size: 0.9rem;
        }h1 {
            font-family: 'Playfair Display', serif;
            letter-spacing: -1px;
            line-height: 1.1;
        }
        /* Cart Badge */
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--piege);
            color: var(--dark-red);
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 50%;
            font-weight: bold;
        }
        /* Auth Buttons */
        .btn-auth {
            border: 2px solid var(--piege);
            background: transparent;
            color: var(--piege);
            padding: 6px 18px;
            border-radius: 40px;
            font-weight: 500;
            transition: all 0.3s;
            margin-left: 8px;
            text-decoration: none;
            display: inline-block;
        }.btn-auth:hover {
            background: var(--piege-dark);
            color: white;
        }.btn-register {
            background: var(--piege-dark);
            color: white;
        }.btn-register:hover {
            background: var(--piege);
            border-color: var(--piege-dark);
            color: var(--piege-dark);
        }
        /* Dropdown Menu */
        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-radius: 12px;
            padding: 0.5rem 0;
        }.dropdown-item {
            padding: 0.5rem 1.5rem;
            font-size: 0.9rem;
            transition: all 0.2s;
        }.dropdown-item i {
            width: 20px;
            margin-right: 8px;
            color: var(--piege);
        }.dropdown-item:hover {
            background: var(--light-bg);
            color: var(--dark);
        }.ls-2 {
            letter-spacing: 2px;
        }
        /* Hero Background logic */
        .hero-section {
            height: 100vh;
            width: 100%;
            background: linear-gradient(rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), url('{{ asset('images/hero-bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        /* Custom Button */
        .btn-custom {
            background-color: var(--brand-tan);
            color: white;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 1px;
            border: none;
            transition: transform 0.2s ease;
        }.btn-custom:hover {
            background-color: #a3927a;
            color: white;
            transform: translateY(-2px);
        }
        /* Second Section */
        .second-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 20px;
            font-family: 'Playfair Display', serif;
        }
        /* Typography */
        h1 {
            font-size: 3rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            line-height: 1.2;
            margin-bottom: 20px;
        }.italic-serif {
            font-style: italic;
        }.sub-text {
            font-family: 'Courier Prime', monospace;
            font-size: 0.9rem;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
            color: #4e342e;
        }.cta-script {
            font-family: 'Dancing Script', cursive;
            font-size: 2.5rem;
            margin-top: 30px;
            color: #8d6e63;
        }
        /* Decorative Images */
        .deco-img {
            position: absolute;
            max-width: 150px;
            opacity: 0.9;
        }.phone {
            top: 20%;
            left: 15%;
            transform: rotate(-15deg);
        }.record {
            bottom: 25%;
            right: 15%;
            transform: rotate(10deg);
        }
        /* Responsive adjustments */
        @media (max-width: 768px) {
            h1 { font-size: 2rem; }
            .deco-img { width: 80px; position: static; display: block; margin: 20px auto; }
            .second-section { 
                flex-direction: column; text-align: center; 
            }.products-section {
                padding: 50px 0;
            }.section-title {
                font-size: 1.8rem;
            }.product-name {
                font-size: 1.1rem;
            }.product-img-wrapper img {
                height: 220px;
            }.category-filter {
                padding: 5px 12px;
                font-size: 0.7rem;
            }.product-actions {
                flex-direction: column;
                align-items: center;
            }.product-link, .btn-add-cart, .btn-out-of-stock {
                width: 100%;
                text-align: center;
            }
        }
        /* Footer Styling */
        .footer {
            background: var(--dark-red);
            color: rgba(255, 255, 255, 0.85);
            padding: 60px 0 20px;
            position: relative;
        }.footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--piege), var(--piege-dark), var(--piege));
        }.footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 800;
            color: white;
            margin-bottom: 1rem;
            letter-spacing: -0.5px;
        }.footer-brand span {
            color: var(--piege);
        }.footer-description {
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            color: rgba(255, 255, 255, 0.7);
        }.social-links {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }.social-link {
            width: 38px;
            height: 38px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all 0.3s;
            text-decoration: none;
            font-size: 1.1rem;
        }.social-link:hover {
            background: var(--piege);
            transform: translateY(-3px);
            color: white;
        }.footer-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1.2rem;
            color: white;
            position: relative;
            padding-bottom: 10px;
        }.footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--piege);
        }.footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }.footer-links li {
            margin-bottom: 10px;
        }.footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }.footer-links a i {
            font-size: 0.7rem;
            transition: transform 0.3s;
        }.footer-links a:hover {
            color: var(--piege);
            padding-left: 5px;
        }.footer-links a:hover i {
            transform: translateX(3px);
        }.contact-info p {
            margin-bottom: 12px;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            gap: 10px;
        }.contact-info i {
            width: 24px;
            color: var(--piege);
            font-size: 1rem;
        }.newsletter-form {
            margin-top: 1.5rem;
        }.newsletter-form .input-group {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }.newsletter-form .form-control {
            background: transparent;
            border: none;
            color: white;
            padding: 12px 20px;
            font-size: 0.9rem;
        }.newsletter-form .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }.newsletter-form .form-control:focus {
            box-shadow: none;
            background: transparent;
            color: white;
        }.btn-subscribe {
            background: var(--piege);
            border: none;
            color: var(--piege-dark);
            padding: 12px 24px;
            font-weight: 500;
            transition: all 0.3s;
            white-space: nowrap;
        }.btn-subscribe:hover {
            background: var(--piege-dark);
            color: white;
        }.btn-subscribe i {
            transition: transform 0.3s;
        }.btn-subscribe:hover i {
            transform: translateX(3px);
        }.newsletter-note {
            display: block;
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.5);
            margin-top: 8px;
        }.footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 40px;
            padding-top: 20px;
            font-size: 0.85rem;
        }.payment-methods {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            font-size: 1.5rem;
            color: rgba(255, 255, 255, 0.6);
        }.payment-methods i {
            transition: color 0.3s;
        }.payment-methods i:hover {
            color: var(--piege);
        }
        /* Alert Messages */
        .alert {
            border-radius: 12px;
            border: none;
        }.alert-success {
            background: #d4edda;
            color: #155724;
        }.alert-danger {
            background: #f8d7da;
            color: #721c24;
        }
        /* Products Section Styles */
        .products-section {
            padding: 80px 0;
        }.section-title {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 2.5rem;
            color: #5d4037;
        }.divider {
            width: 60px;
            height: 2px;
            background-color: #c4a747;
            margin: 20px auto;
        }
        /* Category Filters */
        .category-filter {
            display: inline-block;
            padding: 8px 20px;
            font-family: 'Courier Prime', monospace;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #5d4037;
            text-decoration: none;
            border: 1px solid #e0d5c0;
            border-radius: 30px;
            transition: all 0.3s;
            background: white;
        }.category-filter:hover,
        .category-filter.active {
            background: #c4a747;
            color: white;
            border-color: #c4a747;
        }.category-filter .count {
            font-size: 0.7rem;
            opacity: 0.7;
        }
        /* Search & Sort */
        .search-input {
            border: 1px solid #e0d5c0;
            border-right: none;
            padding: 10px 20px;
            border-radius: 30px 0 0 30px;
            font-size: 0.9rem;
        }.search-input:focus {
            box-shadow: none;
            border-color: #c4a747;
        }.btn-search {
            background: #c4a747;
            border: 1px solid #c4a747;
            border-radius: 0 30px 30px 0;
            color: white;
            padding: 10px 20px;
            transition: all 0.3s;
        }.btn-search:hover {
            background: #9e7e3a;
            color: white;
        }.sort-select {
            border: 1px solid #e0d5c0;
            border-radius: 30px;
            padding: 10px 20px;
            font-size: 0.9rem;
            background: white;
            cursor: pointer;
        }.sort-select:focus {
            border-color: #c4a747;
            box-shadow: none;
        }
        /* Product Card */
        .product-card {
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            padding: 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }.product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }.product-img-wrapper {
            position: relative;
            overflow: hidden;
            margin-bottom: 20px;
            border-radius: 15px;
            background: #f5efe5;
        }.product-img-wrapper img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }.product-card:hover .product-img-wrapper img {
            transform: scale(1.05);
        }.featured-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #c4a747;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }.product-category {
            font-family: 'Courier Prime', monospace;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #c4a747;
            display: block;
            margin-bottom: 8px;
        }.product-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: #5d4037;
            margin-bottom: 10px;
            font-weight: 600;
        }.product-description {
            font-size: 0.85rem;
            color: #8d6e63;
            margin-bottom: 15px;
            line-height: 1.5;
        }.product-price {
            font-family: 'Courier Prime', monospace;
            font-size: 1.2rem;
            font-weight: bold;
            color: #c4a747;
            margin-bottom: 15px;
        }.product-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }.product-link {
            font-family: 'Courier Prime', monospace;
            font-size: 0.85rem;
            color: #5d4037;
            text-decoration: none;
            border-bottom: 2px solid transparent;
            transition: all 0.3s;
            padding: 8px 15px;
            background: #f5efe5;
            border-radius: 25px;
            display: inline-block;
        }.product-link:hover {
            border-bottom-color: #c4a747;
            background: #c4a747;
            color: white;
        }.btn-add-cart {
            font-family: 'Courier Prime', monospace;
            font-size: 0.85rem;
            background: #c4a747;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 25px;
            transition: all 0.3s;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }.btn-add-cart:hover {
            background: #9e7e3a;
            transform: translateY(-2px);
        }.btn-out-of-stock {
            font-family: 'Courier Prime', monospace;
            font-size: 0.85rem;
            background: #e0d5c0;
            color: #8d6e63;
            border: none;
            padding: 8px 15px;
            border-radius: 25px;
            cursor: not-allowed;
        }.btn-reset {
            background: #c4a747;
            color: white;
            padding: 10px 25px;
            border-radius: 30px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }.btn-reset:hover {
            background: #9e7e3a;
            color: white;
        }
        /* Pagination */
        .pagination-wrapper {
            text-align: center;
        }.pagination-wrapper .pagination {
            justify-content: center;
        }.pagination-wrapper .page-item .page-link {
            color: #5d4037;
            border: 1px solid #e0d5c0;
            margin: 0 3px;
            border-radius: 8px;
        }.pagination-wrapper .page-item.active .page-link {
            background-color: #c4a747;
            border-color: #c4a747;
            color: white;
        }.pagination-wrapper .page-item .page-link:hover {
            background-color: #f5efe5;
            color: #c4a747;
        }
        .custom-alert {
            position: fixed;
            top: 20px;
            right: 20px;
            min-width: 250px;
            max-width: 350px;
            padding: 15px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            animation: slideIn 0.4s ease;
            z-index: 9999;
        }

        /* Success */
        .custom-alert.success {
            background: var(--piege);
            color: var(--dark-red);
            border-left: 5px solid var(--brand-tan);
        }

        /* Icon */
        .custom-alert .icon {
            font-size: 18px;
        }

        /* Close button */
        .custom-alert .close {
            margin-left: auto;
            cursor: pointer;
            font-size: 18px;
        }

        /* Animation */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top px-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="logo" class="img-fluid logo">
                VELVET<span>CLOSET</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                            <i class="fas fa-info-circle"></i> About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            <i class="fas fa-book-open"></i> Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                            <i class="fas fa-envelope"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative {{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-badge" id="cartCount">{{ count(session('cart', [])) }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="{{ route('wishlist.index') }}">
                            <i class="far fa-heart"></i>
                            @auth
                                @php
                                    $wishlistCount = Auth::user()->wishlist()->count();
                                @endphp
                                @if($wishlistCount > 0)
                                    <span class="cart-badge" id="wishlistCount">{{ $wishlistCount }}</span>
                                @endif
                            @endauth
                        </a>
                    </li>
                    <!-- Auth Buttons -->
                    @guest
                        <li class="nav-item">
                            <a class="btn btn-auth" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-auth btn-register" href="{{ route('register') }}">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(Auth::user()->is_admin)
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user-edit"></i> Profile Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @if(session('success'))
           <div class="custom-alert success" id="alertBox">
                <span class="icon">✔</span>
                <span class="msg">{{ session('success') }}</span>
                <span class="close" onclick="closeAlert()">×</span>
            </div>
        @endif
        
        @if(session('error'))
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <!-- Brand Column -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand">
                        VELVET <span>CLOSET</span>
                    </div>
                    <p class="footer-description">
                        Empowering women to build thriving businesses without sacrificing health or happiness. 
                        Strategic coaching, real results, and a community that supports your journey.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>

                <!-- Quick Links Column -->
                <div class="col-lg-2 col-md-6">
                    <h4 class="footer-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="{{ route('about') }}"><i class="fas fa-chevron-right"></i> About Us</a></li>
                        <li><a href="{{ route('products.index') }}"><i class="fas fa-chevron-right"></i> Products</a></li>
                        <li><a href="{{ route('contact') }}"><i class="fas fa-chevron-right"></i> Contact</a></li>
                    </ul>
                </div>

                <!-- Support Column -->
                <div class="col-lg-2 col-md-6">
                    <h4 class="footer-title">Support</h4>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-right"></i> FAQ</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Privacy Policy</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Terms of Service</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Refund Policy</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Accessibility</a></li>
                    </ul>
                </div>

                <!-- Contact & Newsletter Column -->
                <div class="col-lg-4 col-md-6">
                    <h4 class="footer-title">Stay Connected</h4>
                    <div class="contact-info">
                        <p><i class="fas fa-envelope"></i> velvetCloset@gmail.com</p>
                        <p><i class="fas fa-phone-alt"></i> +1 234 5678 </p>
                        <p><i class="fas fa-map-marker-alt"></i> Cairo, Egypt</p>
                    </div>
                    
                    <!-- Newsletter Signup -->
                    <form class="newsletter-form" action="{{ route('newsletter.subscribe') }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="email" name="email" class="form-control" placeholder="Your email address" required>
                            <button class="btn btn-subscribe" type="submit">
                                <i class="fas fa-paper-plane"></i> Subscribe
                            </button>
                        </div>
                        <small class="newsletter-note">Get weekly tips, resources, and exclusive offers.</small>
                    </form>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="mb-0">&copy; {{ date('Y') }} Velvet Closet. All rights reserved. Crafted with <i class="fas fa-heart" style="color: #c4a747;"></i> for ambitious women.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="payment-methods">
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
    </footer>

    {{-- TopButton --}}
    <div class="btnContainer">
        <button class="btn text-white top-btn rounded-circle" id="topBtn"><i class="fa-solid fa-arrow-up "></i></button>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- JavaScript Code --}}
    <script>
        let topBtn = document.getElementById('topBtn')
        window.onscroll = function(){
            if(document.documentElement.scrollTop > 100){
                topBtn.style.display = 'block'
            }else{
                topBtn.style.display = 'none'
            }

            topBtn.addEventListener('click' , function(){
                window.scroll({
                    top:0,
                    behavior:'smooth'
                })
            })
        }

        function closeAlert() {
            document.getElementById('alertBox').style.display = 'none';
        }

        // Auto hide after 3 sec
        setTimeout(() => {
            let alert = document.getElementById('alertBox');
            if(alert){
                alert.style.display = 'none';
            }
        }, 3000);
    </script>
</body>
</html>