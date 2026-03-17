<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Certificate;
use App\Models\Product;
use App\Models\ProductCategory;

class HomeController extends Controller
{
    /**
     * Display home page with featured products, certificates, and latest blogs
     * 
     * Route: GET /
     * Uses eager loading and efficient queries for optimal performance
     */
    public function index()
    {
        // Fetch all product categories with their products, ordered by sort_order
        // Eager loading: with('products') avoids N+1 queries
        $categories = ProductCategory::with([
            'products' => function ($query) {
                $query->where('is_featured', true)
                    ->orderBy('sort_order')
                    ->limit(6);
            }
        ])
            ->orderBy('sort_order')
            ->get();

        // Fetch featured products (is_featured = 1) from all categories
        // Eager load category relationship to avoid additional queries
        // Limit to 3 products for home page display
        $featuredProducts = Product::where('is_featured', true)
            ->with('category')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(3)
            ->get();

        // Fetch all certificates, sorted by sort_order
        // Certificates are displayed in a testimonials/certifications section
        $certificates = Certificate::orderBy('sort_order')
            ->get();

        // Fetch latest 3 published blogs
        // Uses scopePublished() from Blog model to filter only published articles
        // Orders by published_at in descending order (latest first)
        $blogs = Blog::published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        // Compact data and send to home view
        // $categories - all product categories with featured products
        // $featuredProducts - featured products for hero/featured section
        // $certificates - certificates/achievements for trust section
        // $blogs - latest blog articles for blog section
        return view('pages.home', compact('categories', 'featuredProducts', 'certificates', 'blogs'));
    }
}
