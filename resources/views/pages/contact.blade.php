@extends('layouts.app')

@section('title', 'Contact Us - BRP International | Agricultural Export Company')

@section('styles')
    <style>
        /* ===== PAGE HEADER ===== */
        .page-header {
            background: linear-gradient(rgba(27, 42, 74, 0.88), rgba(27, 42, 74, 0.93)),
                url('https://images.unsplash.com/photo-1552664730-d307ca884978?w=1600&q=80') center/cover no-repeat;
            padding: 80px 0 60px;
            color: #fff;
        }

        .page-header h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .page-header .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0;
            font-size: 0.9rem;
        }

        .page-header .breadcrumb-item a {
            color: var(--brp-orange);
            text-decoration: none;
        }

        .page-header .breadcrumb-item.active,
        .page-header .breadcrumb-item+.breadcrumb-item::before {
            color: #CBD5E1;
        }

        /* ===== CONTACT SECTION ===== */
        .contact-section {
            padding: 80px 0;
        }

        .contact-title {
            font-size: 2.2rem;
            font-weight: 900;
            color: var(--brp-blue);
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .contact-title .highlight {
            color: var(--brp-orange);
        }

        .section-intro {
            font-size: 1.05rem;
            color: #6B7280;
            margin-bottom: 40px;
            max-width: 600px;
        }

        /* ===== FORM STYLING ===== */
        .form-label {
            font-weight: 600;
            color: var(--brp-blue);
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--brp-orange);
            box-shadow: 0 0 0 3px rgba(232, 122, 30, 0.1);
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .form-control.is-invalid {
            border-color: #dc2626;
        }

        .form-control.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        .invalid-feedback {
            display: block;
            color: #dc2626;
            font-size: 0.85rem;
            margin-top: 4px;
            font-weight: 500;
        }

        .valid-feedback {
            display: block;
            color: #16a34a;
            font-size: 0.85rem;
            margin-top: 4px;
            font-weight: 500;
        }

        /* ===== BUTTON STYLING ===== */
        .btn-submit {
            background: linear-gradient(135deg, var(--brp-orange) 0%, #d97706 100%);
            color: #fff;
            border: none;
            padding: 14px 40px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(232, 122, 30, 0.3);
            color: #fff;
            text-decoration: none;
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* ===== CONTACT INFO CARD ===== */
        .contact-info-card {
            background: linear-gradient(135deg, var(--brp-blue) 0%, var(--brp-blue-light) 100%);
            border-radius: 12px;
            padding: 40px;
            color: #fff;
            box-shadow: 0 20px 40px rgba(27, 42, 74, 0.1);
        }

        .contact-info-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .contact-info-card>p {
            color: #CBD5E1;
            margin-bottom: 30px;
        }

        .info-item {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            align-items: flex-start;
        }

        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .info-icon {
            width: 48px;
            height: 48px;
            background: rgba(232, 122, 30, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.3rem;
            color: var(--brp-orange);
        }

        .info-content h6 {
            font-size: 1rem;
            font-weight: 700;
            margin: 0 0 4px 0;
            color: #fff;
        }

        .info-content p {
            color: #CBD5E1;
            margin: 0;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .info-content a {
            color: var(--brp-orange);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .info-content a:hover {
            color: #fff;
        }

        /* ===== WHATSAPP BUTTON ===== */
        .whatsapp-button {
            background: #25D366;
            color: #fff;
            padding: 14px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            margin-top: 20px;
            border: 2px solid #25D366;
        }

        .whatsapp-button:hover {
            background: transparent;
            color: #25D366;
            text-decoration: none;
        }

        /* ===== MAP SECTION ===== */
        .map-section {
            margin-top: 80px;
            padding-top: 80px;
            border-top: 2px solid #e5e7eb;
        }

        .map-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--brp-blue);
            margin-bottom: 30px;
            text-align: center;
        }

        .map-container {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            height: 500px;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* ===== ALERT STYLING ===== */
        .alert-success {
            background: #ecfdf5;
            border: 2px solid #10b981;
            color: #065f46;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 24px;
            font-weight: 500;
        }

        .alert-error {
            background: #fef2f2;
            border: 2px solid #dc2626;
            color: #7f1d1d;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 24px;
            font-weight: 500;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .page-header {
                padding: 60px 0;
            }

            .page-header h1 {
                font-size: 1.8rem;
            }

            .contact-title {
                font-size: 1.8rem;
            }

            .contact-section {
                padding: 60px 0;
            }

            .contact-info-card {
                padding: 30px;
                margin-top: 40px;
            }

            .map-container {
                height: 300px;
            }

            .map-section {
                margin-top: 60px;
                padding-top: 60px;
            }
        }
    </style>
@endsection

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1>Contact Us</h1>
                    <p style="color: #CBD5E1; font-size: 1rem; max-width: 480px; margin: 0;">
                        Get in touch with BRP International. We're here to help with your agricultural export needs.
                    </p>
                </div>
                <div class="col-lg-5 mt-4 mt-lg-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                            <li class="breadcrumb-item active">Contact</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== CONTACT CONTENT ===== --}}
    <section class="contact-section">
        <div class="container">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Alert --}}
            @if($errors->any())
                <div class="alert alert-error mb-4">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    Please fix the errors below and try again.
                </div>
            @endif

            <div class="row g-5">

                {{-- Contact Form --}}
                <div class="col-lg-7">
                    <h2 class="contact-title">Get In <span class="highlight">Touch</span></h2>
                    <p class="section-intro">
                        Have questions about our agricultural products or export services? Fill out the form below and our
                        team will respond within 24 hours.
                    </p>

                    <form action="{{ route('contact.store') }}" method="POST" novalidate>
                        @csrf

                        {{-- Name Field --}}
                        <div class="mb-4">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" placeholder="Your full name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email Field --}}
                        <div class="mb-4">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                name="email" placeholder="your.email@company.com" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Phone Field --}}
                        <div class="mb-4">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone"
                                name="phone" placeholder="+91-XXXXX-XXXXX" value="{{ old('phone') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Message Field --}}
                        <div class="mb-4">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control @error('message') is-invalid @enderror" id="message"
                                name="message" rows="6" placeholder="Tell us about your inquiry..."
                                required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <div class="d-flex gap-3 align-items-center mt-5">
                            <button type="submit" class="btn-submit">
                                <i class="bi bi-send-fill"></i>
                                Send Message
                            </button>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                                <strong>*Required fields</strong>
                            </p>
                        </div>
                    </form>
                </div>

                {{-- Contact Information & WhatsApp --}}
                <div class="col-lg-5">
                    <div class="contact-info-card">
                        <h3>Contact Information</h3>
                        <p>We're here to help. Reach out through any of these channels.</p>

                        {{-- Address --}}
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div class="info-content">
                                <h6>Office Address</h6>
                                <p>BRP International<br>Agricultural Export Hub<br>India</p>
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div class="info-content">
                                <h6>Phone</h6>
                                <p><a href="tel:+919876543210">+91-80580-01915</a></p>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div class="info-content">
                                <h6>Email</h6>
                                <p><a href="mailto:export@brpinternationals.com">export@brpinternationals.com</a></p>
                            </div>
                        </div>

                        {{-- Business Hours --}}
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <div class="info-content">
                                <h6>Business Hours</h6>
                                <p>Monday - Saturday<br>9:00 AM - 6:00 PM IST<br><br>Sunday: Closed</p>
                            </div>
                        </div>

                        {{-- WhatsApp Button --}}
                        <a href="https://wa.me/919876543210?text=Hi%20BRP%20International%2C%20I%20would%20like%20to%20inquire%20about%20your%20products"
                            target="_blank" class="whatsapp-button">
                            <i class="bi bi-whatsapp"></i>
                            Chat on WhatsApp
                        </a>
                    </div>
                </div>

            </div>

            {{-- Map Section --}}
            <div class="map-section">
                <h2 class="map-title">Find Us On The Map</h2>
                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3681.225434213879!2d88.36127!3d22.5726!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a0276c5d9a5a5a5%3A0x5a5a5a5a5a5a5a5a!2sKolkata%2C%20West%20Bengal%2C%20India!5e0!3m2!1sen!2sin!4v1642262540000"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

        </div>
    </section>

@endsection