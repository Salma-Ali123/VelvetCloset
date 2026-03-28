@extends('layouts.app')

@section('headTitle' , 'Contact Us')

@section('content')

    <header class="contact-header">
        <div class="header-overlay d-flex align-items-center justify-content-center text-center">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        
                        <h1 class="display-quote mb-4">
                            Contact  <span class="italic-serif">Us</span> 
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="contact-section py-5">
        <div class="container py-lg-5">
            <div class="row align-items-center justify-content-center">
                
                <div class="col-lg-5 position-relative mb-5 mb-lg-0">
                    <div class="polaroid-contact">
                        <img src="{{ asset('images/contact.jfif') }}" alt="Contact Portrait" class="img-fluid">
                        <div class="tape-contact"></div>
                        <div class="paper-fold"></div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="contact-box p-4 p-md-5">
                        <h2 class="contact-title mb-4">GET IN <span class="italic-serif">touch</span></h2>
                        
                        <!-- Success Message -->
                        @if(session('success'))
                            <div class="alert alert-success mb-4" style="background: rgba(180, 167, 110, 0.2); border-left: 4px solid #b5a48b; color: #fdfaf0; padding: 12px 20px; border-radius: 8px;">
                                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            </div>
                        @endif
                        
                        <!-- Error Messages -->
                        @if($errors->any())
                            <div class="alert alert-danger mb-4" style="background: rgba(248, 215, 218, 0.2); border-left: 4px solid #f8d7da; color: #fdfaf0; padding: 12px 20px; border-radius: 8px;">
                                <i class="fas fa-exclamation-circle me-2"></i> Please fix the following errors:
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <!-- Contact Form -->
                        <form action="{{ route('contact.store') }}" method="POST" id="contactForm">
                            @csrf
                            
                            <div class="mb-3">
                                <input type="text" 
                                    name="name" 
                                    class="form-control bg-transparent text-white border-white-50" 
                                    style="background: rgba(253, 250, 240, 0.1) !important; border: 1px solid rgba(253, 250, 240, 0.3); border-radius: 8px; padding: 12px; color: white;"
                                    placeholder="Your Name *"
                                    value="{{ old('name') }}"
                                    required>
                            </div>
                            
                            <div class="mb-3">
                                <input type="email" 
                                    name="email" 
                                    class="form-control bg-transparent text-white border-white-50" 
                                    style="background: rgba(253, 250, 240, 0.1) !important; border: 1px solid rgba(253, 250, 240, 0.3); border-radius: 8px; padding: 12px; color: white;"
                                    placeholder="Email Address *"
                                    value="{{ old('email') }}"
                                    required>
                            </div>
                            
                            <div class="mb-4">
                                <textarea name="message" 
                                        rows="4" 
                                        class="form-control bg-transparent text-white border-white-50" 
                                        style="background: rgba(253, 250, 240, 0.1) !important; border: 1px solid rgba(253, 250, 240, 0.3); border-radius: 8px; padding: 12px; color: white;"
                                        placeholder="Your Message *"
                                        required>{{ old('message') }}</textarea>
                            </div>
                            
                            <button type="submit" 
                                    style="background: #b5a48b; color: #7a281e; border: none; padding: 12px 30px; border-radius: 40px; font-weight: 600; width: 100%; transition: all 0.3s;">
                                Send Message <i class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </form>
                        
                        <div class="accordion accordion-flush mt-5" id="contactAccordion">
                            
                            <div class="accordion-item bg-transparent border-top-0 border-start-0 border-end-0 border-bottom">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                        01. EMAIL INQUIRIES
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#contactAccordion">
                                    <div class="accordion-body">
                                        <p>For brand partnerships and coaching: <strong>hello@yourbrand.com</strong></p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item bg-transparent border-top-0 border-start-0 border-end-0 border-bottom">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                        02. SOCIAL MEDIA
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#contactAccordion">
                                    <div class="accordion-body">
                                        <p>Find me on Instagram or LinkedIn: <strong>@YourHandle</strong></p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-header border-bottom py-3">
                                <a href="#" class="nav-link-custom">03. OFFICE HOURS (MON-FRI)</a>
                            </div>

                            <div class="accordion-header py-3">
                                <a href="#" class="nav-link-custom">04. BOOK A DISCOVERY CALL</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <style>
        .contact-section {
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
        }  
        /* Form Styles */
        .form-control:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(181, 164, 139, 0.5);
            background: rgba(253, 250, 240, 0.2) !important;
        }.form-control::placeholder {
            color: rgba(253, 250, 240, 0.6);
        }button[type="submit"]:hover {
            background: #fdfaf0 !important;
            transform: translateY(-2px);
        }.contact-header {
            position: relative;
            min-height: 90vh;
            background: url('{{asset('images/contact-bg.jpg')}}') no-repeat center center;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
        }.header-overlay {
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
        @media (max-width: 768px) {
            .display-quote {
                font-size: 2rem;
            }
            .contact-header {
                min-height: 60vh;
            }
            .header-subtext {
                font-size: 0.9rem;
            }
        }
    </style>

    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            let alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 300);
            });
        }, 5000);
    </script>
@endsection