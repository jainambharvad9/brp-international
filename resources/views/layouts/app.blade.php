<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BRP International - Export Company')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('logo/logo.ico') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --brp-orange: #E87A1E;
            --brp-orange-dark: #D06A10;
            --brp-blue: #1B2A4A;
            --brp-blue-light: #243660;
            --brp-white: #FFFFFF;
            --brp-light-gray: #F8F9FA;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--brp-white);
            color: #333;
        }

        /* ===== TOP BAR ===== */
        .top-bar {
            background-color: var(--brp-blue);
            color: var(--brp-white);
            font-size: 0.85rem;
            padding: 8px 0;
        }

        .top-bar a {
            color: var(--brp-white);
            text-decoration: none;
            transition: color 0.3s;
        }

        .top-bar a:hover {
            color: var(--brp-orange);
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background-color: var(--brp-white);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            padding: 12px 0;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            padding: 6px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: var(--brp-blue) !important;
        }

        .navbar-brand span {
            color: var(--brp-orange);
        }

        .navbar .nav-link {
            color: var(--brp-blue) !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 8px 16px !important;
            position: relative;
            transition: color 0.3s;
        }

        .navbar .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background-color: var(--brp-orange);
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            transition: width 0.3s;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: var(--brp-orange) !important;
        }

        .navbar .nav-link:hover::after,
        .navbar .nav-link.active::after {
            width: 60%;
        }

        .btn-quote {
            background-color: var(--brp-orange);
            color: var(--brp-white) !important;
            border: none;
            padding: 8px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .btn-quote:hover {
            background-color: var(--brp-orange-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(232, 122, 30, 0.4);
        }

        /* ===== FOOTER ===== */
        .footer {
            background-color: var(--brp-blue);
            color: #CBD5E1;
            padding: 60px 0 0;
        }

        .footer h5 {
            color: var(--brp-white);
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer h5::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 3px;
            background-color: var(--brp-orange);
            border-radius: 2px;
        }

        .footer p,
        .footer li {
            font-size: 0.9rem;
            line-height: 1.8;
        }

        .footer a {
            color: #CBD5E1;
            text-decoration: none;
            transition: all 0.3s;
        }

        .footer a:hover {
            color: var(--brp-orange);
            padding-left: 5px;
        }

        .footer ul {
            list-style: none;
            padding: 0;
        }

        .footer ul li {
            padding: 4px 0;
        }

        .footer ul li i {
            color: var(--brp-orange);
            margin-right: 8px;
            font-size: 0.75rem;
        }

        .footer-contact li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 6px 0;
        }

        .footer-contact li i {
            color: var(--brp-orange);
            font-size: 1rem;
            margin-top: 4px;
        }

        .footer-bottom {
            background-color: rgba(0, 0, 0, 0.2);
            padding: 18px 0;
            margin-top: 40px;
            font-size: 0.85rem;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #CBD5E1;
            margin-right: 8px;
            transition: all 0.3s;
        }

        .social-icons a:hover {
            background-color: var(--brp-orange);
            border-color: var(--brp-orange);
            color: var(--brp-white);
            padding-left: 0;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            background: linear-gradient(135deg, var(--brp-blue) 0%, var(--brp-blue-light) 100%);
            padding: 60px 0;
            color: var(--brp-white);
            text-align: center;
        }

        .page-header h1 {
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 10px;
        }

        .page-header .breadcrumb {
            justify-content: center;
            margin-bottom: 0;
        }

        .page-header .breadcrumb-item a {
            color: var(--brp-orange);
            text-decoration: none;
        }

        .page-header .breadcrumb-item.active {
            color: #CBD5E1;
        }

        .page-header .breadcrumb-item+.breadcrumb-item::before {
            color: #CBD5E1;
        }

        /* ===== SCROLL TO TOP ===== */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 45px;
            height: 45px;
            background-color: var(--brp-orange);
            color: var(--brp-white);
            border: none;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            z-index: 999;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(232, 122, 30, 0.4);
        }

        .scroll-top:hover {
            background-color: var(--brp-orange-dark);
            transform: translateY(-3px);
        }

        .scroll-top.show {
            display: flex;
        }

        @yield('styles')
    </style>
</head>

<body>

    <!-- ===== TOP BAR ===== -->
    <div class="top-bar d-none d-lg-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <span><i class="bi bi-envelope me-2"></i> export@brpinternationals.com</span>
                    <span class="ms-4"><i class="bi bi-whatsapp me-2"></i> +91-80580-01915</span>
                </div>
                <div class="col-md-6 text-end">
                    <a href="https://www.instagram.com/brp_international?igsh=MXNrenN4MTlobWhuNA%3D%3D&utm_source=qr"
                        target="_blank" class="me-3" title="Follow us on Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://wa.me/918058001915" target="_blank" class="me-3" title="Chat on WhatsApp"><i
                            class="bi bi-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}" style="display: flex; align-items: center; gap: 8px;">
                <img src="{{ asset('logo/logo.png') }}" alt="BRP International Logo" style="height: 50px; width: auto;">
                <!-- <span>BRP <span style="color: var(--brp-orange);">International</span></span> -->
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('about') ? 'active' : '' }}"
                            href="{{ url('/about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('products') ? 'active' : '' }}"
                            href="{{ url('/products') }}">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('certificates') ? 'active' : '' }}"
                            href="{{ url('/certificates') }}">Certificates</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('blog') ? 'active' : '' }}"
                            href="{{ url('/blog') }}">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}"
                            href="{{ url('/contact') }}">Contact</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-quote" href="{{ url('/contact') }}">Get Quote</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===== MAIN CONTENT ===== -->
    <main>
        @yield('content')
    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">

                <!-- Company About -->
                <div class="col-lg-4 col-md-6">
                    <h5>About BRP International</h5>
                    <p>At BRP International, we are proud to be a third-generation business specializing in the sourcing
                        and export of premium quality fruits, vegetables, and makhana. With decades of experience in the
                        agricultural trade, our family has built a strong reputation for trust, quality, and
                        consistency. We combine traditional agricultural knowledge with modern export practices to bring
                        the richness of Indian farms to customers around the world.</p>
                    <div class="social-icons mt-3">
                        <a href="https://www.instagram.com/brp_international?igsh=MXNrenN4MTlobWhuNA%3D%3D&utm_source=qr"
                            target="_blank" title="Follow us on Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="https://wa.me/918058001915" target="_blank" title="Chat on WhatsApp"><i
                                class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><i class="bi bi-chevron-right"></i><a href="{{ url('/') }}">Home</a></li>
                        <li><i class="bi bi-chevron-right"></i><a href="{{ url('/about') }}">About Us</a></li>
                        <li><i class="bi bi-chevron-right"></i><a href="{{ url('/products') }}">Products</a></li>
                        <li><i class="bi bi-chevron-right"></i><a href="{{ url('/certificates') }}">Certificates</a>
                        </li>
                        <li><i class="bi bi-chevron-right"></i><a href="{{ url('/blog') }}">Blog</a></li>
                        <li><i class="bi bi-chevron-right"></i><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>

                <!-- Instagram Feed -->
                <div class="col-lg-3 col-md-6">
                    <h5>Follow Us on Instagram</h5>
                    <div class="instagram-embed-container">
                        <!-- Instagram Profile Header -->
                        <div class="text-center mb-3">
                            <a href="https://www.instagram.com/brp_international/" target="_blank"
                                rel="noopener noreferrer" style="text-decoration: none;">
                                <div class="d-flex align-items-center gap-2 mb-2 justify-content-center">
                                    <div
                                        style="width: 40px; height: 40px; background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <i class="bi bi-instagram" style="font-size: 1.3rem; color: #fff;"></i>
                                    </div>
                                    <div class="text-start">
                                        <h6 style="font-weight: 600; color: #CBD5E1; margin: 0; font-size: 0.95rem;">
                                            brp_international</h6>
                                        <p style="font-size: 0.7rem; color: #94A3B8; margin: 0;">M.K.Exports | Leading
                                            Exporter</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Instagram Embed Widget -->
                        <div style="max-width: 100%; margin: 0 auto;">
                            <blockquote class="instagram-media"
                                data-instgrm-permalink="https://www.instagram.com/brp_international/"
                                data-instgrm-version="14"
                                style="background:#FFF; border:0; border-radius:12px; box-shadow:0 0 1px 0 rgba(0,0,0,0.5),0 1px 10px 0 rgba(0,0,0,0.15); margin: 1px; max-width:540px; min-width:100%; padding:0; width:99.375%; width:-webkit-calc(100% - 2px); width:calc(100% - 2px);">
                            </blockquote>
                        </div>

                        <!-- Alternative: Direct Link -->
                        <div class="text-center mt-3">
                            <a href="https://www.instagram.com/brp_international/" target="_blank"
                                rel="noopener noreferrer" class="btn btn-sm"
                                style="background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%); color: #fff; border: none; border-radius: 8px; padding: 8px 24px; font-weight: 600; font-size: 0.85rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                                <i class="bi bi-instagram"></i> View Full Profile
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <h5>Contact Info</h5>
                    <ul class="footer-contact">
                        <li>
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>Milanpara, Khusibaugh, Purnia East, Purnia, Bihar 854305, India</span>
                        </li>
                        <li>
                            <i class="bi bi-telephone-fill"></i>
                            <span>+91 8058001915</span>
                        </li>
                        <li>
                            <i class="bi bi-envelope-fill"></i>
                            <span><a href="mailto:brpinternational7511@gmail.com"
                                    style="color: #CBD5E1; text-decoration: none;">brpinternational7511@gmail.com</a></span>
                        </li>
                        <li>
                            <i class="bi bi-whatsapp"></i>
                            <span><a href="https://wa.me/918058001915" target="_blank"
                                    style="color: #CBD5E1; text-decoration: none;">WhatsApp: +91 8058001915</a></span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="mb-0">&copy; {{ date('Y') }} BRP International. All Rights Reserved.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <a href="#" class="me-3">Privacy Policy</a>
                        <a href="#">Terms & Conditions</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button class="scroll-top" id="scrollTop">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function () {
            const navbar = document.querySelector('.navbar');
            const scrollTop = document.getElementById('scrollTop');

            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }

            // Scroll to top button
            if (window.scrollY > 300) {
                scrollTop.classList.add('show');
            } else {
                scrollTop.classList.remove('show');
            }
        });

        // Scroll to top
        document.getElementById('scrollTop').addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>

    <!-- Instagram Embed Script -->
    <script async src="//www.instagram.com/embed.js"></script>

    @yield('scripts')
</body>

</html>