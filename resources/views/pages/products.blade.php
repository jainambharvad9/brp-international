@extends('layouts.app')

@section('title', 'Products - BRP International')

@section('styles')
    /* ===== PAGE HEADER ===== */
    .page-header {
    background: linear-gradient(rgba(27, 42, 74, 0.88), rgba(27, 42, 74, 0.93)),
    url('https://images.unsplash.com/photo-1506484381205-f7945653044d?w=1600&q=80') center/cover no-repeat;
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
    .page-header .breadcrumb-item + .breadcrumb-item::before {
    color: #CBD5E1;
    }

    /* ===== SECTION TAGS ===== */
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

    /* ===== CATEGORY DIVIDER ===== */
    .category-divider {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 8px;
    }

    .category-divider::after {
    content: '';
    flex: 1;
    height: 2px;
    background: linear-gradient(to right, var(--brp-orange), transparent);
    }

    /* ===== PRODUCT CARD ===== */
    .product-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    height: 100%;
    transition: all 0.35s ease;
    background: #fff;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    }

    .product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.12) !important;
    }

    .product-img-wrap {
    position: relative;
    width: 100%;
    height: 210px;
    overflow: hidden;
    background: var(--brp-light-gray);
    }

    .product-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.45s ease;
    }

    .product-card:hover .product-img-wrap img {
    transform: scale(1.09);
    }

    .product-img-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(transparent 55%, rgba(27, 42, 74, 0.45) 100%);
    pointer-events: none;
    }

    .product-category-badge {
    position: absolute;
    top: 14px;
    left: 14px;
    background: rgba(255, 255, 255, 0.92);
    color: var(--brp-orange);
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    padding: 4px 12px;
    border-radius: 50px;
    backdrop-filter: blur(4px);
    }

    .product-card-body {
    padding: 22px 22px 20px;
    display: flex;
    flex-direction: column;
    gap: 6px;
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

    .btn-view-details {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 8px;
    padding: 9px 22px;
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

    .btn-view-details:hover {
    background: var(--brp-orange);
    color: #fff;
    transform: translateX(3px);
    }

    .btn-view-details i {
    transition: transform 0.3s ease;
    }

    .btn-view-details:hover i {
    transform: translateX(4px);
    }

    /* ===== CATEGORY SECTION ===== */
    .category-section {
    padding: 80px 0;
    }

    .category-section:nth-child(even) {
    background: var(--brp-light-gray);
    }

    .category-section:nth-child(odd) {
    background: #fff;
    }

    /* ===== CTA STRIP ===== */
    .cta-strip {
    background: linear-gradient(135deg, var(--brp-blue) 0%, var(--brp-blue-light) 100%);
    padding: 70px 0;
    position: relative;
    overflow: hidden;
    }

    .cta-strip::before {
    content: '';
    position: absolute;
    top: -40%;
    right: -15%;
    width: 420px;
    height: 420px;
    background: rgba(232, 122, 30, 0.08);
    border-radius: 50%;
    pointer-events: none;
    }

    .cta-strip::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -8%;
    width: 300px;
    height: 300px;
    background: rgba(232, 122, 30, 0.06);
    border-radius: 50%;
    pointer-events: none;
    }

    .btn-quote-white {
    background: var(--brp-orange);
    color: #fff;
    border: none;
    border-radius: 50px;
    padding: 13px 34px;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    }

    .btn-quote-white:hover {
    background: var(--brp-orange-dark);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(232, 122, 30, 0.4);
    }

    .btn-outline-white {
    background: transparent;
    color: #fff;
    border: 2px solid rgba(255, 255, 255, 0.45);
    border-radius: 50px;
    padding: 12px 34px;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    }

    .btn-outline-white:hover {
    background: rgba(255, 255, 255, 0.12);
    border-color: #fff;
    color: #fff;
    transform: translateY(-2px);
    }
@endsection

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="page-header">
        <div class="container">            
                    <span class="section-tag" style="background: rgba(232,122,30,0.18); margin-bottom: 16px;">
                        <i class="bi bi-box-seam me-1"></i> What We Export
                    </span>
                    <h1>Our <span style="color: var(--brp-orange);">Products</span></h1>
                    <p class="lead">
                        Farm-fresh agricultural produce and premium Makhana sourced directly from India's finest farms.
                    </p>                
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active">Products</li>
                    </ol>
                </nav>
        </div>
    </div>

    {{-- ===== DYNAMIC PRODUCT CATEGORIES ===== --}}
    @if($categories && count($categories) > 0)
        @foreach($categories as $categoryIndex => $category)
            <section class="category-section">
                <div class="container">

                    {{-- Category Header --}}
                    <div class="row mb-5 align-items-end">
                        <div class="col-lg-8">
                            <div class="category-divider">
                                <span class="section-tag mb-0">
                                    <i class="bi {{ $categoryIndex === 0 ? 'bi-leaf' : 'bi-stars' }} me-1"></i>
                                    Category {{ str_pad($categoryIndex + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                            <h2 class="section-title mt-3">
                                {{ $category->name }}
                            </h2>
                            <p class="text-muted mb-0" style="max-width: 560px;">
                                @if($categoryIndex === 0)
                                    Farm-fresh, hand-picked vegetables exported with strict quality control to meet international
                                    food safety standards. Directly sourced from partnered farms across India.
                                @else
                                    India's prized products from the finest farms. Naturally sourced, high in quality, and
                                    in surging global demand as premium agricultural exports.
                                @endif
                            </p>
                        </div>
                        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                            <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                                <span
                                    style="background: rgba(22,163,74,0.1); color: #16A34A; padding: 5px 14px; border-radius: 50px; font-size: 0.78rem; font-weight: 600;">
                                    <i class="bi bi-patch-check-fill me-1"></i>FSSAI Certified
                                </span>
                                <span
                                    style="background: rgba(232,122,30,0.1); color: var(--brp-orange); padding: 5px 14px; border-radius: 50px; font-size: 0.78rem; font-weight: 600;">
                                    <i class="bi bi-globe me-1"></i>Export Ready
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Product Cards --}}
                    <div class="row g-4">
                        @forelse($category->products as $product)
                            <div class="col-xl-4 col-md-6">
                                <div class="product-card">
                                    <div class="product-img-wrap">
                                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1488459716781-6918f33fc177?w=600&q=80' }}"
                                            alt="{{ $product->name }}" loading="lazy">
                                        <div class="product-img-overlay"></div>
                                        <span class="product-category-badge">
                                            <i
                                                class="bi {{ $categoryIndex === 0 ? 'bi-leaf' : 'bi-stars' }} me-1"></i>{{ $category->name }}
                                        </span>
                                    </div>
                                    <div class="product-card-body">
                                        <h5>{{ $product->name }}</h5>

                                        <p>{{ Str::words($product->short_description ?? $product->description ?? $product->export_quality, 15, '...') }}
                                        </p>
                                        <div class="d-flex align-items-center justify-content-between mt-2 flex-wrap gap-2">
                                            <a href="{{ url('/products/' . $product->slug) }}" class="btn-view-details">
                                                View Details <i class="bi bi-arrow-right"></i>
                                            </a>
                                            <a href="{{ url('/contact') }}"
                                                style="font-size: 0.82rem; color: var(--brp-orange); font-weight: 500; text-decoration: none; white-space: nowrap;"
                                                title="Send an enquiry">
                                                <i class="bi bi-chat-dots me-1"></i>Enquire
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="text-center text-muted py-5">No products available in this category yet.</p>
                            </div>
                        @endforelse
                    </div>

                </div>
            </section>
        @endforeach
    @else
        <section class="category-section">
            <div class="container">
                <div class="alert alert-info">
                    <strong>No products available yet.</strong> Products will appear once you add them to the database.
                </div>
            </div>
        </section>
    @endif

    {{-- ===== CTA STRIP ===== --}}
    <section class="cta-strip">
        <div class="container position-relative" style="z-index: 1;">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="section-tag" style="background: rgba(232,122,30,0.18);">
                        <i class="bi bi-globe-americas me-1"></i> Ready to Export
                    </span>
                    <h2 style="font-size: 2rem; font-weight: 700; color: #fff; margin-top: 12px; margin-bottom: 10px;">
                        Looking for a Reliable <span style="color: var(--brp-orange);">Export Partner?</span>
                    </h2>
                    <p style="color: #CBD5E1; font-size: 1rem; max-width: 520px; margin: 0;">
                        Get in touch with our team for pricing, packaging options, and custom export requirements.
                        We respond within 24 hours.
                    </p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <div class="d-flex flex-wrap gap-3 justify-content-lg-end">
                        <a href="{{ url('/contact') }}" class="btn-quote-white">
                            <i class="bi bi-envelope-fill"></i> Get a Free Quote
                        </a>
                        <a href="tel:+91XXXXXXXXXX" class="btn-outline-white">
                            <i class="bi bi-telephone-fill"></i> Call Us Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection