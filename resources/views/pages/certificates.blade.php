@extends('layouts.app')

@section('title', 'Certifications - BRP International')

@section('styles')
    /* ===== PAGE HEADER ===== */
    .page-header {
    background: linear-gradient(rgba(27, 42, 74, 0.88), rgba(27, 42, 74, 0.93)),
    url('https://images.unsplash.com/photo-1634129924528-ae4293d28ebf?w=1600&q=80') center/cover no-repeat;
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

    /* ===== SECTION TAG ===== */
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

    /* ===== CERTIFICATES SECTION ===== */
    .certificates-section {
    padding: 80px 0;
    }

    .certificates-section:nth-child(even) {
    background: #f8f9fa;
    }

    /* ===== CERTIFICATE CARD ===== */
    .certificate-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    height: 100%;
    transition: all 0.35s ease;
    background: #fff;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    display: flex;
    flex-direction: column;
    }

    .certificate-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.12) !important;
    }

    .certificate-image-wrap {
    position: relative;
    width: 100%;
    height: 280px;
    overflow: hidden;
    background: linear-gradient(135deg, #f0f0f0 0%, #e8e8e8 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    }

    .certificate-image-wrap img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    padding: 16px;
    transition: transform 0.45s ease;
    }

    .certificate-image-wrap .placeholder-icon {
    font-size: 4rem;
    color: #CBD5E1;
    opacity: 0.5;
    }

    .certificate-card:hover .certificate-image-wrap img {
    transform: scale(1.08);
    }

    .certificate-card-body {
    padding: 28px 24px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
    }

    .certificate-name {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--brp-blue);
    margin-bottom: 12px;
    line-height: 1.4;
    }

    .certificate-description {
    font-size: 0.95rem;
    color: #6B7280;
    line-height: 1.6;
    margin-bottom: 20px;
    flex-grow: 1;
    }

    .certificate-details {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 16px;
    }

    .certificate-badge {
    display: inline-block;
    background: rgba(232, 122, 30, 0.1);
    color: var(--brp-orange);
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    padding: 4px 12px;
    border-radius: 50px;
    letter-spacing: 0.5px;
    }

    .certificate-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    }

    .btn-view-certificate {
    flex: 1;
    min-width: 120px;
    padding: 9px 16px;
    background: var(--brp-blue);
    color: #fff;
    border: none;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    cursor: pointer;
    }

    .btn-view-certificate:hover {
    background: var(--brp-orange);
    color: #fff;
    transform: translateY(-2px);
    }

    .btn-download-certificate {
    flex: 1;
    min-width: 120px;
    padding: 9px 16px;
    background: transparent;
    color: var(--brp-orange);
    border: 2px solid var(--brp-orange);
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    }

    .btn-download-certificate:hover {
    background: var(--brp-orange);
    color: #fff;
    }

    /* ===== INTRO SECTION ===== */
    .certificates-intro {
    padding: 60px 0;
    background: #fff;
    }

    .intro-text {
    max-width: 700px;
    font-size: 1rem;
    line-height: 1.8;
    color: #4B5563;
    }

    .trust-points {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 24px;
    margin-top: 40px;
    }

    .trust-point {
    padding: 20px;
    background: #f8f9fa;
    border-left: 4px solid var(--brp-orange);
    border-radius: 8px;
    }

    .trust-point-icon {
    font-size: 2rem;
    color: var(--brp-orange);
    margin-bottom: 12px;
    }

    .trust-point h5 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--brp-blue);
    margin-bottom: 8px;
    }

    .trust-point p {
    font-size: 0.9rem;
    color: #6B7280;
    line-height: 1.6;
    margin: 0;
    }

    /* ===== MODAL STYLES ===== */
    .modal-content {
    border: none;
    border-radius: 16px;
    }

    .modal-header {
    background: linear-gradient(135deg, var(--brp-blue) 0%, var(--brp-blue-light) 100%);
    color: #fff;
    border: none;
    border-radius: 16px 16px 0 0;
    }

    .modal-header .btn-close {
    filter: brightness(0) invert(1);
    }

    .modal-body {
    padding: 32px;
    }

    .certificate-modal-image {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
    margin-bottom: 20px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
    .page-header h1 {
    font-size: 2rem;
    }

    .section-title {
    font-size: 1.6rem;
    }

    .certificate-image-wrap {
    height: 220px;
    }

    .certificate-image-wrap .placeholder-icon {
    font-size: 3rem;
    }

    .certificate-actions {
    flex-direction: column;
    }

    .btn-view-certificate,
    .btn-download-certificate {
    width: 100%;
    }

    .trust-points {
    grid-template-columns: 1fr;
    }

    .modal-body {
    padding: 20px;
    }
    }
@endsection

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="page-header">
        <div class="container">

            <span class="section-tag">
                <i class="bi bi-patch-check-fill me-1"></i> Certifications
            </span>
            <h1>Our <span style="color: var(--brp-orange);">Certifications</span></h1>
            <p class="lead">
                Certified and trusted by India's top regulatory bodies for export quality and food safety standards.
            </p>


            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">Certifications</li>
                </ol>
            </nav>

        </div>
    </div>


    {{-- ===== INTRO SECTION ===== --}}
    <section class="certificates-intro">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="section-title">Why Trust <span>BRP International?</span></h2>
                    <p class="intro-text">
                        BRP International is a fully certified export company holding multiple government and international
                        certifications.
                        All our products are tested for quality, safety, and compliance with global food standards. We
                        maintain the highest
                        levels of transparency and accountability in all our export operations.
                    </p>
                </div>
            </div>

            {{-- Trust Points --}}
            <div class="trust-points">
                <div class="trust-point">
                    <div class="trust-point-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5>Government Approved</h5>
                    <p>Licensed and registered with Indian government bodies for food exports.</p>
                </div>
                <div class="trust-point">
                    <div class="trust-point-icon">
                        <i class="bi bi-globe2"></i>
                    </div>
                    <h5>International Standards</h5>
                    <p>Compliant with ISO and international food safety regulations.</p>
                </div>
                <div class="trust-point">
                    <div class="trust-point-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <h5>Quality Assured</h5>
                    <p>Rigorous testing and quality control on all products before export.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== COMPANY DETAILS SECTION ===== --}}
    <section style="padding: 80px 0; background: #f8f9fa;">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title">About <span>BRP International</span></h2>
                    <p style="font-size: 1rem; line-height: 1.8; color: #4B5563; margin-bottom: 20px;">
                        At BRP International, we are proud to be a <strong>third-generation business</strong> specializing
                        in the sourcing and export of premium quality fruits, vegetables, and makhana. With decades of
                        experience in the agricultural trade, our family has built a strong reputation for trust, quality,
                        and consistency.
                    </p>
                    <p style="font-size: 1rem; line-height: 1.8; color: #4B5563; margin-bottom: 20px;">
                        We carefully select and supply fresh produce including <strong>green chillies, tomatoes, onions,
                            potatoes, drumsticks (moringa), and bananas</strong>, along with high-grade <strong>makhana (fox
                            nuts)</strong>. Every product is hand-selected and quality checked to ensure it meets the
                        highest export standards.
                    </p>
                    <p style="font-size: 1rem; line-height: 1.8; color: #4B5563;">
                        Our mission is to deliver <strong>farm-fresh, hygienic, and naturally grown produce</strong> to
                        international markets while maintaining strong relationships with farmers and partners. Through
                        responsible sourcing and strict quality control, we ensure that our customers receive only the best
                        and freshest products.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div
                        style="background: linear-gradient(135deg, var(--brp-blue) 0%, var(--brp-blue-light) 100%); padding: 40px; border-radius: 16px; color: white;">
                        <h4 style="font-weight: 700; margin-bottom: 24px; font-size: 1.3rem;">Quick Contact</h4>

                        <div style="margin-bottom: 20px;">
                            <p style="font-size: 0.9rem; color: #CBD5E1; margin-bottom: 4px;">Email</p>
                            <a href="mailto:brpinternational7511@gmail.com"
                                style="font-size: 1rem; font-weight: 600; color: white; text-decoration: none;">
                                <i class="bi bi-envelope-fill me-2"></i>brpinternational7511@gmail.com
                            </a>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <p style="font-size: 0.9rem; color: #CBD5E1; margin-bottom: 4px;">WhatsApp</p>
                            <a href="https://wa.me/918058001915" target="_blank"
                                style="font-size: 1rem; font-weight: 600; color: white; text-decoration: none;">
                                <i class="bi bi-whatsapp me-2"></i>+91 8058001915
                            </a>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <p style="font-size: 0.9rem; color: #CBD5E1; margin-bottom: 4px;">Address</p>
                            <p style="font-size: 0.95rem; color: white; margin: 0;">Milanpara, Khusibaugh, Purnia East,
                                Purnia, Bihar 854305, India</p>
                        </div>

                        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.1);">
                            <p style="font-size: 0.9rem; color: #CBD5E1; margin-bottom: 12px;">Follow Us</p>
                            <a href="https://www.instagram.com/brp_international?igsh=MXNrenN4MTlobWhuNA%3D%3D&utm_source=qr"
                                target="_blank"
                                style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background: rgba(232, 122, 30, 0.2); color: var(--brp-orange); margin-right: 8px; text-decoration: none; transition: all 0.3s;">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="https://wa.me/918058001915" target="_blank"
                                style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background: rgba(232, 122, 30, 0.2); color: var(--brp-orange); text-decoration: none; transition: all 0.3s;">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CERTIFICATES GRID ===== --}}
    <section class="certificates-section">
        <div class="container">
            <h2 class="section-title mb-5">Export <span>Certifications</span></h2>

            <div class="row g-4">

                {{-- FSSAI Certificate --}}
                <div class="col-xl-3 col-md-6">
                    <div class="certificate-card">
                        <div class="certificate-image-wrap">
                            <i class="bi bi-shield-check placeholder-icon"></i>
                        </div>
                        <div class="certificate-card-body">
                            <h5 class="certificate-name">
                                <i class="bi bi-patch-check-fill text-success me-2"></i>FSSAI
                            </h5>
                            <p class="certificate-description">
                                Food Safety and Standards Authority of India certification. Ensures all products meet Indian
                                food safety standards
                                and are safe for consumption.
                            </p>
                            <div class="certificate-details">
                                <span class="certificate-badge">Food Safety</span>
                                <span class="certificate-badge">Govt Approved</span>
                            </div>
                            <div class="certificate-actions">
                                <button class="btn-view-certificate" data-bs-toggle="modal" data-bs-target="#fssaiModal">
                                    <i class="bi bi-eye"></i> View
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- APEDA Certificate --}}
                <div class="col-xl-3 col-md-6">
                    <div class="certificate-card">
                        <div class="certificate-image-wrap">
                            <i class="bi bi-globe2 placeholder-icon"></i>
                        </div>
                        <div class="certificate-card-body">
                            <h5 class="certificate-name">
                                <i class="bi bi-patch-check-fill text-success me-2"></i>APEDA
                            </h5>
                            <p class="certificate-description">
                                Agricultural and Processed Food Products Export Development Authority registration. Official
                                export authority certification
                                for agricultural products.
                            </p>
                            <div class="certificate-details">
                                <span class="certificate-badge">Export Authority</span>
                                <span class="certificate-badge">Registered</span>
                            </div>
                            <div class="certificate-actions">
                                <button class="btn-view-certificate" data-bs-toggle="modal" data-bs-target="#apedaModal">
                                    <i class="bi bi-eye"></i> View
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ISO Certificate --}}
                <div class="col-xl-3 col-md-6">
                    <div class="certificate-card">
                        <div class="certificate-image-wrap">
                            <i class="bi bi-award placeholder-icon"></i>
                        </div>
                        <div class="certificate-card-body">
                            <h5 class="certificate-name">
                                <i class="bi bi-patch-check-fill text-success me-2"></i>ISO Certification
                            </h5>
                            <p class="certificate-description">
                                International Organization for Standardization certification. Demonstrates commitment to
                                quality management
                                and international best practices.
                            </p>
                            <div class="certificate-details">
                                <span class="certificate-badge">Quality Standards</span>
                                <span class="certificate-badge">International</span>
                            </div>
                            <div class="certificate-actions">
                                <button class="btn-view-certificate" data-bs-toggle="modal" data-bs-target="#isoModal">
                                    <i class="bi bi-eye"></i> View
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Export License --}}
                <div class="col-xl-3 col-md-6">
                    <div class="certificate-card">
                        <div class="certificate-image-wrap">
                            {{-- <i class="bi bi-file-earmark-check placeholder-icon"></i> --}}
                            <img src="{{ asset('documents/exp.png') }}" alt="EXP Registration Certificate">
                        </div>
                        <div class="certificate-card-body">
                            <h5 class="certificate-name">
                                <i class="bi bi-patch-check-fill text-success me-2"></i>Export License
                            </h5>
                            <p class="certificate-description">
                                Official Importer-Exporter Code (IEC) issued by the Directorate General of Foreign Trade.
                                License number: EXYPP0020E.
                            </p>
                            <div class="certificate-details">
                                <span class="certificate-badge">IEC: EXYPP0020E</span>
                                <span class="certificate-badge">Active</span>
                            </div>
                            <div class="certificate-actions">
                                <button class="btn-view-certificate" data-bs-toggle="modal"
                                    data-bs-target="#exportLicenseModal">
                                    <i class="bi bi-eye"></i> View
                                </button>
                                <a href="{{ asset('documents/EXYPP0020E.pdf') }}" class="btn-download-certificate"
                                    download="Export_License_EXYPP0020E.pdf">
                                    <i class="bi bi-download"></i> PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- UDYAM Registration Certificate --}}
                <div class="col-xl-3 col-md-6">
                    <div class="certificate-card">
                        <div class="certificate-image-wrap">
                            <img src="{{ asset('documents/udyam.png') }}" alt="UDYAM Registration Certificate">
                        </div>
                        <div class="certificate-card-body">
                            <h5 class="certificate-name">
                                <i class="bi bi-patch-check-fill text-success me-2"></i>UDYAM Registration
                            </h5>
                            <p class="certificate-description">
                                Government of India Ministry of MSME UDYAM registration certificate. Registered as
                                Proprietorship business.
                                Valid since 13/01/2026.
                            </p>
                            <div class="certificate-details">
                                <span class="certificate-badge">MSME Registered</span>
                                <span class="certificate-badge">2026</span>
                            </div>
                            <div class="certificate-actions">
                                <button class="btn-view-certificate" data-bs-toggle="modal" data-bs-target="#udyamModal">
                                    <i class="bi bi-eye"></i> View
                                </button>
                                <a href="{{ asset('documents/Print _ Udyam Registration Certificate.pdf') }}"
                                    class="btn-download-certificate" download="UDYAM_Registration_Certificate.pdf">
                                    <i class="bi bi-download"></i> PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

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
                        Fully Certified &amp; <span style="color: var(--brp-orange);">Trustworthy Partner</span>
                    </h2>
                    <p style="color: #CBD5E1; font-size: 1rem; max-width: 520px; margin: 0;">
                        Our certifications demonstrate our commitment to quality, food safety, and ethical business
                        practices. Partner with confidence.
                    </p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a href="{{ url('/contact') }}"
                        style="background: var(--brp-orange); color: #fff; border: none; border-radius: 50px; padding: 13px 34px; font-size: 1rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s ease;">
                        <i class="bi bi-envelope-fill"></i> Request Certificate Verification
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== MODALS ===== --}}

    {{-- UDYAM Modal --}}
    <div class="modal fade" id="udyamModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-patch-check-fill me-2"></i>UDYAM Registration Certificate
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ asset('documents/udyam.png') }}" alt="UDYAM Certificate" class="certificate-modal-image"
                        style="max-height: 600px;">
                    <p class="text-muted small mb-3">Issued: 13/01/2026 | Valid Registration</p>
                    <a href="{{ asset('documents/Print _ Udyam Registration Certificate.pdf') }}" class="btn btn-primary"
                        download="UDYAM_Registration_Certificate.pdf">
                        <i class="bi bi-download me-2"></i>Download PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Export License Modal --}}
    <div class="modal fade" id="exportLicenseModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-patch-check-fill me-2"></i>Export License (IEC)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info" role="alert">
                        <strong>IEC Code:</strong> EXYPP0020E<br>
                        <strong>PAN:</strong> EXYPP0020E<br>
                        <strong>Company Name:</strong> BRP INTERNATIONAL<br>
                        <strong>Nature of Business:</strong> Proprietorship<br>
                        <strong>Valid From:</strong> 13/01/2026
                    </div>
                    <p class="text-muted">This is an official Importer-Exporter Code issued by the Directorate General of
                        Foreign Trade, Government of India.</p>
                    <a href="{{ asset('documents/EXYPP0020E.pdf') }}" class="btn btn-primary"
                        download="Export_License_EXYPP0020E.pdf">
                        <i class="bi bi-download me-2"></i>Download Certificate PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- FSSAI Modal --}}
    <div class="modal fade" id="fssaiModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-patch-check-fill me-2"></i>FSSAI Certification
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Food Safety and Standards Authority of India</strong></p>
                    <p>This certification ensures that all our products meet the stringent food safety standards set by the
                        FSSAI. Our manufacturing and packaging processes adhere to all regulations.</p>
                    <ul>
                        <li>Product Testing & Verification</li>
                        <li>Hygiene & Safety Standards</li>
                        <li>Packaging Compliance</li>
                        <li>Regular Audits & Inspections</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- APEDA Modal --}}
    <div class="modal fade" id="apedaModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-patch-check-fill me-2"></i>APEDA Registration
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Agricultural and Processed Food Products Export Development Authority</strong></p>
                    <p>APEDA is the official government body responsible for export of agricultural and processed food
                        products from India. Our registration ensures compliance with international trade standards.</p>
                    <ul>
                        <li>Official Export Authority</li>
                        <li>International Trade Compliance</li>
                        <li>Quality & Standards Verification</li>
                        <li>Export Documentation Support</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- ISO Modal --}}
    <div class="modal fade" id="isoModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-patch-check-fill me-2"></i>ISO Certification
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>International Organization for Standardization</strong></p>
                    <p>Our ISO certification demonstrates our commitment to maintaining international standards in quality
                        management, process efficiency, and customer satisfaction.</p>
                    <ul>
                        <li>Quality Management Systems</li>
                        <li>Process Excellence</li>
                        <li>Customer Satisfaction</li>
                        <li>Continuous Improvement</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

@endsection