<?php

namespace App\Http\Controllers;

use App\Models\Blog;

class BlogController extends Controller
{
    /**
     * Display blog listing page with all published blogs
     * 
     * Route: GET /blog
     * Shows paginated list of published blogs with title, image, excerpt, and read time
     */
    public function index()
    {
        // Fetch all published blogs, ordered by newest first
        // Uses scopePublished() from Blog model to filter only published articles
        // Paginate 6 blogs per page for better performance and user experience
        // Select only necessary columns to optimize database query
        $blogs = Blog::published()
            ->select('id', 'title', 'slug', 'excerpt', 'image', 'featured_image', 'read_time', 'views', 'author', 'published_at')
            ->latest('published_at')
            ->paginate(6);

        // Send blogs to view for display in listing format
        // Each blog card shows: title, image, excerpt, read time
        return view('pages.blog', compact('blogs'));
    }

    /**
     * Display individual blog detail page
     * 
     * Route: GET /blog/{slug}
     * Also accepts numeric ID for backward compatibility: GET /blog/{id}
     * Shows full blog content, author info, publish date, and views counter
     * Automatically increments views count on each page load
     */
    public function show($id)
    {
        // Accept either numeric ID or slug parameter
        // This provides flexibility for URL routing and SEO
        $blog = null;

        if (is_numeric($id)) {
            // If parameter is numeric, fetch by ID
            $blog = Blog::findOrFail($id);
        } else {
            // If parameter is string, fetch by slug (preferred for SEO)
            $blog = Blog::where('slug', $id)->firstOrFail();
        }

        // Increment views counter by 1 on each page load
        // Uses Eloquent's increment() method for atomic database operation
        // Prevents race conditions and ensures accurate view count
        $blog->increment('views');

        // Fetch related blogs from the same category (excluding current blog)
        // Shows 3 related blog articles for user engagement and navigation
        // Ordered by publish date, latest first
        $recentBlogs = Blog::published()
            ->where('id', '!=', $blog->id)
            ->where('category', $blog->category)
            ->latest('published_at')
            ->limit(3)
            ->get();

        // If no related blogs in same category, fetch any other published blogs
        if ($recentBlogs->isEmpty()) {
            $recentBlogs = Blog::published()
                ->where('id', '!=', $blog->id)
                ->latest('published_at')
                ->limit(3)
                ->get();
        }

        // Send blog and related articles to view
        // View displays: title, featured image, full content, author, date, views counter
        return view('pages.blog-details', compact('blog', 'recentBlogs'));
    }
}
