@extends('layouts.app')

@section('title', 'About Us - BRP International')

@section('styles')
    /* ===== PAGE HEADER ===== */
    .about-header {
        background: linear-gradient(rgba(27, 42, 74, 0.9), rgba(27, 42, 74, 0.92)),
        url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1600&q=80') center/cover no-repeat;
        padding: 100px 0 70px;
        color: #fff;
    }

    .about-header h1 {
        font-size: 3.2rem;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .about-header .lead {
        font-size: 1.15rem;
        color: #CBD5E1;
        max-width: 650px;
        margin: 0 auto;
    }

    .breadcrumb {
        background: transparent;
        padding: 0;
        margin-top: 16px;
        justify-content: center;
    }

    .breadcrumb-item a {
        color: var(--brp-orange);
        text-decoration: none;
    }

    .breadcrumb-item.active,
    .breadcrumb-item + .breadcrumb-item::before {
        color: #CBD5E1;
    }

    /* ===== SECTION STYLING ===== */
    .section-tag {
        display: inline-block;
        background: rgba(232, 122, 30, 0.1);
        color: var(--brp-orange);
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .section-title {
        font-weight: 700;
        color: var(--brp-blue);
        font-size: 2.4rem;
        margin: 16px 0 20px;
    }

    .section-title span {
        color: var(--brp-orange);
    }

    /* ===== STATS CARDS ===== */
    .stat-card {
        text-align: center;
        padding: 40px 20px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
    }

    .stat-card .stat-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--brp-orange), var(--brp-orange-dark));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .stat-card .stat-icon i {
        font-size: 2rem;
        color: #fff;
    }

    .stat-card .stat-number {
        font-size: 2.6rem;
        font-weight: 700;
        color: var(--brp-blue);
        line-height: 1;
        margin-bottom: 8px;
    }

    .stat-card .stat-label {
        font-size: 0.95rem;
        color: #64748B;
        font-weight: 500;
    }

    /* ===== VALUE CARDS ===== */
    .value-card {
        background: #fff;
        border-radius: 16px;
        padding: 32px;
        height: 100%;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    }

    .value-card:hover {
        border-color: var(--brp-orange);
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(232, 122, 30, 0.15);
    }

    .value-card .value-icon {
        width: 60px;
        height: 60px;
        background: rgba(232, 122, 30, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .value-card .value-icon i {
        font-size: 1.8rem;
        color: var(--brp-orange);
    }

    .value-card h5 {
        font-weight: 600;
        color: var(--brp-blue);
        margin-bottom: 12px;
    }

    .value-card p {
        color: #6B7280;
        font-size: 0.92rem;
        line-height: 1.6;
        margin: 0;
    }

    /* ===== TIMELINE ===== */
    .timeline {
        position: relative;
        padding: 20px 0;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(to bottom, var(--brp-orange), var(--brp-blue));
        transform: translateX(-50%);
    }

    .timeline-item {
        position: relative;
        margin-bottom: 50px;
        width: 100%;
    }

    .timeline-item:nth-child(odd) .timeline-content {
        margin-left: auto;
        text-align: left;
        padding-left: 40px;
    }

    .timeline-item:nth-child(even) .timeline-content {
        text-align: right;
        padding-right: 40px;
    }

    .timeline-content {
        width: 45%;
        background: #fff;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        position: relative;
    }

    .timeline-year {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        background: var(--brp-orange);
        color: #fff;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
        box-shadow: 0 0 0 8px rgba(232, 122, 30, 0.2);
    }

    .timeline-content h5 {
        font-weight: 600;
        color: var(--brp-blue);
        margin-bottom: 8px;
    }

    .timeline-content p {
        color: #6B7280;
        font-size: 0.9rem;
        margin: 0;
    }

    @media (max-width: 768px) {
        .timeline::before {
            left: 30px;
        }

        .timeline-year {
            left: 30px;
            width: 60px;
            height: 60px;
            font-size: 0.9rem;
        }

        .timeline-content {
            width: calc(100% - 100px);
            margin-left: 100px !important;
            text-align: left !important;
            padding: 20px !important;
        }
    }

    /* ===== CTA SECTION ===== */
    .cta-section {
        background: linear-gradient(135deg, var(--brp-blue) 0%, var(--brp-blue-light) 100%);
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: rgba(232, 122, 30, 0.08);
        border-radius: 50%;
    }

    .cta-section h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 20px;
    }

    .cta-section p {
        font-size: 1.1rem;
        color: #CBD5E1;
        margin-bottom: 30px;
    }

    .btn-cta {
        background: var(--brp-orange);
        color: #fff;
        padding: 14px 38px;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-cta:hover {
        background: var(--brp-orange-dark);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(232, 122, 30, 0.4);
    }

    /* ===== ABOUT IMAGE ===== */
    .about-img-wrapper {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    }

    .about-img-wrapper img {
        width: 100%;
        height: auto;
        display: block;
    }

    .about-img-wrapper::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(232, 122, 30, 0.2), transparent);
        z-index: 1;
    }
@endsection

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="about-header text-center">
        <div class="container">
            <span class="section-tag" style="background: rgba(232,122,30,0.18);">
                <i class="bi bi-building me-1"></i> About BRP International
            </span>
            <h1>Your Trusted Partner in <span style="color: var(--brp-orange);">Global Exports</span></h1>
            <p class="lead">
                Delivering premium agricultural products from India to the world with integrity, quality, and excellence.
            </p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">About Us</li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- ===== WHO WE ARE ===== --}}
    <section style="padding: 90px 0; background: #fff;">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="about-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1560493676-04071c5f467b?w=800&q=80"
                            alt="BRP International Export Business" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="section-tag">Who We Are</span>
                    <h2 class="section-title">Leading <span>Agricultural Exporters</span> from India</h2>
                    <p class="text-muted" style="font-size: 1.05rem; line-height: 1.7;">
                        <strong>BRP International</strong> is a premier export company based in India, specializing in the
                        export of premium quality agricultural products to international markets. With deep roots in India's
                        agricultural heartland, we bridge the gap between local farmers and global buyers.
                    </p>
                    <p class="text-muted" style="font-size: 1.05rem; line-height: 1.7;">
                        Our expertise spans across sourcing, quality control, packaging, and logistics. We ensure that every
                        product meets international food safety standards while maintaining the authentic taste and nutritional
                        value that makes Indian produce unique.
                    </p>

                    <div class="row mt-4 g-3">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-patch-check-fill me-2 mt-1"
                                    style="color: var(--brp-orange); font-size: 1.4rem;"></i>
                                <div>
                                    <h6 class="mb-1" style="font-weight: 600; color: var(--brp-blue);">Quality Assured</h6>
                                    <p class="text-muted mb-0" style="font-size: 0.88rem;">FSSAI & export certified products</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-globe-americas me-2 mt-1"
                                    style="color: var(--brp-orange); font-size: 1.4rem;"></i>
                                <div>
                                    <h6 class="mb-1" style="font-weight: 600; color: var(--brp-blue);">Global Reach</h6>
                                    <p class="text-muted mb-0" style="font-size: 0.88rem;">Shipping to 15+ countries worldwide</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-award-fill me-2 mt-1"
                                    style="color: var(--brp-orange); font-size: 1.4rem;"></i>
                                <div>
                                    <h6 class="mb-1" style="font-weight: 600; color: var(--brp-blue);">Certified Excellence</h6>
                                    <p class="text-muted mb-0" style="font-size: 0.88rem;">ISO certified operations</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-clock-fill me-2 mt-1"
                                    style="color: var(--brp-orange); font-size: 1.4rem;"></i>
                                <div>
                                    <h6 class="mb-1" style="font-weight: 600; color: var(--brp-blue);">Timely Delivery</h6>
                                    <p class="text-muted mb-0" style="font-size: 0.88rem;">98% on-time delivery rate</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== STATS SECTION ===== --}}
    <section style="padding: 80px 0; background: var(--brp-light-gray);">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">Our Achievements</span>
                <h2 class="section-title">Numbers That <span>Speak</span></h2>
                <p class="text-muted">Building trust through consistent performance and quality delivery</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div class="stat-number">10+</div>
                        <div class="stat-label">Years Experience</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-globe"></i>
                        </div>
                        <div class="stat-number">15+</div>
                        <div class="stat-label">Countries Served</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Products Exported</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="stat-number">200+</div>
                        <div class="stat-label">Happy Clients</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== MISSION & VISION ===== --}}
    <section style="padding: 80px 0; background: #fff;">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">What Drives Us</span>
                <h2 class="section-title">Mission & <span>Vision</span></h2>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card border-0 shadow h-100"
                        style="border-radius: 16px; overflow: hidden; border-left: 4px solid var(--brp-orange);">
                        <div class="card-body p-5">
                            <div class="d-inline-flex align-items-center justify-content-center mb-4"
                                style="width: 80px; height: 80px; background: rgba(232,122,30,0.1); border-radius: 16px;">
                                <i class="bi bi-bullseye" style="font-size: 2.8rem; color: var(--brp-orange);"></i>
                            </div>
                            <h3 style="font-weight: 600; color: var(--brp-blue); margin-bottom: 16px;">Our Mission</h3>
                            <p class="text-muted mb-0" style="font-size: 1.05rem; line-height: 1.7;">
                                To deliver the finest quality agricultural products to global markets while maintaining ethical
                                business practices, supporting local farmers, and fostering long-term sustainable trade
                                relationships that benefit communities worldwide.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow h-100"
                        style="border-radius: 16px; overflow: hidden; border-left: 4px solid var(--brp-blue);">
                        <div class="card-body p-5">
                            <div class="d-inline-flex align-items-center justify-content-center mb-4"
                                style="width: 80px; height: 80px; background: rgba(27,42,74,0.08); border-radius: 16px;">
                                <i class="bi bi-eye" style="font-size: 2.8rem; color: var(--brp-blue);"></i>
                            </div>
                            <h3 style="font-weight: 600; color: var(--brp-blue); margin-bottom: 16px;">Our Vision</h3>
                            <p class="text-muted mb-0" style="font-size: 1.05rem; line-height: 1.7;">
                                To become a globally recognized export leader known for reliability, quality, and innovation in
                                international agricultural trade—bridging cultures through commerce and bringing the best of
                                India to the world.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CORE VALUES ===== --}}
    <section style="padding: 80px 0; background: var(--brp-light-gray);">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">What We Stand For</span>
                <h2 class="section-title">Our Core <span>Values</span></h2>
                <p class="text-muted">The principles that guide every decision we make</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5>Quality First</h5>
                        <p>We never compromise on quality. Every product undergoes rigorous testing and quality checks before
                            export.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-hand-thumbs-up"></i>
                        </div>
                        <h5>Integrity</h5>
                        <p>Transparent communication and honest business practices form the foundation of our relationships.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h5>Customer Focus</h5>
                        <p>Our clients' success is our success. We go the extra mile to meet and exceed expectations.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        <h5>Innovation</h5>
                        <p>We continuously improve our processes and adopt new technologies to serve you better.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-tree"></i>
                        </div>
                        <h5>Sustainability</h5>
                        <p>Supporting eco-friendly farming practices and sustainable trade for a better tomorrow.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-stopwatch"></i>
                        </div>
                        <h5>Reliability</h5>
                        <p>Consistent on-time delivery and dependable service you can count on, every single time.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== OUR JOURNEY (TIMELINE) ===== --}}
    <section style="padding: 80px 0; background: #fff;">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">Our Story</span>
                <h2 class="section-title">The <span>Journey</span> So Far</h2>
                <p class="text-muted">From humble beginnings to global recognition</p>
            </div>

            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-year">1980</div>
                    <div class="timeline-content">
                        <h5>The Beginning</h5>
                        <p>BRP International was founded with a vision to connect Indian farmers to global markets.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-year">2017</div>
                    <div class="timeline-content">
                        <h5>First International Export</h5>
                        <p>Successfully delivered our first shipment to UAE, marking our entry into international trade.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-year">2019</div>
                    <div class="timeline-content">
                        <h5>ISO Certification</h5>
                        <p>Received ISO certification, validating our quality management systems and processes.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-year">2021</div>
                    <div class="timeline-content">
                        <h5>Expanded to 10+ Countries</h5>
                        <p>Reached major markets in Europe, Asia, and the Middle East with consistent quality delivery.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-year">2024</div>
                    <div class="timeline-content">
                        <h5>Industry Recognition</h5>
                        <p>Awarded "Best Agricultural Exporter" for excellence in quality and customer service.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-year">2026</div>
                    <div class="timeline-content">
                        <h5>Today & Beyond</h5>
                        <p>Continuing to innovate and expand while maintaining the trust of over 200+ global clients.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CTA SECTION ===== --}}
    <section class="cta-section">
        <div class="container text-center position-relative" style="z-index: 2;">
            <span class="section-tag" style="background: rgba(232,122,30,0.2);">
                <i class="bi bi-chat-dots me-1"></i> Let's Connect
            </span>
            <h2 class="mt-3">Ready to Start Your <span style="color: var(--brp-orange);">Export Journey?</span></h2>
            <p style="max-width: 600px; margin: 0 auto;">
                Partner with BRP International for reliable, quality-focused agricultural exports. Get in touch with our team
                today.
            </p>
            <div class="mt-4 d-flex flex-wrap gap-3 justify-content-center">
                <a href="{{ url('/contact') }}" class="btn-cta">
                    <i class="bi bi-envelope-fill"></i> Contact Us
                </a>
                <a href="{{ url('/products') }}" class="btn-cta" style="background: #fff; color: var(--brp-blue);">
                    <i class="bi bi-box-seam"></i> View Products
                </a>
            </div>
        </div>
    </section>

@endsection