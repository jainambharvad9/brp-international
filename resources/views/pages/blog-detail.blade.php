@extends('layouts.app')

@section('title', 'Blog - BRP International | Agricultural Export Insights')

@section('styles')
    <style>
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
        .page-header .breadcrumb-item+.breadcrumb-item::before {
            color: #CBD5E1;
        }

        /* ===== BLOG DETAIL STYLES ===== */
        .blog-detail-section {
            padding: 80px 0;
        }

        .blog-detail-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .blog-detail-header {
            margin-bottom: 40px;
        }

        .blog-detail-meta {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
            margin-bottom: 20px;
            font-size: 0.9rem;
            color: #6B7280;
        }

        .blog-detail-meta i {
            color: var(--brp-orange);
            margin-right: 6px;
        }

        .blog-detail-meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .blog-detail-title {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--brp-blue);
            line-height: 1.2;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        .blog-detail-category {
            display: inline-block;
            background: rgba(232, 122, 30, 0.1);
            color: var(--brp-orange);
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .blog-author-card {
            border: 2px solid #f0f1f3;
            border-radius: 16px;
            padding: 24px;
            background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
            margin: 40px 0;
        }

        .blog-author-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .blog-author-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--brp-orange) 0%, #d97706 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .blog-author-details h4 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--brp-blue);
            margin: 0 0 4px 0;
        }

        .blog-author-details p {
            font-size: 0.85rem;
            color: #9CA3AF;
            margin: 0;
        }

        .blog-detail-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 16px;
            margin: 40px 0;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .blog-content {
            font-size: 1.05rem;
            line-height: 1.9;
            color: #4B5563;
        }

        .blog-content h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--brp-blue);
            margin: 40px 0 20px 0;
            line-height: 1.3;
        }

        .blog-content h3 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--brp-blue);
            margin: 30px 0 15px 0;
        }

        .blog-content p {
            margin-bottom: 20px;
            text-align: justify;
        }

        .blog-content ul,
        .blog-content ol {
            margin: 20px 0 20px 30px;
            color: #4B5563;
        }

        .blog-content li {
            margin-bottom: 12px;
            line-height: 1.8;
        }

        .blog-content strong {
            color: var(--brp-blue);
            font-weight: 700;
        }

        .blog-content em {
            color: var(--brp-orange);
            font-style: italic;
        }

        .blog-highlight {
            background: linear-gradient(135deg, rgba(232, 122, 30, 0.05) 0%, rgba(232, 122, 30, 0.02) 100%);
            border-left: 4px solid var(--brp-orange);
            padding: 24px;
            border-radius: 8px;
            margin: 30px 0;
        }

        .blog-highlight p {
            margin: 0;
            font-style: italic;
            color: #4B5563;
        }

        .blog-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 40px 0;
            padding-top: 40px;
            border-top: 2px solid #f0f1f3;
        }

        .blog-tag {
            background: #f0f1f3;
            color: var(--brp-blue);
            padding: 8px 16px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .blog-tag:hover {
            background: var(--brp-orange);
            color: #fff;
        }

        /* Related Posts */
        .related-posts-section {
            margin-top: 80px;
            padding-top: 40px;
            border-top: 2px solid #f0f1f3;
        }

        .related-posts-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--brp-blue);
            margin-bottom: 30px;
        }

        .related-posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }

        .related-post-card {
            background: #fff;
            border: 1px solid #f0f1f3;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .related-post-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            border-color: rgba(232, 122, 30, 0.2);
        }

        .related-post-image {
            width: 100%;
            height: 160px;
            overflow: hidden;
        }

        .related-post-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .related-post-card:hover .related-post-image img {
            transform: scale(1.08);
        }

        .related-post-content {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .related-post-category {
            display: inline-block;
            background: rgba(232, 122, 30, 0.1);
            color: var(--brp-orange);
            font-size: 0.7rem;
            padding: 4px 10px;
            border-radius: 50px;
            font-weight: 700;
            margin-bottom: 8px;
            width: fit-content;
        }

        .related-post-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--brp-blue);
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .related-post-meta {
            font-size: 0.8rem;
            color: #9CA3AF;
            margin-top: auto;
        }

        /* CTA Section */
        .blog-cta-section {
            background: linear-gradient(135deg, var(--brp-blue) 0%, var(--brp-blue-light) 100%);
            padding: 60px 0;
            border-radius: 16px;
            margin: 60px 0;
            position: relative;
            overflow: hidden;
            color: #fff;
        }

        .blog-cta-section::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(232, 122, 30, 0.1);
            border-radius: 50%;
            pointer-events: none;
        }

        .blog-cta-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .blog-cta-section h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: #fff;
        }

        .blog-cta-section p {
            font-size: 1.05rem;
            color: #CBD5E1;
            margin-bottom: 24px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-cta {
            background: var(--brp-orange);
            color: #fff;
            padding: 14px 36px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            border: 2px solid var(--brp-orange);
        }

        .btn-cta:hover {
            background: transparent;
            color: var(--brp-orange);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header {
                padding: 60px 0;
            }

            .page-header h1 {
                font-size: 1.8rem;
            }

            .blog-detail-title {
                font-size: 1.8rem;
            }

            .blog-detail-image {
                height: 300px;
                margin: 30px 0;
            }

            .blog-content {
                font-size: 1rem;
                line-height: 1.8;
            }

            .blog-content h2 {
                font-size: 1.5rem;
                margin: 30px 0 15px 0;
            }

            .related-posts-grid {
                grid-template-columns: 1fr;
            }

            .blog-cta-section h2 {
                font-size: 1.5rem;
            }

            .blog-cta-section p {
                font-size: 0.95rem;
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
                    <h1>Our Blog</h1>
                    <p style="color: #CBD5E1; font-size: 1rem; max-width: 480px; margin: 0;">
                        Industry insights and agricultural expertise from BRP International.
                    </p>
                </div>
                <div class="col-lg-5 mt-4 mt-lg-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ url('/blog') }}">Blog</a></li>
                            <li class="breadcrumb-item active">Blog Post</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== BLOG DETAIL CONTENT ===== --}}
    <section class="blog-detail-section">
        <div class="container">
            <div class="blog-detail-container">
                {{-- Blog Header --}}
                <div class="blog-detail-header">
                    <span class="blog-detail-category">Products</span>
                    <h1 class="blog-detail-title">Benefits of Makhana: India's Superfood Gaining Global Recognition</h1>

                    <div class="blog-detail-meta">
                        <div class="blog-detail-meta-item">
                            <i class="bi bi-calendar3"></i>
                            <span>March 10, 2025</span>
                        </div>
                        <div class="blog-detail-meta-item">
                            <i class="bi bi-clock"></i>
                            <span>5 min read</span>
                        </div>
                        <div class="blog-detail-meta-item">
                            <i class="bi bi-eye"></i>
                            <span>2,450 views</span>
                        </div>
                    </div>
                </div>

                {{-- Featured Image --}}
                <img src="https://images.unsplash.com/photo-1604514628550-37477afdf4e3?w=900&q=80" alt="Blog Featured Image"
                    class="blog-detail-image">

                {{-- Author Card --}}
                <div class="blog-author-card">
                    <div class="blog-author-info">
                        <div class="blog-author-avatar">R</div>
                        <div class="blog-author-details">
                            <h4>Raj Kumar</h4>
                            <p>Agricultural Export Specialist | BRP International</p>
                        </div>
                    </div>
                </div>

                {{-- Blog Content --}}
                <article class="blog-content">
                    <p>
                        Makhana, also known as Fox Nuts or Gorgon Nuts, is a unique aquatic plant seed that has been
                        consumed in Asia for centuries.
                        In recent years, this traditional superfood has gained significant global recognition as
                        health-conscious consumers worldwide
                        seek nutritious plant-based snacking options. <strong>India, particularly Bihar, produces over 90%
                            of the world's makhana</strong>,
                        making it a crucial agricultural export commodity.
                    </p>

                    <h2>What Makes Makhana Special?</h2>
                    <p>
                        Makhana is the seed of the lotus plant that grows in water bodies across Asia. Unlike many snack
                        options, makhana is naturally
                        gluten-free, low in calories, and high in essential nutrients. The seed has a unique light, puffy
                        texture that makes it perfect
                        for both sweet and savory preparations.
                    </p>

                    <div class="blog-highlight">
                        <p>
                            "The global makhana market is expected to grow at a CAGR of 12% from 2024 to 2030, driven by
                            increasing demand from health-conscious consumers
                            and the rising popularity of plant-based snacks worldwide."
                        </p>
                    </div>

                    <h2>Nutritional Benefits</h2>
                    <p>
                        Makhana is packed with essential nutrients that make it an ideal superfood:
                    </p>
                    <ul>
                        <li><strong>High in Antioxidants:</strong> Contains polyphenols that help reduce inflammation and
                            protect against chronic diseases</li>
                        <li><strong>Low Glycemic Index:</strong> Helps regulate blood sugar levels, making it suitable for
                            diabetics</li>
                        <li><strong>Rich in Protein:</strong> Contains amino acids essential for muscle development and
                            repair</li>
                        <li><strong>High in Fiber:</strong> Supports digestive health and promotes satiety</li>
                        <li><strong>Mineral-Rich:</strong> Contains magnesium, iron, and phosphorus for bone health and
                            energy</li>
                    </ul>

                    <h2>Health Benefits at a Glance</h2>
                    <p>
                        Beyond its impressive nutritional profile, makhana offers numerous health benefits that contribute
                        to its rising popularity:
                    </p>

                    <h3>1. Heart Health Support</h3>
                    <p>
                        Makhana contains kaempferol, a flavonoid compound that has been studied for its cardiovascular
                        benefits. Regular consumption
                        may help reduce the risk of heart disease and improve overall cardiovascular function.
                    </p>

                    <h3>2. Anti-Inflammatory Properties</h3>
                    <p>
                        The polyphenols and antioxidants in makhana help reduce inflammation throughout the body, which is
                        linked to various chronic diseases.
                        This makes it an excellent choice for those seeking natural anti-inflammatory foods.
                    </p>

                    <h3>3. Bone Health</h3>
                    <p>
                        With a good mineral content including manganese, phosphorus, and magnesium, makhana supports bone
                        density and strength,
                        particularly beneficial for aging populations.
                    </p>

                    <h3>4. Digestive Wellness</h3>
                    <p>
                        The high fiber content aids digestion and promotes the growth of beneficial gut bacteria, supporting
                        overall digestive health
                        and potentially improving metabolism.
                    </p>

                    <h2>Global Market Demand</h2>
                    <p>
                        The international market for makhana has expanded significantly over the past decade. <em>Major
                            importing countries include
                            USA, United Kingdom, Australia, Canada, and several European nations</em>. Health food stores,
                        organic markets, and online
                        retailers worldwide now stock makhana products, indicating strong consumer demand.
                    </p>

                    <p>
                        Export quality makhana commands premium prices in international markets, particularly organic and
                        specialty varieties.
                        BRP International ensures that all makhana exports meet stringent international quality standards
                        and food safety regulations.
                    </p>

                    <h2>BRP International's Makhana Excellence</h2>
                    <p>
                        At BRP International, we source premium quality makhana directly from Bihar's finest producers. Our
                        commitment to excellence
                        ensures that every product undergoes rigorous quality testing and meets international food safety
                        standards including FSSAI,
                        APEDA, and ISO certifications.
                    </p>

                    <div class="blog-highlight">
                        <p>
                            We offer multiple varieties of makhana including raw makhana, roasted makhana, and organic grade
                            makhana,
                            packaged in bulk or retail sizes for export to global markets.
                        </p>
                    </div>

                    <h2>The Future of Makhana</h2>
                    <p>
                        As global interest in superfoods and plant-based nutrition continues to rise, makhana is poised for
                        even greater international
                        recognition. The combination of traditional agricultural practices, nutritional benefits, and
                        versatile culinary applications
                        positions makhana as a key agricultural export for India.
                    </p>

                    <p>
                        Exporters like BRP International play a crucial role in connecting Indian farmers and producers with
                        global consumers,
                        ensuring quality, sustainability, and fair trade practices throughout the supply chain.
                    </p>
                </article>

                {{-- Tags --}}
                <div class="blog-tags">
                    <a href="{{ url('/blog?filter=products') }}" class="blog-tag">Products</a>
                    <a href="{{ url('/blog?filter=health') }}" class="blog-tag">Health & Nutrition</a>
                    <a href="{{ url('/blog?filter=export') }}" class="blog-tag">Export</a>
                    <a href="{{ url('/blog?filter=market') }}" class="blog-tag">Market Trends</a>
                </div>

                {{-- CTA Section --}}
                <div class="blog-cta-section">
                    <div class="blog-cta-content">
                        <h2>Interested in Makhana Export?</h2>
                        <p>
                            Connect with BRP International for premium quality makhana exports. We provide competitive
                            pricing, reliable supply,
                            and full documentation support.
                        </p>
                        <a href="{{ url('/contact') }}" class="btn-cta">
                            <i class="bi bi-envelope"></i> Get in Touch
                        </a>
                    </div>
                </div>

                {{-- Related Posts --}}
                <div class="related-posts-section">
                    <h2 class="related-posts-title">Related Articles</h2>
                    <div class="related-posts-grid">
                        <a href="{{ url('/blog/2') }}" class="related-post-card"
                            style="text-decoration: none; color: inherit;">
                            <div class="related-post-image">
                                <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400&q=80"
                                    alt="Article">
                            </div>
                            <div class="related-post-content">
                                <span class="related-post-category">Health</span>
                                <h3 class="related-post-title">Health Benefits of Green Vegetables</h3>
                                <div class="related-post-meta">
                                    <i class="bi bi-calendar3"></i> March 8, 2025
                                </div>
                            </div>
                        </a>

                        <a href="{{ url('/blog/6') }}" class="related-post-card"
                            style="text-decoration: none; color: inherit;">
                            <div class="related-post-image">
                                <img src="https://images.unsplash.com/photo-1625246333195-78d9c38ad576?w=400&q=80"
                                    alt="Article">
                            </div>
                            <div class="related-post-content">
                                <span class="related-post-category">Products</span>
                                <h3 class="related-post-title">Organic Farming Benefits</h3>
                                <div class="related-post-meta">
                                    <i class="bi bi-calendar3"></i> February 20, 2025
                                </div>
                            </div>
                        </a>

                        <a href="{{ url('/blog/7') }}" class="related-post-card"
                            style="text-decoration: none; color: inherit;">
                            <div class="related-post-image">
                                <img src="https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=400&q=80"
                                    alt="Article">
                            </div>
                            <div class="related-post-content">
                                <span class="related-post-category">Market</span>
                                <h3 class="related-post-title">Global Demand for Indian Fruits</h3>
                                <div class="related-post-meta">
                                    <i class="bi bi-calendar3"></i> February 15, 2025
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection