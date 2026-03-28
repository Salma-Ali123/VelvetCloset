@extends('layouts.app')

@section('headTitle' , 'About Us')

@section('content')
    <header class="about-header">
        <div class="header-overlay d-flex align-items-center justify-content-center text-center">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        
                        <h1 class="display-quote mb-4">
                            The Art  <span class="italic-serif">of</span>  Elegance<br>
                        </h1>

                        <div class="rating-stars mb-4">
                            ★★★★★
                        </div>

                        <p class="header-subtext mb-2">
                           "Timeless pieces, thoughtfully designed for the modern woman"
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="about-hero">
        <div class="container">
            <h1 class="hero-title">Join <span class="italic-serif">Our </span> Journey</h1>
            <p class="hero-sub">Whether you're dressing for a boardroom, a brunch date, or a quiet night in, we're here to help you look and feel your best.</p>
            <p class="hero-sub">Welcome to Velvet Closet. We're so glad you're here.</p>
            <div class="mt-4">
                <img src="{{asset('images/cd.png')}}" style="width: 80px; transform: rotate(-15deg); margin-right: 50px;">
                <img src="{{asset('images/cd.png')}}" style="width: 80px; transform: rotate(15deg);">
            </div>
        </div>
    </section>

    <section class="coach-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="polaroid-stack">
                        <div class="polaroid-main">
                            <img src="{{ asset('images/about1.jfif') }}" class="img-fluid" alt="Main Coach">
                        </div>
                        <div class="film-strip">
                            <div class="film-frame"><img src="{{asset('images/about2.jpg')}}" class="w-100"></div>
                            <div class="film-frame"><img src="{{ asset('images/about3.jfif') }}" class="w-100"></div>
                            <div class="film-frame"><img src="{{asset('images/about4.jpg')}}" class="w-100"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5 mt-5 mt-lg-0">
                    <h2 class="hero-title mb-4">Our <span class="italic-serif">Story</span></h2>
                    <p class="intro-bold">Velvet Closet was born from a simple yet powerful belief: every woman deserves to feel confident, elegant, and effortlessly beautiful in what she wears.</p>
                        
                    <p>It all started when our founder, Olivia Chen, found herself frustrated with the fashion industry's lack of options for women who wanted both style and comfort. She knew there had to be a better way – clothing that didn't force you to choose between looking good and feeling good.</p>
                        
                    <p class="highlight-text">
                        After years of working in luxury fashion and witnessing firsthand how women struggled to find pieces that truly fit their lifestyle, Olivia decided to create her own solution. She dreamed of a brand that would celebrate the modern woman – ambitious, multifaceted, and unapologetically herself.
                    </p>

                    <p>And so, Velvet Closet was born.</p>

                    <p class="highlight-text">
                        Today, we're more than just a clothing brand. We're a community of women who believe that fashion should be an extension of who you are – bold, beautiful, and beautifully complex. Every piece in our collection is thoughtfully designed to transition seamlessly from your morning coffee to your evening soirée, from power meetings to quiet weekends.

                    </p>
                    <a href="{{ route('contact') }}" class="btn px-5 py-2 mt-3" style="background: var(--taupe); color: white; border-radius: 50px; font-family: 'Courier Prime';">MEET ME</a>
                </div>
            </div>
        </div>
    </section>

    <section class="podcast-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 text-white mb-5 mb-lg-0">
                    <h2 class="mb-4" style="font-size: 2.5rem;">Our Philosophy</h2>
                    <p style="font-family: 'Courier Prime'; opacity: 0.8;">At Velvet Closet, we believe that true style isn't about following trends – it's about discovering what makes you feel unstoppable.</p>
                    <p style="font-family: 'Courier Prime'; opacity: 0.8;">We design for the woman who knows her worth. The woman who walks into a room and commands attention without saying a word. The woman who understands that confidence isn't about what you wear, but how you wear it.</p>
                </div>
                <div class="col-lg-5 text-center">
                    <img src="{{asset('images/about5.jpg')}}" class="img-fluid" style="max-height: 400px;">
                </div>
            </div>

            <div class="trending-card mt-5">
                <h5 class="mb-4" style="font-family: 'Courier Prime'; letter-spacing: 2px;">Our collections are built on three core principles:</h5>
                <a href="#" class="episode-item">
                    <img src="{{asset('images/testimonial1.jpg')}}" class="episode-img">
                    <div>
                        <small>Timeless Design</small>
                        <div class="fw-bold">We reject the fast-fashion mentality. Every piece in our collection is created to transcend seasons and trends, becoming a staple in your wardrobe for years to come.</div>
                    </div>
                    <span class="ms-auto">→</span>
                </a>
                <a href="#" class="episode-item">
                    <img src="{{asset('images/testimonial2.jpg')}}" class="episode-img">
                    <div>
                        <small>Uncompromising Quality</small>
                        <div class="fw-bold">From the fabrics we select to the stitches we perfect, quality is woven into every detail. We believe you deserve clothing that feels as luxurious as it looks.</div>
                    </div>
                    <span class="ms-auto">→</span>
                </a>
                <a href="#" class="episode-item">
                    <img src="{{asset('images/testimonial2.jpg')}}" class="episode-img">
                    <div>
                        <small>Effortless Versatility</small>
                        <div class="fw-bold">Life doesn't fit into neat categories, and neither should your wardrobe. Our pieces are designed to move with you – from desk to dinner, from weekday to weekend, from real life to everything in between.</div>
                    </div>
                    <span class="ms-auto">→</span>
                </a>
            </div>        
        </div>
    </section>

    <section class="press-bar">
        <div class="container d-flex flex-wrap justify-content-center align-items-center gap-5">
            <span style="font-family: 'Courier Prime'; font-size: 0.8rem;">Featured in</span>
            <div class="brand-logo">FORBES</div>
            <div class="brand-logo" style="font-family: serif;">VOGUE</div>
            <div class="brand-logo">BAZAAR</div>
            <div class="brand-logo" style="font-family: serif;">Guardian</div>
        </div>
    </section>
    
@endsection

@push('styles')
    <style>
        /* Hero Section Setup */
        .about-header {
            position: relative;
            min-height: 90vh;
            /* Replace with your actual uploaded image URL */
            background: url('{{asset('images/about2.jpg')}}') no-repeat center center;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* Darkening the background slightly to make white text pop */
        .header-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4); /* 40% darkness overlay */
            padding: 20px;
        }
        /* Typography */
        .display-quote {
            font-family: 'Playfair Display', serif;
            color: #fdfaf0;
            font-size: 3.5rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            line-height: 1.2;
        }.italic-serif {
            font-style: italic;
            text-transform: lowercase;
        }.rating-stars {
            color: #fdfaf0;
            font-size: 0.9rem;
            letter-spacing: 5px;
        }.header-subtext {
            font-family: 'Courier Prime', monospace;
            color: #fdfaf0;
            font-size: 1rem;
            line-height: 1.6;
            opacity: 0.9;
        }.client-signature {
            font-family: 'Courier Prime', monospace;
            color: #fdfaf0;
            font-size: 0.9rem;
            margin-top: 10px;
            font-weight: bold;
        }
        /* Mobile Responsive Tweak */
        @media (max-width: 768px) {
            .display-quote {
                font-size: 2rem;
            }
            .about-header {
                min-height: 60vh;
            }
            .header-subtext {
                font-size: 0.9rem;
            }
        }
        :root {
            --cream: #fdfaf0;
            --burgundy: #7a281e;
            --taupe: #b5a48b;
            --dark-text: #4e342e;
        }
        /* Hero Section */
        .about-hero {
            padding: 100px 0;
            position: relative;
            text-align: center;
            background-color: var(--cream);
            font-family: 'Playfair Display', serif;
            color: var(--dark-text);
            overflow-x: hidden;
        }.hero-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }.hero-sub {
            font-family: 'Courier Prime', monospace;
            max-width: 600px;
            margin: 0 auto;
            font-size: 0.9rem;
        }
        /* Meet Your Coach Section */
        .coach-section {
            background-color: var(--burgundy);
            color: var(--cream);
            padding: 120px 0;
        }.polaroid-stack {
            position: relative;
            min-height: 500px;
        }.polaroid-main {
            background: white;
            padding: 15px 15px 60px 15px;
            width: 80%;
            transform: rotate(-5deg);
            box-shadow: 10px 10px 30px rgba(0,0,0,0.3);
            position: relative;
            z-index: 2;
        }.film-strip {
            position: absolute;
            right: 0;
            top: 10%;
            width: 140px;
            background: white;
            padding: 10px;
            transform: rotate(10deg);
            z-index: 3;
            box-shadow: 5px 5px 15px rgba(0,0,0,0.2);
        }.film-frame {
            background: #000;
            margin-bottom: 8px;
            border: 1px solid #333;
        }
        /* Podcast / Trending Section */
        .podcast-section {
            background-color: var(--burgundy);
            padding-bottom: 80px;
        }.trending-card {
            background-color: var(--taupe);
            border-radius: 8px;
            padding: 40px;
            color: var(--cream);
        }.episode-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid rgba(253, 250, 240, 0.3);
            text-decoration: none;
            color: inherit;
        }.episode-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            margin-right: 20px;
        }
        /* Press Bar */
        .press-bar {
            background: white;
            padding: 30px 0;
            border-bottom: 1px solid #eee;
        }.brand-logo {
            font-weight: bold;
            letter-spacing: 3px;
            opacity: 0.7;
            font-size: 1.1rem;
        }.italic-serif { 
            font-style: italic; 
            text-transform: lowercase; 
        }
    </style>
@endpush