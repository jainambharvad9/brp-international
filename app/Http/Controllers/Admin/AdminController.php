<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Certificate;
use App\Models\Contact;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Get dashboard statistics
        $totalProducts = Product::count();
        $totalCategories = ProductCategory::count();
        $totalBlogs = Blog::count();
        $unreadContacts = Contact::where('is_read', false)->count();

        // Get recent contacts
        $recentContacts = Contact::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalBlogs',
            'unreadContacts',
            'recentContacts'
        ));
    }

    // Product Categories
    public function categories()
    {
        $categories = ProductCategory::withCount('products')->orderBy('sort_order')->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:10240',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('categories', 'public');
        }

        ProductCategory::create($validated);
        return back()->with('success', 'Category created successfully.');
    }

    public function destroyCategory(ProductCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted successfully.');
    }

    // Products
    public function products()
    {
        $products = Product::with('category')->orderBy('sort_order')->get();
        $categories = ProductCategory::orderBy('sort_order')->get();
        return view('admin.products.index', compact('products', 'categories'));
    }

    public function createProduct()
    {
        $categories = ProductCategory::orderBy('sort_order')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:product_categories,id',
            'name' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:10240',
            'export_quality' => 'nullable|string',
            'packaging' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($validated);
        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function editProduct(Product $product)
    {
        $categories = ProductCategory::orderBy('sort_order')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:product_categories,id',
            'name' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:10240',
            'export_quality' => 'nullable|string',
            'packaging' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);
        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Product deleted successfully.');
    }

    // Blogs
    public function blogs()
    {
        $blogs = Blog::latest()->get();
        return view('admin.blogs.index', compact('blogs'));
    }

    public function createBlog()
    {
        return view('admin.blogs.create');
    }

    public function storeBlog(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|max:10240',
            'featured_image' => 'nullable|url',
            'author' => 'nullable|string|max:255',
            'author_bio' => 'nullable|string|max:500',
            'category' => 'nullable|string|max:255',
            'read_time' => 'nullable|integer|min:1',
            'is_published' => 'nullable|boolean',
            'published_at' => 'nullable|date_format:Y-m-d\TH:i',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['is_published'] ? ($validated['published_at'] ?? now()) : null;
        $validated['author'] = $validated['author'] ?? 'BRP International';
        $validated['read_time'] = $validated['read_time'] ?? 5;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('blogs', 'public');
        }

        Blog::create($validated);
        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully.');
    }

    public function editBlog(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    public function updateBlog(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|max:10240',
            'featured_image' => 'nullable|url',
            'author' => 'nullable|string|max:255',
            'author_bio' => 'nullable|string|max:500',
            'category' => 'nullable|string|max:255',
            'read_time' => 'nullable|integer|min:1',
            'is_published' => 'nullable|boolean',
            'published_at' => 'nullable|date_format:Y-m-d\TH:i',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');
        if ($validated['is_published'] && !$blog->published_at) {
            $validated['published_at'] = $validated['published_at'] ?? now();
        }
        $validated['read_time'] = $validated['read_time'] ?? 5;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($validated);
        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully.');
    }

    public function destroyBlog(Blog $blog)
    {
        $blog->delete();
        return back()->with('success', 'Blog deleted successfully.');
    }

    // Certificates
    public function certificates()
    {
        $certificates = Certificate::orderBy('sort_order')->get();
        return view('admin.certificates', compact('certificates'));
    }

    public function storeCertificate(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:10240',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('certificates', 'public');
        }

        Certificate::create($validated);
        return back()->with('success', 'Certificate added successfully.');
    }

    public function destroyCertificate(Certificate $certificate)
    {
        $certificate->delete();
        return back()->with('success', 'Certificate deleted successfully.');
    }

    // Contacts
    public function contacts()
    {
        $contacts = Contact::latest();

        if (request('status') == 'read') {
            $contacts = $contacts->where('is_read', true);
        } elseif (request('status') == 'unread') {
            $contacts = $contacts->where('is_read', false);
        }

        $contacts = $contacts->paginate(20);
        return view('admin.contacts', compact('contacts'));
    }

    public function markContactRead(Contact $contact)
    {
        $contact->update(['is_read' => true]);
        return back()->with('success', 'Contact marked as read.');
    }
}
