@extends('admin.layout')

@section('title', 'Edit Blog Post')
@section('page_title', 'Edit Blog Post')
@section('page_subtitle', 'Update blog article')

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data"
                class="admin-form">
                @csrf
                @method('PUT')

                <div class="card admin-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0" style="color: white;">
                            <i class="bi bi-file-earmark-text me-2"></i>Post Content
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Post Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                id="title" name="title" value="{{ old('title', $blog->title) }}" required
                                placeholder="Enter blog post title">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="excerpt" class="form-label">Excerpt</label>
                            <textarea class="form-control @error('excerpt') is-invalid @enderror"
                                id="excerpt" name="excerpt" rows="2"
                                placeholder="Brief summary (appears in listings)">{{ old('excerpt', $blog->excerpt) }}</textarea>
                            @error('excerpt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">Content *</label>
                            <textarea class="form-control @error('content') is-invalid @enderror"
                                id="content" name="content" rows="8"
                                placeholder="Write your blog post content here...">{{ old('content', $blog->content) }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label">Category</label>
                                <input type="text" class="form-control @error('category') is-invalid @enderror"
                                    id="category" name="category" value="{{ old('category', $blog->category) }}"
                                    placeholder="e.g., Agriculture, News">
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="read_time" class="form-label">Read Time (minutes)</label>
                                <input type="number" class="form-control @error('read_time') is-invalid @enderror"
                                    id="read_time" name="read_time" value="{{ old('read_time', $blog->read_time ?? 5) }}"
                                    placeholder="Estimated reading time">
                                @error('read_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="author" class="form-label">Author</label>
                                <input type="text" class="form-control @error('author') is-invalid @enderror"
                                    id="author" name="author" value="{{ old('author', $blog->author) }}"
                                    placeholder="Author name">
                                @error('author')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="author_bio" class="form-label">Author Bio</label>
                                <input type="text" class="form-control @error('author_bio') is-invalid @enderror"
                                    id="author_bio" name="author_bio" value="{{ old('author_bio', $blog->author_bio) }}"
                                    placeholder="Brief author bio">
                                @error('author_bio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card admin-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0" style="color: white;">
                            <i class="bi bi-image me-2"></i>Images
                        </h5>
                    </div>
                    <div class="card-body">
                        @if ($blog->image)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}"
                                    class="img-fluid rounded" style="max-width: 300px; max-height: 200px;">
                                <p class="small text-muted mt-2">Current upload</p>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="image" class="form-label">Featured Image Upload</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror"
                                id="image" name="image" accept="image/*">
                            <small class="text-muted d-block mt-2">Leave empty to keep current. Max 10MB</small>
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="featured_image" class="form-label">Featured Image URL</label>
                            <input type="url" class="form-control @error('featured_image') is-invalid @enderror"
                                id="featured_image" name="featured_image"
                                value="{{ old('featured_image', $blog->featured_image) }}"
                                placeholder="Or paste image URL">
                            @error('featured_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card admin-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0" style="color: white;">
                            <i class="bi bi-gear me-2"></i>Publication
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input type="hidden" name="is_published" value="0">
                            <input class="form-check-input" type="checkbox" id="is_published"
                                name="is_published" value="1"
                                @if (old('is_published', $blog->is_published)) checked @endif>
                            <label class="form-check-label" for="is_published">
                                Publish this post
                            </label>
                        </div>

                        <div class="mb-3">
                            <label for="published_at" class="form-label">Publication Date</label>
                            <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror"
                                id="published_at" name="published_at"
                                value="{{ old('published_at', $blog->published_at?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) }}">
                            @error('published_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn-primary-orange me-2">
                        <i class="bi bi-check-circle me-2"></i>Update Blog Post
                    </button>
                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="card admin-card">
                <div class="card-header">
                    <h5 class="mb-0" style="color: white;">
                        <i class="bi bi-info-circle me-2"></i>Post Info
                    </h5>
                </div>
                <div class="card-body">
                    <small class="text-muted d-block mb-2">
                        <strong>Post ID:</strong> {{ $blog->id }}
                    </small>
                    <small class="text-muted d-block mb-2">
                        <strong>View Count:</strong> {{ $blog->views ?? 0 }}
                    </small>
                    <small class="text-muted d-block mb-2">
                        <strong>Created:</strong> {{ $blog->created_at->format('M d, Y H:i') }}
                    </small>
                    <small class="text-muted d-block">
                        <strong>Updated:</strong> {{ $blog->updated_at->format('M d, Y H:i') }}
                    </small>
                </div>
            </div>

            <div class="card admin-card mt-3">
                <div class="card-header">
                    <h5 class="mb-0" style="color: white;">
                        <i class="bi bi-lightning me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('blog.show', $blog->slug) }}" target="_blank"
                        class="btn btn-sm btn-outline-primary w-100 mb-2">
                        <i class="bi bi-eye me-1"></i>View on Website
                    </a>
                    <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100"
                            onclick="return confirmDelete('Delete this blog post? This action cannot be undone.');">
                            <i class="bi bi-trash me-1"></i>Delete Post
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
