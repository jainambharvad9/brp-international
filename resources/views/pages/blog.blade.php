@extends('layouts.app')

@section('title', 'Blog - BRP International | Agricultural Export Insights')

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

        /* ===== BLOG PAGE STYLES ===== */
        .blog-controls {
            display: flex;
            gap: 20px;
            margin-bottom: 50px;
            flex-wrap: wrap;
            align-items: center;
        }

        .blog-search-box {
            flex: 1;
            min-width: 280px;
            position: relative;
        }

        .blog-search-box input {
            width: 100%;
            padding: 14px 20px 14px 45px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .blog-search-box input:focus {
            outline: none;
            border-color: var(--brp-orange);
            box-shadow: 0 0 0 3px rgba(232, 122, 30, 0.1);
        }

        .blog-search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }

        .blog-filters {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 20px;
            border: 2px solid #e5e7eb;
            background: #fff;
            color: var(--brp-blue);
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--brp-orange);
            color: #fff;
            border-color: var(--brp-orange);
        }

        /* Blog Grid */
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        /* Blog Card */
        .blog-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: flex;
            flex-direction: column;
            border: 1px solid #f0f1f3;
        }

        .blog-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
            border-color: rgba(232, 122, 30, 0.2);
        }

        .blog-card-image {
            position: relative;
            width: 100%;
            height: 240px;
            overflow: hidden;
            background: linear-gradient(135deg, #f0f1f3 0%, #f8f9fa 100%);
        }

        .blog-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .blog-card:hover .blog-card-image img {
            transform: scale(1.08);
        }

        .blog-card-badge {
            position: absolute;
            top: 16px;
            right: 16px;
            background: linear-gradient(135deg, var(--brp-orange) 0%, #d97706 100%);
            color: #fff;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            box-shadow: 0 4px 12px rgba(232, 122, 30, 0.3);
        }

        .blog-card-content {
            padding: 24px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .blog-card-meta {
            display: flex;
            gap: 16px;
            margin-bottom: 12px;
            font-size: 0.85rem;
            color: #9ca3af;
        }

        .blog-card-meta i {
            color: var(--brp-orange);
            margin-right: 4px;
        }

        .blog-card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--brp-blue);
            margin-bottom: 12px;
            line-height: 1.4;
            transition: color 0.3s ease;
        }

        .blog-card:hover .blog-card-title {
            color: var(--brp-orange);
        }

        .blog-card-desc {
            font-size: 0.95rem;
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .blog-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #f0f1f3;
            padding-top: 16px;
        }

        .blog-author {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #6b7280;
        }

        .blog-author-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--brp-orange) 0%, #d97706 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .blog-read-more {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--brp-orange);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .blog-read-more:hover {
            gap: 12px;
            color: #d97706;
        }

        /* Pagination */
        .blog-pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 60px;
            flex-wrap: wrap;
        }

        .page-link {
            padding: 10px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            color: var(--brp-blue);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
        }

        .page-link:hover,
        .page-link.active {
            background: var(--brp-orange);
            color: #fff;
            border-color: var(--brp-orange);
        }

        /* Empty State */
        .blog-empty {
            text-align: center;
            padding: 80px 20px;
        }

        .blog-empty-icon {
            font-size: 5rem;
            color: #d1d5db;
            margin-bottom: 20px;
        }

        .blog-empty h3 {
            font-size: 1.5rem;
            color: var(--brp-blue);
            margin-bottom: 10px;
            font-weight: 700;
        }

        .blog-empty p {
            color: #9ca3af;
            margin-bottom: 30px;
            font-size: 1rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .page-header h1 {
                font-size: 2rem;
            }

            .blog-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                gap: 24px;
            }
        }

        @media (max-width: 768px) {
            .page-header {
                padding: 60px 0;
            }

            .page-header h1 {
                font-size: 1.8rem;
            }

            .blog-controls {
                flex-direction: column;
            }

            .blog-search-box {
                min-width: 100%;
            }

            .blog-filters {
                width: 100%;
                justify-content: flex-start;
                overflow-x: auto;
                padding-bottom: 8px;
            }

            .blog-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .blog-card-image {
                height: 200px;
            }

            .blog-card-content {
                padding: 20px;
            }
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
    </style>
@endsection

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="page-header">
        <div class="container">
            <span class="section-tag">
                <i class="bi bi-patch-check-fill me-1"></i> Blog
            </span>
            <h1>Our <span style="color: var(--brp-orange);"> Blog</span></h1>
            <p class="lead">
                Industry insights, agricultural trends, and export knowledge to help you stay updated with the
                latest in global agricultural trade.
            </p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">Blog</li>
                </ol>
            </nav>
        </div>

    </div>

    {{-- ===== BLOG CONTENT ===== --}}
    <section class="py-5">
        <div class="container">
            <!-- Search & Filters -->
            <div class="blog-controls">
                <div class="blog-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="blogSearch" placeholder="Search articles by title or keyword...">
                </div>
                <div class="blog-filters">
                    <button class="filter-btn active" data-filter="all">All</button>
                    <button class="filter-btn" data-filter="products">Products</button>
                    <button class="filter-btn" data-filter="export">Export Tips</button>
                    <button class="filter-btn" data-filter="health">Health & Nutrition</button>
                    <button class="filter-btn" data-filter="market">Market Trends</button>
                </div>
            </div>

            <!-- Blog Grid -->
            <div class="blog-grid" id="blogGrid">
                @forelse ($blogs as $blog)
                    <div class="blog-card" data-category="{{ strtolower($blog->category) }}"
                        data-title="{{ strtolower($blog->title) }}">
                        <div class="blog-card-image">
                            <img src="{{ $blog->featured_image ?? ($blog->image ? asset('storage/' . $blog->image) : 'https://images.unsplash.com/photo-1604514628550-37477afdf4e3?w=600&q=80') }}"
                                alt="{{ $blog->title }}" loading="lazy">
                            <span class="blog-card-badge">{{ ucfirst($blog->category ?? 'Blog') }}</span>
                        </div>
                        <div class="blog-card-content">
                            <div class="blog-card-meta">
                                <span><i
                                        class="bi bi-calendar3"></i>{{ $blog->published_at ? $blog->published_at->format('F d, Y') : 'Date TBA' }}</span>
                                <span><i class="bi bi-clock"></i>{{ $blog->read_time ?? 5 }} min read</span>
                            </div>
                            <h3 class="blog-card-title">{{ $blog->title }}</h3>
                            <p class="blog-card-desc">{{ $blog->excerpt ?? substr($blog->content, 0, 150) . '...' }}</p>
                            <div class="blog-card-footer">
                                <div class="blog-author">
                                    <div class="blog-author-avatar">{{ substr($blog->author ?? 'A', 0, 1) }}</div>
                                    <span>{{ $blog->author ?? 'BRP International' }}</span>
                                </div>
                                <a href="{{ route('blog.show', $blog->slug) }}" class="blog-read-more">
                                    Read More <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">No blog articles available at the moment.</p>
                    </div>
                @endforelse
            </div>

            <!-- Empty State (Hidden by default) -->
            <div class="blog-empty" id="blogEmpty" style="display: none;">
                <div class="blog-empty-icon"><i class="bi bi-search"></i></div>
                <h3>No Articles Found</h3>
                <p>Try adjusting your search or filter criteria to find what you're looking for.</p>
            </div>

            <!-- Pagination -->
            <nav class="blog-pagination">
                <a href="#" class="page-link active">1</a>
                <a href="#" class="page-link">2</a>
                <a href="#" class="page-link">3</a>
                <a href="#" class="page-link"><i class="bi bi-chevron-right"></i></a>
            </nav>
        </div>
    </section>

@endsection

@section('scripts')
    <script>
        // Blog filtering and search functionality
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('blogSearch');
            const filterBtns = document.querySelectorAll('.filter-btn');
            const blogCards = document.querySelectorAll('.blog-card');
            const blogGrid = document.getElementById('blogGrid');
            const blogEmpty = document.getElementById('blogEmpty');

            // Filter by category
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    filterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    const category = this.getAttribute('data-filter');
                    filterCards(category, searchInput.value.toLowerCase());
                });
            });

            // Search functionality
            searchInput.addEventListener('input', function () {
                const activeFilter = document.querySelector('.filter-btn.active');
                const category = activeFilter.getAttribute('data-filter');
                filterCards(category, this.value.toLowerCase());
            });

            function filterCards(category, searchTerm) {
                let visibleCount = 0;

                blogCards.forEach(card => {
                    const cardCategory = card.getAttribute('data-category');
                    const cardTitle = card.getAttribute('data-title');

                    const matchesCategory = category === 'all' || cardCategory === category;
                    const matchesSearch = cardTitle.includes(searchTerm);

                    if (matchesCategory && matchesSearch) {
                        card.style.display = '';
                        visibleCount++;
                        setTimeout(() => card.style.opacity = '1', 10);
                    } else {
                        card.style.opacity = '0';
                        setTimeout(() => card.style.display = 'none', 300);
                    }
                });

                // Show empty state if no results
                if (visibleCount === 0) {
                    blogGrid.style.display = 'none';
                    blogEmpty.style.display = 'block';
                } else {
                    blogGrid.style.display = 'grid';
                    blogEmpty.style.display = 'none';
                }
            }
        });
    </script>
@endsection
{{-- flex-wrap: wrap;
align-items: center;
}

.blog-search-box {
flex: 1;
min-width: 280px;
position: relative;
}

.blog-search-box input {
width: 100%;
padding: 14px 20px 14px 45px;
border: 2px solid #e5e7eb;
border-radius: 12px;
font-size: 1rem;
transition: all 0.3s ease;
}

.blog-search-box input:focus {
outline: none;
border-color: var(--brp-orange);
box-shadow: 0 0 0 3px rgba(232, 122, 30, 0.1);
}

.blog-search-box i {
position: absolute;
left: 15px;
top: 50%;
transform: translateY(-50%);
color: #9ca3af;
}

.blog-filters {
display: flex;
gap: 12px;
flex-wrap: wrap;
}

.filter-btn {
padding: 10px 20px;
border: 2px solid #e5e7eb;
background: #fff;
color: var(--brp-blue);
border-radius: 25px;
font-weight: 600;
cursor: pointer;
transition: all 0.3s ease;
font-size: 0.9rem;
}

.filter-btn:hover,
.filter-btn.active {
background: var(--brp-orange);
color: #fff;
border-color: var(--brp-orange);
}

/* Blog Grid */
.blog-grid {
display: grid;
grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
gap: 30px;
margin-bottom: 60px;
}

/* Blog Card */
.blog-card {
background: #fff;
border-radius: 16px;
overflow: hidden;
box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
display: flex;
flex-direction: column;
border: 1px solid #f0f1f3;
}

.blog-card:hover {
transform: translateY(-8px);
box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
border-color: rgba(232, 122, 30, 0.2);
}

.blog-card-image {
position: relative;
width: 100%;
height: 240px;
overflow: hidden;
background: linear-gradient(135deg, #f0f1f3 0%, #f8f9fa 100%);
}

.blog-card-image img {
width: 100%;
height: 100%;
object-fit: cover;
transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.blog-card:hover .blog-card-image img {
transform: scale(1.08);
}

.blog-card-badge {
position: absolute;
top: 16px;
right: 16px;
background: linear-gradient(135deg, var(--brp-orange) 0%, #d97706 100%);
color: #fff;
padding: 6px 14px;
border-radius: 20px;
font-size: 0.75rem;
font-weight: 700;
letter-spacing: 0.5px;
text-transform: uppercase;
box-shadow: 0 4px 12px rgba(232, 122, 30, 0.3);
}

.blog-card-content {
padding: 24px;
flex-grow: 1;
display: flex;
flex-direction: column;
}

.blog-card-meta {
display: flex;
gap: 16px;
margin-bottom: 12px;
font-size: 0.85rem;
color: #9ca3af;
}

.blog-card-meta i {
color: var(--brp-orange);
margin-right: 4px;
}

.blog-card-title {
font-size: 1.25rem;
font-weight: 700;
color: var(--brp-blue);
margin-bottom: 12px;
line-height: 1.4;
transition: color 0.3s ease;
}

.blog-card:hover .blog-card-title {
color: var(--brp-orange);
}

.blog-card-desc {
font-size: 0.95rem;
color: #6b7280;
line-height: 1.6;
margin-bottom: 20px;
flex-grow: 1;
}

.blog-card-footer {
display: flex;
justify-content: space-between;
align-items: center;
border-top: 1px solid #f0f1f3;
padding-top: 16px;
}

.blog-author {
display: flex;
align-items: center;
gap: 8px;
font-size: 0.85rem;
color: #6b7280;
}

.blog-author-avatar {
width: 28px;
height: 28px;
border-radius: 50%;
background: linear-gradient(135deg, var(--brp-orange) 0%, #d97706 100%);
display: flex;
align-items: center;
justify-content: center;
color: #fff;
font-weight: 700;
font-size: 0.8rem;
}

.blog-read-more {
display: inline-flex;
align-items: center;
gap: 8px;
color: var(--brp-orange);
font-weight: 600;
text-decoration: none;
transition: all 0.3s ease;
}

.blog-read-more:hover {
gap: 12px;
color: #d97706;
}

/* Pagination */
.blog-pagination {
display: flex;
justify-content: center;
gap: 8px;
margin-top: 60px;
flex-wrap: wrap;
}

.page-link {
padding: 10px 14px;
border: 2px solid #e5e7eb;
border-radius: 8px;
color: var(--brp-blue);
text-decoration: none;
font-weight: 600;
transition: all 0.3s ease;
display: inline-flex;
align-items: center;
justify-content: center;
min-width: 40px;
}

.page-link:hover,
.page-link.active {
background: var(--brp-orange);
color: #fff;
border-color: var(--brp-orange);
}

/* Empty State */
.blog-empty {
text-align: center;
padding: 80px 20px;
}

.blog-empty-icon {
font-size: 5rem;
color: #d1d5db;
margin-bottom: 20px;
}

.blog-empty h3 {
font-size: 1.5rem;
color: var(--brp-blue);
margin-bottom: 10px;
font-weight: 700;
}

.blog-empty p {
color: #9ca3af;
margin-bottom: 30px;
font-size: 1rem;
}

/* Responsive */
@media (max-width: 992px) {
.blog-header h1 {
font-size: 2.5rem;
}

.blog-header p {
font-size: 1.05rem;
}

.blog-grid {
grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
gap: 24px;
}
}

@media (max-width: 768px) {
.blog-header {
padding: 60px 0;
}

.blog-header h1 {
font-size: 2rem;
}

.blog-header p {
font-size: 1rem;
}

.blog-controls {
flex-direction: column;
}

.blog-search-box {
min-width: 100%;
}

.blog-filters {
width: 100%;
justify-content: flex-start;
overflow-x: auto;
padding-bottom: 8px;
}

.blog-grid {
grid-template-columns: 1fr;
gap: 20px;
}

.blog-card-image {
height: 200px;
}

.blog-card-content {
padding: 20px;
}
} --}}
</style>


@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="page-header">
        <div class="container">
            <div class="blog-header-content">
                <h1>Our Blog</h1>
                <p>Industry insights, agricultural trends, and export knowledge to help you stay updated with the latest in
                    global agricultural trade.</p>
            </div>
        </div>
        </section>

        <!-- ===== BLOG CONTENT ===== -->
        <section class="py-5">
            <div class="container">
                <!-- Search & Filters -->
                <div class="blog-controls">
                    <div class="blog-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="blogSearch" placeholder="Search articles by title or keyword...">
                    </div>
                    <div class="blog-filters">
                        <button class="filter-btn active" data-filter="all">All</button>
                        <button class="filter-btn" data-filter="products">Products</button>
                        <button class="filter-btn" data-filter="export">Export Tips</button>
                        <button class="filter-btn" data-filter="health">Health & Nutrition</button>
                        <button class="filter-btn" data-filter="market">Market Trends</button>
                    </div>
                </div>

                <!-- Blog Grid -->
                <div class="blog-grid" id="blogGrid">
                    @php
                        $blogs = [
                            [
                                'id' => 1,
                                'title' => 'Benefits of Makhana: India\'s Superfood Gaining Global Recognition',
                                'desc' => 'Discover why Makhana (Fox Nuts) from Bihar is becoming a global superfood phenomenon. Learn about its nutritional benefits, health advantages, and why international markets are increasingly demanding Indian Makhana.',
                                'image' => 'https://images.unsplash.com/photo-1604514628550-37477afdf4e3?w=600&q=80',
                                'category' => 'products',
                                'author' => 'Raj Kumar',
                                'date' => 'March 10, 2025',
                                'readTime' => '5 min read'
                            ],
                            [
                                'id' => 2,
                                'title' => 'Health Benefits of Green Vegetables You Should Know',
                                'desc' => 'Explore the remarkable health benefits of green vegetables including spinach, broccoli, and drumstick. From immunity boosting to disease prevention, learn why Indian green vegetables are nutritional powerhouses.',
                                'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600&q=80',
                                'category' => 'health',
                                'author' => 'Priya Singh',
                                'date' => 'March 8, 2025',
                                'readTime' => '6 min read'
                            ],
                            [
                                'id' => 3,
                                'title' => 'Indian Vegetable Export Market: Trends and Opportunities',
                                'desc' => 'An in-depth analysis of the Indian vegetable export market, its growth trajectory, major export destinations, and lucrative opportunities for exporters. Understand market dynamics and competitive advantages.',
                                'image' => 'https://images.unsplash.com/photo-1488459716781-6f3ee8e8a96a?w=600&q=80',
                                'category' => 'market',
                                'author' => 'Amit Patel',
                                'date' => 'March 5, 2025',
                                'readTime' => '7 min read'
                            ],
                            [
                                'id' => 4,
                                'title' => 'Complete Guide to Exporting Fresh Produce: Standards and Compliance',
                                'desc' => 'Everything you need to know about exporting fresh agricultural products. Learn about FSSAI standards, APEDA registration, ISO certifications, and international compliance requirements for successful exports.',
                                'image' => 'https://images.unsplash.com/photo-1583566745243-b8bd34b08c92?w=600&q=80',
                                'category' => 'export',
                                'author' => 'Raj Kumar',
                                'date' => 'February 28, 2025',
                                'readTime' => '8 min read'
                            ],
                            [
                                'id' => 5,
                                'title' => 'Cold Chain Logistics: Preserving Freshness During Shipment',
                                'desc' => 'Master the art of maintaining product freshness from farm to international markets. Explore advanced cold chain logistics techniques, temperature management, and packaging innovations used by BRP International.',
                                'image' => 'https://images.unsplash.com/photo-1530124566582-a618bc2615dc?w=600&q=80',
                                'category' => 'export',
                                'author' => 'Priya Singh',
                                'date' => 'February 25, 2025',
                                'readTime' => '6 min read'
                            ],
                            [
                                'id' => 6,
                                'title' => 'Organic Farming: Benefits and the Future of Agriculture',
                                'desc' => 'Understand the shift towards organic farming practices and their impact on agricultural exports. Learn about organic certification, premium pricing opportunities, and sustainable farming methods.',
                                'image' => 'https://images.unsplash.com/photo-1625246333195-78d9c38ad576?w=600&q=80',
                                'category' => 'products',
                                'author' => 'Amit Patel',
                                'date' => 'February 20, 2025',
                                'readTime' => '5 min read'
                            ],
                            [
                                'id' => 7,
                                'title' => 'Global Demand for Indian Fruits: Market Analysis 2025',
                                'desc' => 'Analyze the rising global demand for Indian fruits like bananas, grapes, and citrus. Discover key importing countries, price trends, and strategies to maximize profit margins in the fruit export business.',
                                'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=600&q=80',
                                'category' => 'market',
                                'author' => 'Raj Kumar',
                                'date' => 'February 15, 2025',
                                'readTime' => '7 min read'
                            ],
                            [
                                'id' => 8,
                                'title' => 'Sustainable Packaging Solutions for Agricultural Exports',
                                'desc' => 'Deep dive into eco-friendly packaging innovations for agricultural products. Learn how sustainable packaging not only protects the environment but also enhances brand value and reduces costs.',
                                'image' => 'https://images.unsplash.com/photo-1578500494198-246f612d03b3?w=600&q=80',
                                'category' => 'export',
                                'author' => 'Priya Singh',
                                'date' => 'February 10, 2025',
                                'readTime' => '6 min read'
                            ],
                            [
                                'id' => 9,
                                'title' => 'Food Safety Standards for International Markets',
                                'desc' => 'Essential guide to meeting international food safety standards. Understand HACCP principles, traceability requirements, and quality assurance protocols for global agricultural trade.',
                                'image' => 'https://images.unsplash.com/photo-1567427181402-716f8fef4778?w=600&q=80',
                                'category' => 'health',
                                'author' => 'Amit Patel',
                                'date' => 'February 5, 2025',
                                'readTime' => '7 min read'
                            ],
                        ];
                    @endphp

                    @foreach ($blogs as $blog)
                        <div class="blog-card" data-category="{{ $blog['category'] }}"
                            data-title="{{ strtolower($blog['title']) }}">
                            <div class="blog-card-image">
                                <img src="{{ $blog['image'] }}" alt="{{ $blog['title'] }}" loading="lazy">
                                <span class="blog-card-badge">{{ ucfirst($blog['category']) }}</span>
                            </div>
                            <div class="blog-card-content">
                                <div class="blog-card-meta">
                                    <span><i class="bi bi-calendar3"></i>{{ $blog['date'] }}</span>
                                    <span><i class="bi bi-clock"></i>{{ $blog['readTime'] }}</span>
                                </div>
                                <h3 class="blog-card-title">{{ $blog['title'] }}</h3>
                                <p class="blog-card-desc">{{ $blog['desc'] }}</p>
                                <div class="blog-card-footer">
                                    <div class="blog-author">
                                        <div class="blog-author-avatar">{{ substr($blog['author'], 0, 1) }}</div>
                                        <span>{{ $blog['author'] }}</span>
                                    </div>
                                    <a href="{{ url('/blog/' . $blog['id']) }}" class="blog-read-more">
                                        Read More <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Empty State (Hidden by default) -->
                <div class="blog-empty" id="blogEmpty" style="display: none;">
                    <div class="blog-empty-icon"><i class="bi bi-search"></i></div>
                    <h3>No Articles Found</h3>
                    <p>Try adjusting your search or filter criteria to find what you're looking for.</p>
                </div>

                <!-- Pagination -->
                <nav class="blog-pagination">
                    <a href="#" class="page-link active">1</a>
                    <a href="#" class="page-link">2</a>
                    <a href="#" class="page-link">3</a>
                    <a href="#" class="page-link"><i class="bi bi-chevron-right"></i></a>
                </nav>
            </div>
        </section>

@endsection

    @section('scripts')
        <script>
            // Blog filtering and search functionality
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('blogSearch');
                const filterBtns = document.querySelectorAll('.filter-btn');
                const blogCards = document.querySelectorAll('.blog-card');
                const blogGrid = document.getElementById('blogGrid');
                const blogEmpty = document.getElementById('blogEmpty');

                // Filter by category
                filterBtns.forEach(btn => {
                    btn.addEventListener('click', function () {
                        filterBtns.forEach(b => b.classList.remove('active'));
                        this.classList.add('active');

                        const category = this.getAttribute('data-filter');
                        filterCards(category, searchInput.value.toLowerCase());
                    });
                });

                // Search functionality
                searchInput.addEventListener('input', function () {
                    const activeFilter = document.querySelector('.filter-btn.active');
                    const category = activeFilter.getAttribute('data-filter');
                    filterCards(category, this.value.toLowerCase());
                });

                function filterCards(category, searchTerm) {
                    let visibleCount = 0;

                    blogCards.forEach(card => {
                        const cardCategory = card.getAttribute('data-category');
                        const cardTitle = card.getAttribute('data-title');

                        const matchesCategory = category === 'all' || cardCategory === category;
                        const matchesSearch = cardTitle.includes(searchTerm);

                        if (matchesCategory && matchesSearch) {
                            card.style.display = '';
                            visibleCount++;
                            setTimeout(() => card.style.opacity = '1', 10);
                        } else {
                            card.style.opacity = '0';
                            setTimeout(() => card.style.display = 'none', 300);
                        }
                    });

                    // Show empty state if no results
                    if (visibleCount === 0) {
                        blogGrid.style.display = 'none';
                        blogEmpty.style.display = 'block';
                    } else {
                        blogGrid.style.display = 'grid';
                        blogEmpty.style.display = 'none';
                    }
                }
            });
        </script>
    @endsection