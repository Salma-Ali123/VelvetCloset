@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section d-flex align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="hero-content text-white">
                        <h1 class="display-3 fw-light mb-4 text-uppercase">
                            Build <span class="fst-italic text-lowercase">the</span> Life &<br>
                            Business You've Been<br>
                            <span class="fst-italic text-capitalize">Dreaming Of</span>
                        </h1>
                        <a href="{{route('products.index')}}" class="btn btn-custom rounded-pill px-5 py-3 mt-3">SHOP NOW</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="second-section text-center">
        <img src="{{ asset('images/cd.png') }}" alt="Vintage Phone" class="deco-img phone">
        <img src="{{ asset('images/cd.png') }}" alt="Vinyl Record" class="deco-img record">

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    
                    <h1>
                        Build a <span class="italic-serif">6-Figure</span> Business in 90 Days — WITHOUT BURNOUT
                    </h1>

                    <p class="sub-text">
                        I help ambitious women scale with clarity, confidence, and ease.<br>
                        No hustle. No overwhelm. Just a simple, strategic path to consistent income<br>
                        and a business that feels like freedom.
                    </p>

                    <div class="cta-script">
                        Let's start today
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- About Section --}}
    <section class="about-section py-5">
        <div class="container">
            <div class="row align-items-center min-vh-75">
                
                <div class="col-lg-6 position-relative mb-5 mb-lg-0" style="min-height: 500px;">
                    <div class="polaroid-main">
                        <img src="{{ asset('images/about1.jfif') }}" alt="Coach Portrait">
                        <div class="tape"></div>
                    </div>
                    
                    <div class="film-strip">
                        <div class="film-frame"><img src="{{asset('images/about2.jpg')}}" alt="Life 1"></div>
                        <div class="film-frame"><img src="{{asset('images/about3.jfif')}}" alt="Life 2"></div>
                        <div class="film-frame"><img src="{{asset('images/about4.jpg')}}" alt="Life 3"></div>
                    </div>
                </div>

                <div class="col-lg-6 ps-lg-5">
                    <h2 class="about-title">MEET <span class="italic-serif">your</span> COACH</h2>
                    
                    <div class="about-content">
                        <p class="intro-bold">BVelvet Closet was born from a simple idea: fashion should make you feel powerful, comfortable, and effortlessly chic.</p>
                        
                        <p>Founded by women, for women, we set out to create a brand that understands the modern woman's needs – versatile pieces that transition seamlessly from morning meetings to evening soirées, from power days to relaxed weekends.</p>
                        
                        <p class="highlight-text">
                            Success doesn't require burnout — it requires alignment, strategy, and a business model built for sustainability.
                        </p>

                        <a href="{{route('about')}}" class="btn btn-meet">MEET ME</a>
                    </div>
                </div>
                
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    @if($featuredProducts->count() > 0)
    <section class="products-section py-5">
        <div class="container">
            <div class="row mb-5 text-center">
                <div class="col-12">
                    <h2 class="section-title1">FEATURED COLLECTIONS</h2>
                    <div class="divider"></div>
                </div>
            </div>

            <div class="row g-4">
                @foreach($featuredProducts as $product)
                    <div class="col-md-6 col-lg-4">
                        <div class="product-card">
                            <div class="product-img-wrapper">
                                <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/placeholder.jpg') }}" 
                                     alt="{{ $product->name }}" 
                                     class="img-fluid">
                                <span class="featured-badge">Featured</span>
                            </div>
                            <div class="product-info">
                                @if($product->category)
                                    <span class="product-category">{{ $product->category->name }}</span>
                                @endif
                                <h3 class="product-name">{{ $product->name }}</h3>
                                <p class="product-description">{{ Str::limit($product->description, 80) }}</p>
                                <div class="product-price-wrapper">
                                    <span class="product-price">E.G{{ number_format($product->price, 2) }}</span>
                                    @if($product->stock > 0)
                                        <span class="stock-badge in-stock">In Stock</span>
                                    @else
                                        <span class="stock-badge out-of-stock">Out of Stock</span>
                                    @endif
                                </div>
                                <div class="product-actions">
                                    <a href="{{ route('products.show', $product) }}" class="product-link">View Details</a>
                                    @if($product->stock > 0)
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-add-cart">
                                                <i class="fas fa-shopping-cart"></i> Add to Cart
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- testimonial-slider --}}
    <section class="testimonial-slider-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 position-relative">
                    
                    <div class="brand-stamp d-none d-md-flex">
                        <svg viewBox="0 0 100 100" width="60" height="60">
                            <path id="circlePath" d="M 50, 50 m -37, 0 a 37,37 0 1,1 74,0 a 37,37 0 1,1 -74,0" fill="none"/>
                            <text font-family="Courier Prime" font-size="8" fill="#fdfaf0">
                                <textPath xlink:href="#circlePath">ESTABLISHED • STRATEGY • SUCCESS • </textPath>
                            </text>
                        </svg>
                    </div>

                    <div id="testimonialCarousel" class="carousel slide testimonial-container p-5 text-center" data-bs-ride="carousel">
                        
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <h2 class="testimonial-quote">
                                    "Velvet Closet has completely transformed my wardrobe. The quality is unmatched and the styles are timeless. Every piece feels like it was made just for me."
                                </h2>
                                <div class="stars">★★★★★</div>
                                <p class="client-info">Sarah M</p>
                            </div>

                            <div class="carousel-item">
                                <h2 class="testimonial-quote">
                                    "I've never felt more confident in my clothes. The fit, the fabric, the attention to detail – absolutely obsessed with this brand!"
                                </h2>
                                <div class="stars">★★★★★</div>
                                <p class="client-info">Jessica L.</p>
                            </div>

                            <div class="carousel-item">
                                <h2 class="testimonial-quote">
                                    "Finally, a clothing brand that understands modern women. Versatile pieces that work from office to dinner. My new go-to!"
                                </h2>
                                <div class="stars">★★★★★</div>
                                <p class="client-info"> Amanda K.</p>
                            </div>
                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                            <span class="custom-arrow">←</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                            <span class="custom-arrow">→</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Latest Products Section -->
    @if($latestProducts->count() > 0)
    <section class="products-section py-5">
        <div class="container">
            <div class="row mb-5 text-center">
                <div class="col-12">
                    <h2 class="section-title1">New Arrivals</h2>
                    <div class="divider"></div>
                </div>
            </div>

            <div class="row g-4">
                @foreach($latestProducts as $product)
                    <div class="col-md-6 col-lg-4">
                        <div class="product-card">
                            <div class="product-img-wrapper">
                                <img src="{{ $product->image ? asset('storage/' . $product->image)  : asset('images/placeholder.jpg') }}" 
                                     alt="{{ $product->name }}" 
                                     class="img-fluid">
                            </div>
                            <div class="product-info">
                                @if($product->category)
                                    <span class="product-category">{{ $product->category->name }}</span>
                                @endif
                                <h3 class="product-name">{{ $product->name }}</h3>
                                <p class="product-description">{{ Str::limit($product->description, 80) }}</p>
                                <div class="product-price-wrapper">
                                    <span class="product-price">E.G{{ number_format($product->price, 2) }}</span>
                                    @if($product->stock > 0)
                                        <span class="stock-badge in-stock">In Stock</span>
                                    @else
                                        <span class="stock-badge out-of-stock">Out of Stock</span>
                                    @endif
                                </div>
                                <div class="product-actions">
                                    <a href="{{ route('products.show', $product) }}" class="product-link">View Details</a>
                                    @if($product->stock > 0)
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-add-cart">
                                                <i class="fas fa-shopping-cart"></i> Add to Cart
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <a href="{{ route('products.index') }}" class="btn-view-all">View All Programs →</a>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Why Choose Us --}}
    <section class="why-choose-us py-5">
        <div class="container py-lg-5">
            <div class="text-center mb-5">
                <h2 class="section-title">THE ETIQUETTE OF STYLE</h2>
            </div>

            <div class="row g-0 main-grid">
                <div class="col-md-6 order-1 order-md-1">
                    <div class="info-box dark-burgundy d-flex flex-column justify-content-center align-items-center text-center p-5 h-100">
                        <span class="step-label">01. ETHICAL ORIGINS</span>
                        <h3 class="info-heading">CONSCIOUS CRAFT</h3>
                        <p class="info-text">
                            Every piece is curated with the planet in mind. We partner with fair-trade 
                            artisans to ensure your style never comes at the cost of the environment.
                        </p>
                        <a href="{{ route('about') }}" class="btn-outline-cream">LEARN MORE</a>
                    </div>
                </div>
                <div class="col-md-6 order-2 order-md-2">
                    <div class="img-wrapper">
                        <img src="{{asset('images/whyCooseUs1.jfif')}}" alt="Sustainable Fashion" class="img-fluid w-100 h-100">
                    </div>
                </div>

                <div class="col-md-6 order-4 order-md-3">
                    <div class="img-wrapper">
                        <img src="{{asset('images/whyCooseUs2.jfif')}}" alt="High End Editorial" class="img-fluid w-100 h-100">
                    </div>
                </div>
                <div class="col-md-6 order-3 order-md-4">
                    <div class="info-box white-box d-flex flex-column justify-content-center align-items-center text-center p-5 h-100">
                        <span class="step-label">02. TIMELESS DESIGN</span>
                        <h3 class="info-heading">BEYOND THE TREND</h3>
                        <p class="info-text text-dark">
                            We don't do "fast fashion." Our collections are designed to be staples in your 
                            wardrobe for years, blending classic silhouettes with modern edge.
                        </p>
                        <a href="{{ route('products.index') }}" class="btn-burgundy">EXPLORE STYLE</a>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection

@push('styles')
<style>
    /* Products Section */
    .products-section {
        padding: 80px 0;
    }.section-title1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        color: #5d4037;
        margin-bottom: 0;
    }.divider {
        width: 60px;
        height: 2px;
        background: linear-gradient(90deg, #c4a747, #9e7e3a);
        margin: 1rem auto 0;
    }
    /* Product Card */
    .product-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        height: 100%;
    }.product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }.product-img-wrapper {
        position: relative;
        overflow: hidden;
        height: 280px;
    }.product-img-wrapper img {
        width: 100%;
        height: 100%;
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
    }.product-info {
        padding: 1.5rem;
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
        font-size: 1.2rem;
        color: #5d4037;
        margin-bottom: 10px;
        font-weight: 600;
        line-height: 1.4;
    }.product-description {
        font-size: 0.85rem;
        color: #8d6e63;
        margin-bottom: 15px;
        line-height: 1.5;
    }.product-price-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }.product-price {
        font-family: 'Courier Prime', monospace;
        font-size: 1.2rem;
        font-weight: bold;
        color: #c4a747;
    }.stock-badge {
        font-size: 0.7rem;
        padding: 3px 10px;
        border-radius: 20px;
    }.stock-badge.in-stock {
        background: #d4edda;
        color: #155724;
    }.stock-badge.out-of-stock {
        background: #f8d7da;
        color: #721c24;
    }.product-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }.product-link {
        font-family: 'Courier Prime', monospace;
        font-size: 0.8rem;
        color: #5d4037;
        text-decoration: none;
        padding: 8px 15px;
        background: #f5efe5;
        border-radius: 25px;
        transition: all 0.3s;
        display: inline-block;
    }.product-link:hover {
        background: #c4a747;
        color: white;
    }.btn-add-cart {
        font-family: 'Courier Prime', monospace;
        font-size: 0.8rem;
        background: #c4a747;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 25px;
        transition: all 0.3s;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }.btn-add-cart:hover {
        background: #9e7e3a;
        transform: translateY(-2px);
    }.btn-view-all {
        background: transparent;
        border: 2px solid #c4a747;
        color: #c4a747;
        padding: 12px 30px;
        border-radius: 40px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-block;
    }.btn-view-all:hover {
        background: #c4a747;
        color: white;
    }
    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.2rem;
        }.hero-subtitle {
            font-size: 1rem;
        }.products-section {
            padding: 50px 0;
        }.section-title {
            font-size: 1.8rem;
        }.product-img-wrapper {
            height: 220px;
        }.product-name {
            font-size: 1rem;
        }.product-actions {
            flex-direction: column;
        }.product-link, .btn-add-cart {
            width: 100%;
            text-align: center;
        }
    }
    .about-section {
        background-color: #7a281e; /* Deep Terracotta/Burgundy */
        color: #fdfaf0;
        overflow: hidden;
        padding: 100px 0;
    }
    /* Polaroid Styling */
    .polaroid-main {
        background: white;
        padding: 15px 15px 60px 15px;
        box-shadow: 10px 10px 30px rgba(0,0,0,0.3);
        width: 80%;
        transform: rotate(-5deg);
        position: relative;
        z-index: 2;
    }.polaroid-main img {
        width: 100%;
        height: auto;
        display: block;
    }
    /* The "Tape" effect at the top */
    .tape {
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 30px;
        background-color: rgba(223, 209, 185, 0.6);
        box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
    }
    /* Film Strip Styling */
    .film-strip {
        background: white;
        width: 140px;
        padding: 10px;
        position: absolute;
        right: 5%;
        top: 20%;
        transform: rotate(15deg);
        z-index: 3;
        box-shadow: 5px 5px 20px rgba(0,0,0,0.4);
    }.film-frame {
        border: 2px solid #333; /* Faux film border */
        margin-bottom: 5px;
        background: #000;
    }.film-frame img {
        width: 100%;
        opacity: 0.9;
    }
    /* Typography */
    .about-title {
        font-family: 'Playfair Display', serif;
        font-size: 3.5rem;
        font-weight: 400;
        margin-bottom: 30px;
        letter-spacing: 2px;
    }.italic-serif {
        font-family: 'Playfair Display', serif;
        font-style: italic;
        text-transform: lowercase;
    }.about-content {
        font-family: 'Courier Prime', monospace;
        font-size: 0.95rem;
        line-height: 1.8;
        max-width: 500px;
    }.intro-bold {
        font-weight: bold;
        margin-bottom: 20px;
    }.highlight-text {
        font-weight: bold;
        margin-top: 20px;
    }
    /* Button Styling */
    .btn-meet {
        background-color: #b5a48b; /* Muted beige/gold */
        color: #fff;
        font-family: 'Courier Prime', monospace;
        padding: 12px 40px;
        border-radius: 50px;
        margin-top: 30px;
        text-decoration: none;
        display: inline-block;
        transition: background 0.3s;
        border: none;
    }.btn-meet:hover {
        background-color: #9c8b73;
        color: white;
    }
    /* Mobile Responsive */
    @media (max-width: 991px) {
        .polaroid-main { width: 70%; margin: 0 auto; }
        .film-strip { right: 10%; width: 100px; }
        .about-title { font-size: 2.5rem; text-align: center; margin-top: 40px;}
        .about-content { text-align: center; margin: 0 auto; }
    }.testimonials-section {
        background-color: #b5a48b; /* Muted beige background from image */
    }.offers-title {
        font-family: 'Playfair Display', serif;
        color: #fdfaf0;
        font-size: 2.5rem;
        letter-spacing: 3px;
        text-transform: uppercase;
    }
    /* Grid Boxes */
    .testimonial-grid {
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }.text-box {
        min-height: 450px;
    }.dark-red {
        background-color: #7a281e;
        color: #fdfaf0;
    }.white {
        background-color: #ffffff;
        color: #7a281e;
    }.img-box img {
        object-fit: cover;
        height: 100%;
        display: block;
    }
    /* Typography */
    .offer-label {
        font-family: 'Courier Prime', monospace;
        font-size: 0.8rem;
        letter-spacing: 2px;
        margin-bottom: 20px;
        text-transform: uppercase;
    }.offer-heading {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        margin-bottom: 25px;
        line-height: 1.3;
    }.offer-description {
        font-family: 'Courier Prime', monospace;
        font-size: 0.9rem;
        max-width: 300px;
        margin-bottom: 30px;
        line-height: 1.6;
    }.offer-description.dark {
        color: #5d4037;
    }
    /* Buttons */
    .btn-outline-white {
        border: 1px solid #fdfaf0;
        color: #fdfaf0;
        padding: 10px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-family: 'Courier Prime', monospace;
        font-size: 0.8rem;
        transition: 0.3s;
    }.btn-outline-white:hover {
        background: #fdfaf0;
        color: #7a281e;
    }.btn-dark-red {
        background: #7a281e;
        color: #fdfaf0;
        padding: 10px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-family: 'Courier Prime', monospace;
        font-size: 0.8rem;
        transition: 0.3s;
    }.btn-dark-red:hover {
        background: #5d1c14;
        color: #fff;
    }
   /* Mobile handling for checkerboard */
    @media (max-width: 767px) {
        .text-box { min-height: 350px; }
        .order-md-3 { order: 3 !important; }
        .order-md-4 { order: 4 !important; }
    }.contact-section {
        background-color: #fdfaf0; 
    }
    /* Polaroid Frame */
    .polaroid-contact {
        background: white;
        padding: 15px 15px 60px 15px;
        box-shadow: 15px 15px 40px rgba(0,0,0,0.1);
        transform: rotate(-3deg);
        position: relative;
        z-index: 2;
        max-width: 450px;
        margin: 0 auto;
    }.tape-contact {
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 120px;
        height: 35px;
        background-color: rgba(223, 209, 185, 0.5);
    }
    /* Right Side Content Box */
    .contact-box {
        background-color: #7a281e; 
        color: #fdfaf0;
        box-shadow: 20px 20px 0px rgba(181, 164, 139, 0.2); 
    }.contact-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        letter-spacing: 2px;
        text-transform: uppercase;
    }.italic-serif {
        font-style: italic;
        text-transform: lowercase;
    }
    /* Custom Accordion Styling */
    .accordion-button {
        font-family: 'Courier Prime', monospace;
        color: #fdfaf0 !important;
        box-shadow: none !important;
        padding: 20px 0;
        font-size: 0.9rem;
        letter-spacing: 1px;
    }.accordion-button::after {
        filter: invert(1); 
    }.accordion-body {
        font-family: 'Courier Prime', monospace;
        color: rgba(253, 250, 240, 0.8);
        font-size: 0.85rem;
        padding-bottom: 20px;
    }.nav-link-custom {
        font-family: 'Courier Prime', monospace;
        color: #fdfaf0;
        text-decoration: none;
        font-size: 0.9rem;
        display: block;
        transition: 0.3s;
    }.nav-link-custom:hover {
        color: #b5a48b;
        padding-left: 10px;
    }
    /* Mobile Responsive */
    @media (max-width: 991px) {
        .polaroid-contact { margin-bottom: 40px; transform: rotate(0); }
        .contact-box { margin-top: -30px; }
    }.testimonial-slider-section {
        background-color: #fdfaf0; 
    }.testimonial-container {
        background-color: #7a281e; 
        border-radius: 15px;
        color: #fdfaf0;
        min-height: 400px;
        display: flex;
        align-items: center;
        position: relative;
        overflow: visible; 
    }
    /* Circular Stamp */
    .brand-stamp {
        position: absolute;
        left: -40px;
        top: 50%;
        transform: translateY(-50%);
        width: 100px;
        height: 100px;
        background-color: #7a281e;
        border: 2px solid #fdfaf0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 5;
    }
    /* Typography */
    .testimonial-quote {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        line-height: 1.4;
        max-width: 80%;
        margin: 0 auto 30px auto;
        text-transform: uppercase;
        letter-spacing: 1px;
    }.stars {
        color: #fdfaf0;
        font-size: 0.8rem;
        letter-spacing: 5px;
        margin-bottom: 15px;
    }.client-info {
        font-family: 'Courier Prime', monospace;
        font-size: 0.9rem;
        text-transform: uppercase;
        opacity: 0.9;
    }
    /* Custom Navigation Arrows */
    .custom-arrow {
        font-size: 2rem;
        font-family: 'Courier Prime', monospace;
        color: #fdfaf0;
        opacity: 0.5;
        transition: 0.3s;
    }.carousel-control-prev, .carousel-control-next {
        width: 10%;
    }.carousel-control-prev:hover .custom-arrow,
    .carousel-control-next:hover .custom-arrow {
        opacity: 1;
        transform: scale(1.2);
    }
    /* Mobile Responsive */
    @media (max-width: 768px) {
        .testimonial-quote { font-size: 1.2rem; max-width: 100%; }
        .testimonial-container { padding: 40px 20px !important; }
        .brand-stamp { display: none; }
    }
    /* Section Colors */
    .why-choose-us {
        background-color: #A69686; 
    }.section-title {
        font-family: 'Playfair Display', serif;
        color: #fdfaf0;
        font-size: 2.5rem;
        letter-spacing: 4px;
        text-transform: uppercase;
    }
    /* Grid & Boxes */
    .main-grid {
        box-shadow: 0 30px 60px rgba(0,0,0,0.15);
    }.info-box {
        min-height: 500px;
    }.dark-burgundy {
        background-color: #7a281e; 
        color: #fdfaf0;
    }.white-box {
        background-color: #ffffff;
        color: #7a281e;
    }.img-wrapper img {
        object-fit: cover;
        height: 100%;
        display: block;
        filter: sepia(10%) contrast(1.05);
    }
    /* Typography */
    .step-label {
        font-family: 'Courier Prime', monospace;
        font-size: 0.8rem;
        letter-spacing: 2px;
        margin-bottom: 20px;
    }.info-heading {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 25px;
        letter-spacing: 1px;
    }.info-text {
        font-family: 'Courier Prime', monospace;
        font-size: 0.95rem;
        max-width: 320px;
        margin-bottom: 35px;
        line-height: 1.6;
    }
    /* Buttons */
    .btn-outline-cream {
        border: 1px solid #fdfaf0;
        color: #fdfaf0;
        padding: 12px 35px;
        border-radius: 50px;
        text-decoration: none;
        font-family: 'Courier Prime', monospace;
        font-size: 0.75rem;
        transition: 0.3s ease;
    }.btn-outline-cream:hover {
        background: #fdfaf0;
        color: #7a281e;
    }.btn-burgundy {
        background: #7a281e;
        color: #fdfaf0;
        padding: 12px 35px;
        border-radius: 50px;
        text-decoration: none;
        font-family: 'Courier Prime', monospace;
        font-size: 0.75rem;
        transition: 0.3s ease;
    }.btn-burgundy:hover {
        background: #5d1c14;
        color: #fff;
    }
    /* Responsive Logic */
    @media (max-width: 767px) {
        .info-box { min-height: 400px; }
        .order-md-3 { order: 3 !important; }
        .order-md-4 { order: 4 !important; }
        .section-title { font-size: 1.8rem; }
    }
</style>
@endpush