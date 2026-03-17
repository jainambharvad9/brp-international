@extends('layouts.app')

@section('title', 'BRP International - Premium Agricultural Export Company')

@section('styles')
    /* ===== HERO ===== */
    .hero-section {
    position: relative;
    background: linear-gradient(rgba(27, 42, 74, 0.82), rgba(27, 42, 74, 0.88)),
    url('https://images.unsplash.com/photo-1574943320219-553eb213f72d?w=1600&q=80') center/cover no-repeat;
    min-height: 600px;
    display: flex;
    align-items: center;
    color: #fff;
    }

    .hero-section h1 {
    font-size: 3.2rem;
    font-weight: 700;
    line-height: 1.2;
    }

    .hero-badge {
    display: inline-block;
    background: rgba(232, 122, 30, 0.15);
    border: 1px solid rgba(232, 122, 30, 0.4);
    color: var(--brp-orange);
    padding: 6px 18px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 500;
    margin-bottom: 20px;
    letter-spacing: 1px;
    text-transform: uppercase;
    }

    .hero-stat {
    text-align: center;
    padding: 0 15px;
    }

    .hero-stat h3 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--brp-orange);
    margin-bottom: 0;
    }

    .hero-stat p {
    font-size: 0.85rem;
    color: #CBD5E1;
    margin-bottom: 0;
    }

    /* ===== SECTION HEADERS ===== */
    .section-tag {
    display: inline-block;
    background: rgba(232, 122, 30, 0.1);
    color: var(--brp-orange);
    padding: 5px 16px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 12px;
    }

    .section-title {
    font-weight: 700;
    color: var(--brp-blue);
    font-size: 2rem;
    margin-bottom: 10px;
    }

    .section-title span {
    color: var(--brp-orange);
    }

    /* ===== ABOUT PREVIEW ===== */
    .about-preview {
    padding: 90px 0;
    }

    .about-feature {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 18px;
    }

    .about-feature-icon {
    width: 48px;
    height: 48px;
    background: rgba(232, 122, 30, 0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    }

    .about-feature-icon i {
    font-size: 1.3rem;
    color: var(--brp-orange);
    }

    /* ===== PRODUCT CATEGORIES ===== */
    .categories-section {
    padding: 90px 0;
    background: var(--brp-light-gray);
    }

    .category-card {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    min-height: 380px;
    display: flex;
    align-items: flex-end;
    background-size: cover;
    background-position: center;
    transition: transform 0.4s ease;
    }

    .category-card:hover {
    transform: translateY(-8px);
    }

    .category-card-overlay {
    background: linear-gradient(transparent 20%, rgba(27, 42, 74, 0.92) 70%);
    padding: 30px;
    width: 100%;
    color: #fff;
    }

    .category-card-overlay h3 {
    font-weight: 700;
    font-size: 1.5rem;
    margin-bottom: 8px;
    }

    .category-card-overlay p {
    color: #CBD5E1;
    font-size: 0.9rem;
    margin-bottom: 14px;
    }

    .category-card-overlay .badge-item {
    display: inline-block;
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.78rem;
    margin: 3px 2px;
    backdrop-filter: blur(4px);
    }

    /* ===== PRODUCTS GRID ===== */
    .products-section {
    padding: 90px 0;
    }

    .product-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.35s ease;
    height: 100%;
    }

    .product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.1) !important;
    }

    .product-img-wrap {
    width: 100%;
    height: 200px;
    overflow: hidden;
    background: var(--brp-light-gray);
    display: flex;
    align-items: center;
    justify-content: center;
    }

    .product-img-wrap img {
    height: 100%;
    width: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
    }

    .product-card:hover .product-img-wrap img {
    transform: scale(1.08);
    }

    .product-emoji {
    font-size: 4rem;
    line-height: 1;
    }

    /* ===== WHY CHOOSE US ===== */
    .why-section {
    padding: 90px 0;
    background: var(--brp-light-gray);
    }

    .why-card {
    border: none;
    border-radius: 16px;
    padding: 35px 28px;
    text-align: center;
    height: 100%;
    transition: all 0.35s ease;
    position: relative;
    overflow: hidden;
    }

    .why-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--brp-orange);
    transform: scaleX(0);
    transition: transform 0.35s ease;
    }

    .why-card:hover::before {
    transform: scaleX(1);
    }

    .why-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08) !important;
    }

    .why-icon {
    width: 70px;
    height: 70px;
    background: rgba(232, 122, 30, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    transition: all 0.35s ease;
    }

    .why-card:hover .why-icon {
    background: var(--brp-orange);
    }

    .why-icon i {
    font-size: 1.8rem;
    color: var(--brp-orange);
    transition: color 0.35s;
    }

    .why-card:hover .why-icon i {
    color: #fff;
    }

    /* ===== CERTIFICATES ===== */
    .certs-section {
    padding: 90px 0;
    }

    .cert-card {
    border: none;
    border-radius: 14px;
    padding: 28px 22px;
    text-align: center;
    height: 100%;
    transition: all 0.3s ease;
    border-bottom: 3px solid transparent;
    }

    .cert-card:hover {
    border-bottom-color: var(--brp-orange);
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08) !important;
    }

    .cert-icon-wrap {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--brp-orange), var(--brp-orange-dark));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    }

    .cert-icon-wrap i {
    font-size: 1.4rem;
    color: #fff;
    }

    /* ===== BLOG ===== */
    .blog-section {
    padding: 90px 0;
    background: var(--brp-light-gray);
    }

    .blog-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    height: 100%;
    transition: all 0.35s ease;
    }

    .blog-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.1) !important;
    }

    .blog-card-img {
    height: 200px;
    background: linear-gradient(135deg, var(--brp-blue), var(--brp-blue-light));
    display: flex;
    align-items: center;
    justify-content: center;
    }

    .blog-card-img i {
    font-size: 3.5rem;
    color: rgba(255, 255, 255, 0.15);
    }

    .blog-date {
    display: inline-block;
    background: rgba(232, 122, 30, 0.1);
    color: var(--brp-orange);
    padding: 3px 12px;
    border-radius: 50px;
    font-size: 0.78rem;
    font-weight: 500;
    }

    /* ===== CONTACT CTA ===== */
    .cta-section {
    position: relative;
    background: linear-gradient(135deg, var(--brp-blue) 0%, var(--brp-blue-light) 100%);
    padding: 80px 0;
    color: #fff;
    overflow: hidden;
    }

    .cta-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 500px;
    height: 500px;
    background: rgba(232, 122, 30, 0.08);
    border-radius: 50%;
    }

    .cta-section::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -10%;
    width: 350px;
    height: 350px;
    background: rgba(232, 122, 30, 0.06);
    border-radius: 50%;
    }

    /* ===== HERO CAROUSEL STYLES ===== */
    .hero-carousel-section {
    width: 100%;
    padding: 0;
    position: relative;
    }

    .carousel-slide-container {
    background: linear-gradient(135deg, #1B2A4A 0%, #243660 50%, #1A3A52 100%);
    position: relative;
    overflow: hidden;
    min-height: 85vh;
    }

    .carousel-slide-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background:
    radial-gradient(ellipse at 100% 0%, rgba(232, 122, 30, 0.08) 0%, transparent 50%),
    radial-gradient(ellipse at 0% 100%, rgba(232, 122, 30, 0.06) 0%, transparent 50%);
    z-index: 0;
    }

    .carousel-slide-container::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('https://images.unsplash.com/photo-1574943320219-553eb213f72d?w=1920&q=80') center/cover;
    opacity: 0.08;
    z-index: 0;
    }

    .carousel-inner {
    border-radius: 0;
    }

    .carousel-item {
    padding: 0;
    transition: opacity 0.8s ease-in-out !important;
    }

    .carousel-slide-content {
    padding: 60px 50px;
    color: #fff;
    animation: slideInLeft 0.9s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    justify-content: center;
    }

    .carousel-slide-image {
    padding: 60px 50px;
    animation: slideInRight 0.9s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    }

    @keyframes slideInLeft {
    from {
    opacity: 0;
    transform: translateX(-80px);
    }
    to {
    opacity: 1;
    transform: translateX(0);
    }
    }

    @keyframes slideInRight {
    from {
    opacity: 0;
    transform: translateX(80px);
    }
    to {
    opacity: 1;
    transform: translateX(0);
    }
    }

    @keyframes pulse-glow {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.8; }
    }

    .carousel-slide-title {
    font-size: 4rem;
    font-weight: 900;
    line-height: 1.15;
    margin-bottom: 24px;
    color: #fff;
    letter-spacing: -1.5px;
    text-shadow:
    0 2px 8px rgba(0, 0, 0, 0.3),
    0 8px 24px rgba(0, 0, 0, 0.15);
    }

    .carousel-slide-title::first-line {
    font-weight: 900;
    }

    .carousel-slide-desc {
    font-size: 1.15rem;
    line-height: 1.85;
    letter-spacing: 0.3px;
    color: #E0E7FF;
    margin-bottom: 28px;
    max-width: 580px;
    font-weight: 400;
    }

    .side-badge {
    display: inline-block;
    background: linear-gradient(135deg, rgba(232, 122, 30, 0.25) 0%, rgba(232, 122, 30, 0.15) 100%);
    color: #FFD89B;
    padding: 10px 22px;
    border-radius: 50px;
    font-size: 0.80rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 24px;
    border: 1.5px solid rgba(232, 122, 30, 0.4);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
    }

    .carousel-slide-content:hover .side-badge {
    background: linear-gradient(135deg, rgba(232, 122, 30, 0.35) 0%, rgba(232, 122, 30, 0.25) 100%);
    border-color: rgba(232, 122, 30, 0.6);
    }

    .product-quality-tag {
    display: inline-block;
    color: #CBD5E1;
    font-size: 0.9rem;
    letter-spacing: 0.5px;
    padding: 12px 0;
    border-top: 1.5px solid rgba(255, 255, 255, 0.15);
    margin-top: 24px;
    font-weight: 500;
    }

    .product-image-wrapper {
    position: relative;
    width: 100%;
    max-width: 450px;
    height: 450px;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.08) 0%, rgba(232, 122, 30, 0.05) 100%);
    border-radius: 28px;
    overflow: hidden;
    box-shadow:
    0 25px 80px rgba(0, 0, 0, 0.35),
    inset 0 1px 0 rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(20px);
    border: 1.5px solid rgba(255, 255, 255, 0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .carousel-item.active .product-image-wrapper {
    box-shadow:
    0 35px 100px rgba(0, 0, 0, 0.4),
    inset 0 1px 0 rgba(255, 255, 255, 0.25);
    transform: scale(0.98);
    }

    .carousel-product-img {
    width: auto;
    height: auto;
    max-width: 85%;
    max-height: 85%;
    object-fit: contain;
    transition: transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
    filter: drop-shadow(0 8px 24px rgba(0, 0, 0, 0.2));
    }

    .carousel-item.active .carousel-product-img {
    animation: heroZoom 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes heroZoom {
    from {
    transform: scale(0.85) rotateX(-10deg);
    opacity: 0;
    }
    to {
    transform: scale(1) rotateX(0deg);
    opacity: 1;
    }
    }

    .btn-carousel {
    padding: 14px 36px;
    border-radius: 50px;
    font-size: 1.05rem;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    border: 2px solid transparent;
    letter-spacing: 0.3px;
    position: relative;
    overflow: hidden;
    }

    .btn-carousel::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.1);
    transition: left 0.4s ease;
    z-index: -1;
    }

    .btn-carousel:hover::before {
    left: 100%;
    }

    .btn-carousel-primary {
    background: linear-gradient(135deg, var(--brp-orange) 0%, #d97706 100%);
    color: #fff;
    box-shadow: 0 8px 20px rgba(232, 122, 30, 0.25);
    }

    .btn-carousel-primary:hover {
    background: linear-gradient(135deg, #d97706 0%, #c45c00 100%);
    color: #fff;
    transform: translateY(-4px);
    box-shadow:
    0 16px 40px rgba(232, 122, 30, 0.45),
    inset 0 1px 0 rgba(255, 255, 255, 0.2);
    }

    .btn-carousel-secondary {
    background: transparent;
    color: #fff;
    border: 2px solid rgba(255, 255, 255, 0.7);
    }

    .btn-carousel-secondary:hover {
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    border-color: #fff;
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(255, 255, 255, 0.15);
    }

    /* Carousel Controls */
    .carousel-control-prev,
    .carousel-control-next {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, rgba(232, 122, 30, 0.85) 0%, rgba(232, 122, 30, 0.70) 100%) !important;
    border-radius: 50%;
    opacity: 1;
    top: 50%;
    transform: translateY(-50%);
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    border: 2px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 24px rgba(232, 122, 30, 0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    }

    .carousel-control-prev:hover,
    .carousel-control-next:hover {
    background: linear-gradient(135deg, var(--brp-orange) 0%, #e8a844 100%) !important;
    transform: translateY(-50%) scale(1.08);
    box-shadow:
    0 16px 48px rgba(232, 122, 30, 0.5),
    inset 0 1px 0 rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.4);
    }

    .carousel-arrow-icon {
    font-size: 1.4rem;
    color: #fff;
    font-weight: bold;
    }

    .carousel-control-prev {
    left: 40px;
    }

    .carousel-control-next {
    right: 40px;
    }

    /* Carousel Indicators */
    .carousel-indicators-custom {
    position: absolute;
    bottom: 40px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 14px;
    z-index: 10;
    }

    .carousel-indicators-custom button {
    width: 14px;
    height: 14px;
    background: rgba(255, 255, 255, 0.35);
    border: 2px solid rgba(255, 255, 255, 0.5);
    border-radius: 50%;
    padding: 0;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .carousel-indicators-custom button:hover {
    background: rgba(232, 122, 30, 0.6);
    border-color: var(--brp-orange);
    transform: scale(1.2);
    }

    .carousel-indicators-custom button.active {
    background: var(--brp-orange);
    border-color: #fff;
    width: 32px;
    border-radius: 8px;
    box-shadow: 0 6px 20px rgba(232, 122, 30, 0.4);
    }

    /* Mobile Responsiveness */
    @media (max-width: 992px) {
    .carousel-slide-title {
    font-size: 3rem;
    margin-bottom: 18px;
    }

    .carousel-slide-desc {
    font-size: 1.05rem;
    margin-bottom: 24px;
    }

    .product-image-wrapper {
    max-width: 380px;
    height: 380px;
    }

    .carousel-slide-content {
    padding: 50px 40px;
    }

    .carousel-slide-image {
    padding: 50px 40px;
    }
    }

    @media (max-width: 768px) {
    .carousel-slide-container {
    min-height: auto;
    }

    .carousel-slide-title {
    font-size: 2.2rem;
    margin-bottom: 16px;
    letter-spacing: -0.5px;
    }

    .carousel-slide-desc {
    font-size: 0.95rem;
    margin-bottom: 20px;
    line-height: 1.7;
    }

    .carousel-slide-content {
    text-align: center;
    padding: 40px 20px;
    }

    .carousel-slide-image {
    padding: 30px 20px;
    margin-top: 20px;
    }

    .product-image-wrapper {
    max-width: 300px;
    height: 300px;
    border-radius: 20px;
    }

    .carousel-control-prev,
    .carousel-control-next {
    width: 44px;
    height: 44px;
    }

    .carousel-control-prev {
    left: 12px;
    }

    .carousel-control-next {
    right: 12px;
    }

    .carousel-arrow-icon {
    font-size: 1.1rem;
    }

    .carousel-indicators-custom {
    bottom: 25px;
    gap: 10px;
    }

    .carousel-indicators-custom button {
    width: 12px;
    height: 12px;
    }

    .carousel-indicators-custom button.active {
    width: 28px;
    border-radius: 6px;
    }

    .btn-carousel {
    padding: 12px 28px;
    font-size: 0.95rem;
    gap: 8px;
    }

    .side-badge {
    padding: 8px 18px;
    font-size: 0.75rem;
    margin-bottom: 16px;
    }
    }
@endsection

@section('content')

    <!-- ===== 1. HERO CAROUSEL SLIDER ===== -->
    <section class="hero-carousel-section">
        <div id="productCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

            <!-- Carousel Inner -->
            <div class="carousel-inner">

                <!-- Slide 1: Green Chilly -->
                <div class="carousel-item active">
                    <div class="carousel-slide-container">
                        <div class="container">
                            <div class="row align-items-center min-vh-100 position-relative z-1">
                                <!-- Left Content -->
                                <div class="col-lg-6 col-md-12 carousel-slide-content">
                                    <span class="side-badge"><i class="bi bi-leaf me-2"></i>Green Vegetables</span>
                                    <h1 class="carousel-slide-title">Green Chilly</h1>
                                    <p class="carousel-slide-desc">Fresh, pungent green chillies packed with natural heat
                                        and flavour. Sourced from certified farms across India and ideal for culinary and
                                        export use worldwide.</p>
                                    <p class="product-quality-tag"><i class="bi bi-patch-check-fill me-2"></i>FSSAI
                                        Certified | Export Ready | Quality Assured</p>
                                    <div class="d-flex flex-wrap gap-3 mt-4">
                                        <a href="{{ url('/products/green-chilly') }}"
                                            class="btn-carousel btn-carousel-primary">
                                            <i class="bi bi-box-seam me-2"></i>View Products
                                        </a>
                                        <a href="{{ url('/contact') }}" class="btn-carousel btn-carousel-secondary">
                                            <i class="bi bi-chat-dots me-2"></i>Contact Us
                                        </a>
                                    </div>
                                </div>
                                <!-- Right Image -->
                                <div
                                    class="col-lg-6 col-md-12 d-none d-lg-flex justify-content-center carousel-slide-image">
                                    <div class="product-image-wrapper">
                                        <img src="{{ asset('images/2.png') }}" alt="Green Chilly"
                                            class="carousel-product-img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2: Tomato -->
                <div class="carousel-item">
                    <div class="carousel-slide-container">
                        <div class="container">
                            <div class="row align-items-center min-vh-100 position-relative z-1">
                                <div class="col-lg-6 col-md-12 carousel-slide-content">
                                    <span class="side-badge"><i class="bi bi-leaf me-2"></i>Green Vegetables</span>
                                    <h1 class="carousel-slide-title">Tomato</h1>
                                    <p class="carousel-slide-desc">Bright red, juicy tomatoes vine-ripened for maximum
                                        flavor. Perfect for salads, curries, sauces, and food processing. Packed with
                                        lycopene and vitamins.</p>
                                    <p class="product-quality-tag"><i class="bi bi-patch-check-fill me-2"></i>FSSAI
                                        Certified | Export Ready | Quality Assured</p>
                                    <div class="d-flex flex-wrap gap-3 mt-4">
                                        <a href="{{ url('/products/tomato') }}" class="btn-carousel btn-carousel-primary">
                                            <i class="bi bi-box-seam me-2"></i>View Products
                                        </a>
                                        <a href="{{ url('/contact') }}" class="btn-carousel btn-carousel-secondary">
                                            <i class="bi bi-chat-dots me-2"></i>Contact Us
                                        </a>
                                    </div>
                                </div>
                                <div
                                    class="col-lg-6 col-md-12 d-none d-lg-flex justify-content-center carousel-slide-image">
                                    <div class="product-image-wrapper">
                                        <img src="{{ asset('images/Tomato-3.jpg') }}" alt="Tomato"
                                            class="carousel-product-img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3: Onion -->
                <div class="carousel-item">
                    <div class="carousel-slide-container">
                        <div class="container">
                            <div class="row align-items-center min-vh-100 position-relative z-1">
                                <div class="col-lg-6 col-md-12 carousel-slide-content">
                                    <span class="side-badge"><i class="bi bi-leaf me-2"></i>Green Vegetables</span>
                                    <h1 class="carousel-slide-title">Onion</h1>
                                    <p class="carousel-slide-desc">Premium quality Indian onions with strong aroma and long
                                        shelf life. Widely demanded in global markets for culinary and food processing
                                        applications.</p>
                                    <p class="product-quality-tag"><i class="bi bi-patch-check-fill me-2"></i>FSSAI
                                        Certified | Export Ready | Quality Assured</p>
                                    <div class="d-flex flex-wrap gap-3 mt-4">
                                        <a href="{{ url('/products/onion') }}" class="btn-carousel btn-carousel-primary">
                                            <i class="bi bi-box-seam me-2"></i>View Products
                                        </a>
                                        <a href="{{ url('/contact') }}" class="btn-carousel btn-carousel-secondary">
                                            <i class="bi bi-chat-dots me-2"></i>Contact Us
                                        </a>
                                    </div>
                                </div>
                                <div
                                    class="col-lg-6 col-md-12 d-none d-lg-flex justify-content-center carousel-slide-image">
                                    <div class="product-image-wrapper">
                                        <img src="{{ asset('images/4.png') }}" alt="Onion"
                                            class="carousel-product-img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 4: Potato -->
                <div class="carousel-item">
                    <div class="carousel-slide-container">
                        <div class="container">
                            <div class="row align-items-center min-vh-100 position-relative z-1">
                                <div class="col-lg-6 col-md-12 carousel-slide-content">
                                    <span class="side-badge"><i class="bi bi-leaf me-2"></i>Green Vegetables</span>
                                    <h1 class="carousel-slide-title">Potato</h1>
                                    <p class="carousel-slide-desc">Firm, starchy potatoes sourced from top Indian farms.
                                        Perfect for processing, retail distribution, and food service with excellent storage
                                        properties.</p>
                                    <p class="product-quality-tag"><i class="bi bi-patch-check-fill me-2"></i>FSSAI
                                        Certified | Export Ready | Quality Assured</p>
                                    <div class="d-flex flex-wrap gap-3 mt-4">
                                        <a href="{{ url('/products/potato') }}" class="btn-carousel btn-carousel-primary">
                                            <i class="bi bi-box-seam me-2"></i>View Products
                                        </a>
                                        <a href="{{ url('/contact') }}" class="btn-carousel btn-carousel-secondary">
                                            <i class="bi bi-chat-dots me-2"></i>Contact Us
                                        </a>
                                    </div>
                                </div>
                                <div
                                    class="col-lg-6 col-md-12 d-none d-lg-flex justify-content-center carousel-slide-image">
                                    <div class="product-image-wrapper">
                                        <img src="{{ asset('images/5.png') }}" alt="Potato"
                                            class="carousel-product-img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 5: Banana -->
                <div class="carousel-item">
                    <div class="carousel-slide-container">
                        <div class="container">
                            <div class="row align-items-center min-vh-100 position-relative z-1">
                                <div class="col-lg-6 col-md-12 carousel-slide-content">
                                    <span class="side-badge"><i class="bi bi-leaf me-2"></i>Green Vegetables</span>
                                    <h1 class="carousel-slide-title">Banana</h1>
                                    <p class="carousel-slide-desc">Sweet, tropical bananas grown in rich Indian soil and
                                        naturally ripened with consistent sizing. Perfect for fresh consumption and food
                                        processing worldwide.</p>
                                    <p class="product-quality-tag"><i class="bi bi-patch-check-fill me-2"></i>FSSAI
                                        Certified | Export Ready | Quality Assured</p>
                                    <div class="d-flex flex-wrap gap-3 mt-4">
                                        <a href="{{ url('/products/banana') }}" class="btn-carousel btn-carousel-primary">
                                            <i class="bi bi-box-seam me-2"></i>View Products
                                        </a>
                                        <a href="{{ url('/contact') }}" class="btn-carousel btn-carousel-secondary">
                                            <i class="bi bi-chat-dots me-2"></i>Contact Us
                                        </a>
                                    </div>
                                </div>
                                <div
                                    class="col-lg-6 col-md-12 d-none d-lg-flex justify-content-center carousel-slide-image">
                                    <div class="product-image-wrapper">
                                        <img src="{{ asset('images/1.png') }}" alt="Banana"
                                            class="carousel-product-img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 6: Drumstick -->
                <div class="carousel-item">
                    <div class="carousel-slide-container">
                        <div class="container">
                            <div class="row align-items-center min-vh-100 position-relative z-1">
                                <div class="col-lg-6 col-md-12 carousel-slide-content">
                                    <span class="side-badge"><i class="bi bi-leaf me-2"></i>Green Vegetables</span>
                                    <h1 class="carousel-slide-title">Drumstick</h1>
                                    <p class="carousel-slide-desc">Tender Moringa drumsticks rich in nutrients and minerals.
                                        Sought after for culinary and nutraceutical applications. Traditional superfood
                                        ingredient with high protein content.</p>
                                    <p class="product-quality-tag"><i class="bi bi-patch-check-fill me-2"></i>FSSAI
                                        Certified | Export Ready | Quality Assured</p>
                                    <div class="d-flex flex-wrap gap-3 mt-4">
                                        <a href="{{ url('/products/drumstick') }}"
                                            class="btn-carousel btn-carousel-primary">
                                            <i class="bi bi-box-seam me-2"></i>View Products
                                        </a>
                                        <a href="{{ url('/contact') }}" class="btn-carousel btn-carousel-secondary">
                                            <i class="bi bi-chat-dots me-2"></i>Contact Us
                                        </a>
                                    </div>
                                </div>
                                <div
                                    class="col-lg-6 col-md-12 d-none d-lg-flex justify-content-center carousel-slide-image">
                                    <div class="product-image-wrapper">
                                        <img src="{{ asset('images/3.png') }}" alt="Drumstick"
                                            class="carousel-product-img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 7: Makhana -->
                <div class="carousel-item">
                    <div class="carousel-slide-container">
                        <div class="container">
                            <div class="row align-items-center min-vh-100 position-relative z-1">
                                <div class="col-lg-6 col-md-12 carousel-slide-content">
                                    <span class="side-badge"
                                        style="background: rgba(99, 102, 241, 0.15); color: #6366F1;"><i
                                            class="bi bi-crown me-2"></i>Superfood</span>
                                    <h1 class="carousel-slide-title">Makhana<br><small style="font-size: 0.6em;">(Fox
                                            Nuts)</small></h1>
                                    <p class="carousel-slide-desc">Large, snow-white Makhana pops of the finest grade
                                        sourced from Bihar's wetlands. Naturally gluten-free, vegan, and nutrient-dense.
                                        Perfect for healthy snacking worldwide.</p>
                                    <p class="product-quality-tag"><i class="bi bi-patch-check-fill me-2"></i>Organic |
                                        APEDA Certified | Export Ready</p>
                                    <div class="d-flex flex-wrap gap-3 mt-4">
                                        <a href="{{ url('/products/makhana-premium-grade') }}"
                                            class="btn-carousel btn-carousel-primary">
                                            <i class="bi bi-box-seam me-2"></i>View Products
                                        </a>
                                        <a href="{{ url('/contact') }}" class="btn-carousel btn-carousel-secondary">
                                            <i class="bi bi-chat-dots me-2"></i>Contact Us
                                        </a>
                                    </div>
                                </div>
                                <div
                                    class="col-lg-6 col-md-12 d-none d-lg-flex justify-content-center carousel-slide-image">
                                    <div class="product-image-wrapper">
                                        <img src="{{ asset('images/Makhana-4.png') }}" alt="Makhana"
                                            class="carousel-product-img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Previous Button -->
            <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                <i class="bi bi-chevron-left carousel-arrow-icon"></i>
            </button>

            <!-- Next Button -->
            <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                <i class="bi bi-chevron-right carousel-arrow-icon"></i>
            </button>

            <!-- Carousel Indicators -->
            <div class="carousel-indicators-custom">
                <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="0" class="active"
                    aria-current="true"></button>
                <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="3"></button>
                <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="4"></button>
                <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="5"></button>
                <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="6"></button>
            </div>
        </div>
    </section>

    <!-- ===== 2. ABOUT PREVIEW ===== -->
    <section class="about-preview">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div style="background: var(--brp-light-gray); border-radius: 20px; padding: 40px; text-align: center;">
                        <div class="row g-3">
                            <div class="col-6">
                                <div
                                    style="background: #fff; border-radius: 14px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                                    <i class="bi bi-globe2" style="font-size: 2rem; color: var(--brp-orange);"></i>
                                    <h4 style="font-weight: 700; color: var(--brp-blue); margin: 8px 0 0;">15+</h4>
                                    <small class="text-muted">Countries</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div
                                    style="background: #fff; border-radius: 14px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                                    <i class="bi bi-box-seam" style="font-size: 2rem; color: var(--brp-orange);"></i>
                                    <h4 style="font-weight: 700; color: var(--brp-blue); margin: 8px 0 0;">50+</h4>
                                    <small class="text-muted">Products</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div
                                    style="background: #fff; border-radius: 14px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                                    <i class="bi bi-people" style="font-size: 2rem; color: var(--brp-orange);"></i>
                                    <h4 style="font-weight: 700; color: var(--brp-blue); margin: 8px 0 0;">200+</h4>
                                    <small class="text-muted">Happy Clients</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div
                                    style="background: #fff; border-radius: 14px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                                    <i class="bi bi-patch-check" style="font-size: 2rem; color: var(--brp-orange);"></i>
                                    <h4 style="font-weight: 700; color: var(--brp-blue); margin: 8px 0 0;">6+</h4>
                                    <small class="text-muted">Certifications</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="section-tag">About Us</span>
                    <h2 class="section-title">India's Trusted <span>Agricultural Exporter</span></h2>
                    <p class="text-muted mt-3">
                        BRP International is a premier export company based in India, specializing in the global supply
                        of fresh agricultural products. From farm-fresh green vegetables to premium Makhana (Fox Nuts),
                        we ensure every product meets the highest international quality standards.
                    </p>
                    <p class="text-muted">
                        With a commitment to freshness, timely delivery, and transparent business practices, we have
                        built lasting partnerships with importers, distributors, and retailers worldwide.
                    </p>
                    <div class="mt-4">
                        <div class="about-feature">
                            <div class="about-feature-icon"><i class="bi bi-check-circle-fill"></i></div>
                            <div>
                                <h6 style="font-weight: 600; color: var(--brp-blue); margin-bottom: 2px;">Farm-Fresh
                                    Quality</h6>
                                <small class="text-muted">Sourced directly from trusted Indian farms</small>
                            </div>
                        </div>
                        <div class="about-feature">
                            <div class="about-feature-icon"><i class="bi bi-check-circle-fill"></i></div>
                            <div>
                                <h6 style="font-weight: 600; color: var(--brp-blue); margin-bottom: 2px;">Global
                                    Compliance</h6>
                                <small class="text-muted">ISO, FSSAI, APEDA certified operations</small>
                            </div>
                        </div>
                        <div class="about-feature">
                            <div class="about-feature-icon"><i class="bi bi-check-circle-fill"></i></div>
                            <div>
                                <h6 style="font-weight: 600; color: var(--brp-blue); margin-bottom: 2px;">Reliable
                                    Logistics</h6>
                                <small class="text-muted">On-time delivery to ports worldwide</small>
                            </div>
                        </div>
                    </div>
                    <a href="{{ url('/about') }}" class="btn btn-quote mt-4">Learn More About Us <i
                            class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 3. PRODUCT CATEGORIES ===== -->
    <section class="categories-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">What We Export</span>
                <h2 class="section-title">Our Product <span>Categories</span></h2>
                <p class="text-muted">We specialize in two major categories of premium Indian agricultural exports.</p>
            </div>
            <div class="row g-4">
                @if($categories->count() > 0)
                    @foreach ($categories->take(2) as $category)
                        <div class="col-lg-6">
                            <div class="category-card shadow"
                                style="background-image: url('{{ $category->image ? asset('storage/' . $category->image) : 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=800&q=80' }}');">
                                <div class="category-card-overlay">
                                    <h3><i class="bi bi-leaf me-2" style="color: var(--brp-orange);"></i>{{ $category->name }}</h3>
                                    <p>{{ $category->description ?? 'Premium quality products sourced from the finest agricultural regions.' }}</p>
                                    <div class="mb-3">
                                        @forelse($category->products->take(4) as $prod)
                                            <span class="badge-item">{{ $prod->name }}</span>
                                        @empty
                                            <span class="badge-item">Coming Soon</span>
                                        @endforelse
                                    </div>
                                    <a href="{{ url('/products') }}" class="btn btn-quote btn-sm">Explore Products <i
                                            class="bi bi-arrow-right ms-1"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <p class="mb-0">No product categories available yet.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- ===== FEATURED PRODUCTS GRID ===== -->
    <section class="products-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">Our Products</span>
                <h2 class="section-title">Featured <span>Export Products</span></h2>
                <p class="text-muted">Explore our range of premium agricultural products ready for international markets.</p>
            </div>
            <div class="row g-4">
                @if($featuredProducts->count() > 0)
                    @foreach ($featuredProducts as $product)
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="product-card shadow-sm card">
                                <div class="product-img-wrap">
                                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/400x300?text=' . urlencode($product->name) }}" 
                                         alt="{{ $product->name }}" 
                                         loading="lazy" 
                                         class="product-img">
                                </div>
                                <div class="card-body p-3">
                                    <h6 style="font-weight: 600; color: var(--brp-blue); margin-bottom: 6px;">{{ $product->name }}</h6>
                                    <p class="text-muted mb-2" style="font-size: 0.82rem; line-height: 1.5;">{{ Str::words($product->description ?? $product->export_quality, 12, '...') }}</p>
                                    <a href="{{ route('products.show', $product->slug) }}" style="color: var(--brp-orange); font-weight: 500; text-decoration: none; font-size: 0.85rem;">View Details <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <p class="mb-0">No featured products available yet. Please check back soon!</p>
                        </div>
                    </div>
                @endif
            </div>
            <div class="text-center mt-5">
                <a href="{{ url('/products') }}" class="btn btn-quote btn-lg px-5">View All Products <i class="bi bi-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>

    <!-- ===== 4. WHY CHOOSE US ===== -->
    <section class="why-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">Why BRP International</span>
                <h2 class="section-title">Why <span>Choose Us</span></h2>
                <p class="text-muted">We provide end-to-end export solutions with unmatched quality and service.</p>
            </div>
            <div class="row g-4">
                @php
                    $features = [
                        [
                            'icon' => 'bi-shield-check',
                            'title' => 'Export Quality Standards',
                            'desc' =>
                                'Every product undergoes rigorous quality checks to meet international food safety and trade standards.',
                        ],
                        [
                            'icon' => 'bi-flower1',
                            'title' => 'Fresh Farm Products',
                            'desc' =>
                                'We source directly from certified farms ensuring maximum freshness from harvest to shipment.',
                        ],
                        [
                            'icon' => 'bi-patch-check-fill',
                            'title' => 'International Certifications',
                            'desc' =>
                                'ISO, FSSAI, APEDA, and IEC certified operations ensuring full trade compliance.',
                        ],
                        [
                            'icon' => 'bi-truck',
                            'title' => 'Reliable Logistics',
                            'desc' =>
                                'Cold chain and temperature-controlled shipping to preserve product quality during transit.',
                        ],
                        [
                            'icon' => 'bi-box-seam',
                            'title' => 'Custom Packaging',
                            'desc' =>
                                'Flexible packaging options tailored to buyer specifications and retail requirements.',
                        ],
                        [
                            'icon' => 'bi-headset',
                            'title' => 'Dedicated Support',
                            'desc' =>
                                'Personal account managers for seamless communication from order to delivery.',
                        ],
                    ];
                @endphp

                @foreach ($features as $feature)
                    <div class="col-lg-4 col-md-6">
                        <div class="why-card card shadow-sm">
                            <div class="why-icon"><i class="bi {{ $feature['icon'] }}"></i></div>
                            <h5 style="font-weight: 600; color: var(--brp-blue); margin-bottom: 10px;">
                                {{ $feature['title'] }}
                            </h5>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">{{ $feature['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ===== 5. CERTIFICATES PREVIEW ===== -->
    <section class="certs-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">Trust & Compliance</span>
                <h2 class="section-title">Our <span>Certifications</span></h2>
                <p class="text-muted">Accredited and certified for international trade with full regulatory compliance.
                </p>
            </div>
            <div class="row g-4">
                @if($certificates->count() > 0)
                    @foreach ($certificates as $cert)
                        <div class="col-lg-2 col-md-4 col-6">
                            <div class="cert-card card shadow-sm">
                                <div class="cert-icon-wrap"><i class="bi bi-patch-check-fill"></i></div>
                                <h6 style="font-weight: 600; color: var(--brp-blue); margin-bottom: 4px; font-size: 0.9rem;">
                                    {{ $cert->name }}
                                </h6>
                                <small class="text-muted"
                                    style="font-size: 0.78rem;">{{ $cert->description ?? 'Certified' }}</small>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <p class="mb-0">No certifications available yet.</p>
                        </div>
                    </div>
                @endif
            </div>
            <div class="text-center mt-4">
                <a href="{{ url('/certificates') }}"
                    style="color: var(--brp-orange); font-weight: 600; text-decoration: none;">View All Certificates <i
                        class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </section>

    <!-- ===== 6. BLOG PREVIEW ===== -->
    <section class="blog-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">Latest News</span>
                <h2 class="section-title">From Our <span>Blog</span></h2>
                <p class="text-muted">Industry insights, company updates, and export knowledge.</p>
            </div>
            <div class="row g-4">
                @if($blogs->count() > 0)
                    @foreach ($blogs as $blog)
                        <div class="col-lg-4 col-md-6">
                            <div class="blog-card card shadow-sm">
                                <div class="blog-card-img">
                                    @if($blog->image)
                                        <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}"
                                            style="width:100%; height:100%; object-fit:cover;">
                                    @else
                                        <i class="bi bi-newspaper"></i>
                                    @endif
                                </div>
                                <div class="card-body p-4">
                                    <span class="blog-date"><i class="bi bi-calendar3 me-1"></i>
                                        {{ $blog->published_at->format('M d, Y') }}</span>
                                    <h5 class="mt-3"
                                        style="font-weight: 600; color: var(--brp-blue); font-size: 1.05rem; line-height: 1.4;">
                                        {{ $blog->title }}
                                    </h5>
                                    <p class="text-muted" style="font-size: 0.88rem;">
                                        {{ Str::words($blog->excerpt ?? $blog->content, 20, '...') }}</p>
                                    <a href="{{ route('blog.show', $blog->slug) }}"
                                        style="color: var(--brp-orange); font-weight: 500; text-decoration: none; font-size: 0.9rem;">Read
                                        More <i class="bi bi-arrow-right ms-1"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <p class="mb-0">No blog posts available yet. Check back soon!</p>
                        </div>
                    </div>
                @endif
            </div>
            <div class="text-center mt-5">
                <a href="{{ url('/blog') }}" class="btn btn-outline-dark btn-lg px-5"
                    style="border-radius: 50px; border-color: var(--brp-blue); color: var(--brp-blue); font-weight: 600;">View
                    All Posts <i class="bi bi-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>

    <!-- ===== 7. CONTACT CTA ===== -->
    <section class="cta-section">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="hero-badge"
                        style="border-color: rgba(255,255,255,0.2); color: #fff; background: rgba(255,255,255,0.1);">
                        <i class="bi bi-telephone-fill me-1"></i> Let's Talk Business
                    </span>
                    <h2 style="font-size: 2.4rem; font-weight: 700; margin-bottom: 16px;">
                        Ready to Source Premium<br>
                        <span style="color: var(--brp-orange);">Indian Agricultural Products?</span>
                    </h2>
                    <p style="color: #CBD5E1; font-size: 1.05rem; max-width: 500px;">
                        Whether you need fresh vegetables or Makhana in bulk, we offer competitive pricing, reliable
                        supply, and full export documentation support.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ url('/contact') }}" class="btn btn-quote btn-lg px-4"><i
                                class="bi bi-envelope me-2"></i>Request a Quote</a>
                        <a href="{{ url('/about') }}" class="btn btn-outline-light btn-lg px-4"
                            style="border-radius: 50px;"><i class="bi bi-info-circle me-2"></i>Know More About Us</a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                        <div class="card-body p-4" style="background: rgba(255,255,255,0.97);">
                            <h5 style="font-weight: 600; color: var(--brp-blue); margin-bottom: 20px;">
                                <i class="bi bi-chat-square-text me-2" style="color: var(--brp-orange);"></i>Quick
                                Enquiry
                            </h5>
                            <form action="{{ url('/contact') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <input type="text" name="name" class="form-control" placeholder="Your Name"
                                        style="padding: 11px 14px; border-radius: 10px;" required>
                                </div>
                                <div class="mb-3">
                                    <input type="email" name="email" class="form-control" placeholder="Email Address"
                                        style="padding: 11px 14px; border-radius: 10px;" required>
                                </div>
                                <div class="mb-3">
                                    <input type="tel" name="phone" class="form-control" placeholder="Phone Number"
                                        style="padding: 11px 14px; border-radius: 10px;">
                                </div>
                                <div class="mb-3">
                                    <textarea name="message" class="form-control" rows="3" placeholder="Your Message"
                                        style="padding: 11px 14px; border-radius: 10px;" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-quote w-100 py-2">Send Enquiry <i
                                        class="bi bi-send ms-1"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection