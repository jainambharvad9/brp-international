@extends('layouts.app')

@section('title', $product->name . ' - BRP International')

@section('styles')
    /* ===== PAGE HEADER ===== */
    .product-header {
    background: linear-gradient(rgba(27, 42, 74, 0.88), rgba(27, 42, 74, 0.93)),
    url('https://images.unsplash.com/photo-1506484381205-f7945653044d?w=1600&q=80') center/cover no-repeat;
    padding: 80px 0 60px;
    color: #fff;
    }

    .product-header h1 {
    font-size: 2.8rem;
    font-weight: 700;
    margin-bottom: 12px;
    }

    .breadcrumb {
    background: transparent;
    padding: 0;
    margin: 0;
    font-size: 0.9rem;
    }

    .breadcrumb-item a {
    color: var(--brp-orange);
    text-decoration: none;
    }

    .breadcrumb-item.active,
    .breadcrumb-item + .breadcrumb-item::before {
    color: #CBD5E1;
    }

    /* ===== PRODUCT GALLERY ===== */
    .product-gallery-main {
    position: relative;
    width: 100%;
    overflow: hidden;
    background: #f8f9fa;
    border-radius: 16px;
    aspect-ratio: 4/5;
    }

    .product-gallery-main img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
    }

    .product-gallery-main:hover img {
    transform: scale(1.05);
    }

    .product-gallery-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    background: var(--brp-orange);
    color: #fff;
    padding: 8px 16px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    }

    /* ===== PRODUCT INFO SECTION ===== */
    .product-info-section {
    padding: 60px 0;
    }

    .product-name {
    font-size: 2rem;
    font-weight: 700;
    color: var(--brp-blue);
    margin-bottom: 12px;
    }

    .product-category-tag {
    display: inline-block;
    background: rgba(232, 122, 30, 0.1);
    color: var(--brp-orange);
    padding: 5px 14px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 16px;
    }

    .product-rating {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
    font-size: 0.9rem;
    color: #6B7280;
    }

    .product-rating .stars {
    color: #ffc107;
    }

    .product-description {
    font-size: 1rem;
    line-height: 1.8;
    color: #4B5563;
    margin-bottom: 30px;
    padding-bottom: 30px;
    border-bottom: 1px solid #e5e7eb;
    }

    /* ===== SPECIFICATIONS GRID ===== */
    .spec-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
    margin-bottom: 40px;
    }

    .spec-card {
    padding: 24px;
    background: #f8f9fa;
    border-radius: 12px;
    border-left: 4px solid var(--brp-orange);
    }

    .spec-card h5 {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--brp-blue);
    margin-bottom: 12px;
    }

    .spec-card p {
    font-size: 0.95rem;
    color: #6B7280;
    line-height: 1.6;
    margin: 0;
    }

    .spec-card ul {
    list-style: none;
    padding: 0;
    margin: 0;
    }

    .spec-card li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 8px;
    font-size: 0.95rem;
    color: #6B7280;
    }

    .spec-card li::before {
    content: '✓';
    color: var(--brp-orange);
    font-weight: bold;
    flex-shrink: 0;
    margin-top: 2px;
    }

    /* ===== INQUIRY SECTION ===== */
    .inquiry-box {
    background: linear-gradient(135deg, var(--brp-blue) 0%, var(--brp-blue-light) 100%);
    padding: 36px 32px;
    border-radius: 16px;
    color: #fff;
    margin-bottom: 40px;
    }

    .inquiry-box h4 {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 12px;
    }

    .inquiry-box p {
    font-size: 0.95rem;
    color: #CBD5E1;
    margin-bottom: 20px;
    line-height: 1.6;
    }

    .btn-inquiry {
    background: var(--brp-orange);
    color: #fff;
    border: none;
    border-radius: 50px;
    padding: 12px 32px;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    }

    .btn-inquiry:hover {
    background: #d97706;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(232, 122, 30, 0.4);
    }

    /* ===== RELATED PRODUCTS ===== */
    .related-products-section {
    padding: 80px 0;
    background: #f8f9fa;
    }

    .section-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--brp-blue);
    margin-bottom: 40px;
    text-align: center;
    }

    .section-title span {
    color: var(--brp-orange);
    }

    /* ===== PRODUCT CARD ===== */
    .related-product-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    height: 100%;
    transition: all 0.35s ease;
    background: #fff;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    }

    .related-product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.12) !important;
    }

    .product-img-wrap {
    position: relative;
    width: 100%;
    height: 210px;
    overflow: hidden;
    background: #f0f0f0;
    }

    .product-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.45s ease;
    }

    .related-product-card:hover .product-img-wrap img {
    transform: scale(1.09);
    }

    .product-img-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(transparent 55%, rgba(27, 42, 74, 0.45) 100%);
    pointer-events: none;
    }

    .product-card-body {
    padding: 22px 22px 20px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    }

    .product-card-body h5 {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--brp-blue);
    margin: 0;
    }

    .product-card-body p {
    font-size: 0.875rem;
    color: #6B7280;
    line-height: 1.55;
    margin: 0;
    flex: 1;
    }

    .btn-view-product {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 12px;
    padding: 9px 18px;
    background: var(--brp-blue);
    color: #fff;
    border: none;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    width: fit-content;
    }

    .btn-view-product:hover {
    background: var(--brp-orange);
    color: #fff;
    transform: translateX(3px);
    }

    /* ===== DETAILS TABS ===== */
    .nav-tabs .nav-link {
    color: #6B7280;
    border: none;
    border-bottom: 3px solid transparent;
    font-weight: 600;
    padding: 12px 24px;
    transition: all 0.3s ease;
    }

    .nav-tabs .nav-link:hover {
    color: var(--brp-orange);
    border-bottom-color: var(--brp-orange);
    }

    .nav-tabs .nav-link.active {
    color: var(--brp-blue);
    border-bottom-color: var(--brp-blue);
    background: transparent;
    }

    .tab-content {
    margin-top: 30px;
    }

    .tab-pane h5 {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--brp-blue);
    margin-bottom: 16px;
    }

    .tab-pane p {
    font-size: 0.95rem;
    line-height: 1.8;
    color: #6B7280;
    }

    .tab-pane ul {
    padding-left: 20px;
    }

    .tab-pane li {
    line-height: 1.8;
    margin-bottom: 8px;
    color: #6B7280;
    }

    @media (max-width: 768px) {
    .product-name {
    font-size: 1.6rem;
    }

    .product-gallery-main {
    aspect-ratio: auto;
    max-height: 400px;
    }

    .spec-grid {
    grid-template-columns: 1fr;
    }

    .inquiry-box {
    padding: 24px 20px;
    }

    .section-title {
    font-size: 1.5rem;
    }

    .nav-tabs .nav-link {
    padding: 10px 16px;
    font-size: 0.9rem;
    }
    }
@endsection

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="product-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="product-category-tag">
                        <i class="bi bi-tag me-1"></i>{{ $product->category->name ?? 'Product' }}
                    </span>
                    <h1>{{ $product->name }}</h1>
                    <p style="color: #CBD5E1; font-size: 1rem; max-width: 500px; margin: 0;">
                        Premium quality agricultural export from India's finest farms.
                    </p>
                </div>
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ url('/products') }}">Products</a></li>
                            <li class="breadcrumb-item active">{{ $product->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== PRODUCT DETAILS SECTION ===== --}}
    <section class="product-info-section">
        <div class="container">
            <div class="row g-5 align-items-start">

                {{-- Product Gallery --}}
                <div class="col-lg-6">
                    <div class="product-gallery-main">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1506484381205-f7945653044d?w=800&q=80' }}"
                            alt="{{ $product->name }}" loading="lazy">
                        <span class="product-gallery-badge">
                            <i class="bi bi-check-circle-fill me-1"></i>Export Ready
                        </span>
                    </div>
                </div>

                {{-- Product Information --}}
                <div class="col-lg-6">
                    <h2 class="product-name">{{ $product->name }}</h2>

                    {{-- Description --}}
                    <p class="product-description">
                        {{ $product->description ?? 'Premium quality product sourced from India\'s finest farms. Meets international food safety and export standards.' }}
                    </p>

                    {{-- Quick Specs Grid --}}
                    <div class="spec-grid">
                        <div class="spec-card">
                            <h5><i class="bi bi-shield-check text-success me-2"></i>Quality Assurance</h5>
                            <ul>
                                <li>FSSAI Certified</li>
                                <li>International Standards</li>
                                <li>Quality Tested</li>
                            </ul>
                        </div>

                        <div class="spec-card">
                            <h5><i class="bi bi-box-seam text-primary me-2"></i>Packaging</h5>
                            <ul>
                                <li>Export Grade Packaging</li>
                                <li>Moisture Proof</li>
                                <li>Customizable Sizes</li>
                            </ul>
                        </div>

                        <div class="spec-card">
                            <h5><i class="bi bi-globe text-warning me-2"></i>Export Details</h5>
                            <ul>
                                <li>Ready for Export</li>
                                <li>Quick Dispatch</li>
                                <li>Competitive Pricing</li>
                            </ul>
                        </div>

                        <div class="spec-card">
                            <h5><i class="bi bi-truck text-info me-2"></i>Logistics</h5>
                            <ul>
                                <li>Direct from Farm</li>
                                <li>Cold Chain Ready</li>
                                <li>Fast Delivery</li>
                            </ul>
                        </div>
                    </div>

                    {{-- Inquiry Box --}}
                    <div class="inquiry-box">
                        <h4><i class="bi bi-chat-dots me-2"></i>Get Your Quote Today</h4>
                        <p>Contact us for bulk orders, customized packaging, and competitive pricing. Response within 24
                            hours.</p>
                        <a href="{{ url('/contact') }}" class="btn-inquiry">
                            <i class="bi bi-envelope-fill"></i> Send Inquiry
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ===== DETAILED SPECIFICATIONS ===== --}}
    <section style="padding: 60px 0; background: #fff;">
        <div class="container">
            <h3 style="font-size: 1.8rem; font-weight: 700; color: var(--brp-blue); margin-bottom: 30px;">
                Product <span style="color: var(--brp-orange);">Specifications</span>
            </h3>

            <ul class="nav nav-tabs border-bottom-0 mb-4" id="productTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview"
                        type="button" role="tab">
                        <i class="bi bi-info-circle me-2"></i>Overview
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="exports-tab" data-bs-toggle="tab" data-bs-target="#exports" type="button"
                        role="tab">
                        <i class="bi bi-globe2 me-2"></i>Export Quality
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="packaging-tab" data-bs-toggle="tab" data-bs-target="#packaging"
                        type="button" role="tab">
                        <i class="bi bi-box me-2"></i>Packaging
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="productTabsContent">
                {{-- Overview Tab --}}
                <div class="tab-pane fade show active" id="overview" role="tabpanel">
                    <h5>Product Overview</h5>
                    <p>
                        {{ $product->name }} is a premium quality agricultural product sourced directly from India's finest
                        farms.
                        Each product undergoes rigorous quality checks to ensure it meets international food safety
                        standards and export requirements.
                    </p>
                    <p style="margin-top: 16px;">
                        <strong>Key Characteristics:</strong>
                    </p>
                    <ul>
                        <li>Sourced from certified farms</li>
                        <li>Meets FSSAI and international quality standards</li>
                        <li>Hand-selected and quality tested</li>
                        <li>Packed in export-grade materials</li>
                        <li>Quick dispatch capability</li>
                    </ul>
                </div>

                {{-- Export Quality Tab --}}
                <div class="tab-pane fade" id="exports" role="tabpanel">
                    <h5>Export Quality & Certifications</h5>
                    <p>
                        Our products are certified for international export and comply with all major food safety standards.
                    </p>
                    <p style="margin-top: 16px;">
                        <strong>Certifications & Standards:</strong>
                    </p>
                    <ul>
                        <li><strong>FSSAI Certified:</strong> Food Safety and Standards Authority of India approval</li>
                        <li><strong>APEDA Registered:</strong> Agricultural and Processed Food Products Export Development
                            Authority</li>
                        <li><strong>ISO Compliant:</strong> International Organization for Standardization</li>
                        <li><strong>Export Ready:</strong> Packaged and prepared for international shipping</li>
                        <li><strong>Quality Tested:</strong> Lab tested for pesticide residue and contamination</li>
                    </ul>
                </div>

                {{-- Packaging Tab --}}
                <div class="tab-pane fade" id="packaging" role="tabpanel">
                    <h5>Packaging Information</h5>
                    <p>
                        We offer multiple packaging options to suit your requirements, from bulk exports to retail
                        packaging.
                    </p>
                    <p style="margin-top: 16px;">
                        <strong>Available Packaging Options:</strong>
                    </p>
                    <ul>
                        <li><strong>Bulk Packaging:</strong> 20kg, 25kg, 50kg containers for wholesale</li>
                        <li><strong>Moisture-Proof Materials:</strong> Prevents spoilage during long-distance transport</li>
                        <li><strong>Customizable Branding:</strong> Custom labels and packaging available</li>
                        <li><strong>Climate Controlled:</strong> Cold-chain ready for temperature-sensitive products</li>
                        <li><strong>Export Compliant:</strong> All packaging meets international shipping regulations</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== RELATED PRODUCTS ===== --}}
    @if($relatedProducts->count() > 0)
        <section class="related-products-section">
            <div class="container">
                <h2 class="section-title">Related <span>Products</span></h2>

                <div class="row g-4">
                    @foreach($relatedProducts as $relatedProduct)
                        <div class="col-xl-3 col-md-6">
                            <div class="related-product-card">
                                <div class="product-img-wrap">
                                    <img src="{{ $relatedProduct->image ? asset('storage/' . $relatedProduct->image) : 'https://images.unsplash.com/photo-1506484381205-f7945653044d?w=600&q=80' }}"
                                        alt="{{ $relatedProduct->name }}" loading="lazy">
                                    <div class="product-img-overlay"></div>
                                </div>
                                <div class="product-card-body">
                                    <h5>{{ $relatedProduct->name }}</h5>
                                    <p>
                                        {{ Str::limit($relatedProduct->description ?? 'Premium quality product for export.', 80) }}
                                    </p>
                                    <a href="{{ url('/products/' . $relatedProduct->slug) }}" class="btn-view-product">
                                        <i class="bi bi-arrow-right"></i> View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===== CTA SECTION ===== --}}
    <section
        style="padding: 70px 0; background: linear-gradient(135deg, var(--brp-blue) 0%, var(--brp-blue-light) 100%); position: relative; overflow: hidden;">
        <div
            style="position: absolute; top: -40%; right: -15%; width: 420px; height: 420px; background: rgba(232, 122, 30, 0.08); border-radius: 50%; pointer-events: none;">
        </div>
        <div
            style="position: absolute; bottom: -30%; left: -8%; width: 300px; height: 300px; background: rgba(232, 122, 30, 0.06); border-radius: 50%; pointer-events: none;">
        </div>

        <div class="container position-relative" style="z-index: 1;">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h2 style="font-size: 2rem; font-weight: 700; color: #fff; margin-bottom: 12px;">
                        Ready to Place an <span style="color: var(--brp-orange);">Order?</span>
                    </h2>
                    <p style="color: #CBD5E1; font-size: 1rem; max-width: 520px; margin: 0;">
                        Get in touch with our export specialists for competitive pricing, bulk discounts, and customized
                        solutions. We respond within 24 hours.
                    </p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <div class="d-flex flex-wrap gap-3 justify-content-lg-end">
                        <a href="{{ url('/contact') }}"
                            style="background: var(--brp-orange); color: #fff; border: none; border-radius: 50px; padding: 13px 34px; font-size: 1rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s ease;">
                            <i class="bi bi-envelope-fill"></i> Contact Us
                        </a>
                        <a href="tel:+91XXXXXXXXXX"
                            style="background: transparent; color: #fff; border: 2px solid rgba(255, 255, 255, 0.45); border-radius: 50px; padding: 12px 34px; font-size: 1rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s ease;">
                            <i class="bi bi-telephone-fill"></i> Call Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection