<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;

class ProductController extends Controller
{
    /**
     * Display all product categories with their products
     * 
     * Route: GET /products
     * Uses eager loading to optimize database queries
     */
    public function index()
    {
        // Fetch all categories with their products, ordered by sort_order
        // Eager loading: with('products') loads all products in one query instead of N+1 queries
        $categories = ProductCategory::with([
            'products' => function ($query) {
                $query->orderBy('sort_order')->orderBy('name');
            }
        ])
            ->orderBy('sort_order')
            ->get();

        return view('pages.products', compact('categories'));
    }

    /**
     * Display product details page
     * 
     * Route: GET /products/{slug}
     * Fetches a single product by slug with its category and related products
     * Uses eager loading to minimize database queries
     */
    public function show($slug)
    {
        // Fetch product by slug with eager loading of category relationship
        // Eager loading: with('category') avoids additional query to fetch category
        $product = Product::where('slug', $slug)
            ->with('category')
            ->firstOrFail();

        // Fetch related products from the same category (excluding current product)
        // Limited to 4 related products, ordered by sort_order
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(4)
            ->get();

        return view('pages.product-details', compact('product', 'relatedProducts'));
    }
}
