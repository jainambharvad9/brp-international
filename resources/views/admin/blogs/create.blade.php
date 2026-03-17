@extends('admin.layout')

@section('title', 'Create Blog Post')
@section('page_title', 'Create Blog Post')
@section('page_subtitle', 'Write a new blog article')

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data"
                class="admin-form">
                @csrf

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
                                id="title" name="title" value="{{ old('title') }}" required
                                placeholder="Enter blog post title">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="excerpt" class="form-label">Excerpt</label>
                            <textarea class="form-control @error('excerpt') is-invalid @enderror"
                                id="excerpt" name="excerpt" rows="2"
                                placeholder="Brief summary (appears in listings)">{{ old('excerpt') }}</textarea>
                            @error('excerpt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">Content *</label>
                            <textarea class="form-control @error('content') is-invalid @enderror"
                                id="content" name="content" rows="8"
                                placeholder="Write your blog post content here...">{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label">Category</label>
                                <input type="text" class="form-control @error('category') is-invalid @enderror"
                                    id="category" name="category" value="{{ old('category') }}"
                                    placeholder="e.g., Agriculture, News">
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="read_time" class="form-label">Read Time (minutes)</label>
                                <input type="number" class="form-control @error('read_time') is-invalid @enderror"
                                    id="read_time" name="read_time" value="{{ old('read_time', 5) }}"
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
                                    id="author" name="author" value="{{ old('author', auth()->user()->name) }}"
                                    placeholder="Author name">
                                @error('author')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="author_bio" class="form-label">Author Bio</label>
                                <input type="text" class="form-control @error('author_bio') is-invalid @enderror"
                                    id="author_bio" name="author_bio" value="{{ old('author_bio') }}"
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
                        <div class="mb-3">
                            <label for="image" class="form-label">Featured Image</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror"
                                id="image" name="image" accept="image/*">
                            <small class="text-muted d-block mt-2">Max 10MB</small>
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="featured_image" class="form-label">Featured Image URL</label>
                            <input type="url" class="form-control @error('featured_image') is-invalid @enderror"
                                id="featured_image" name="featured_image" value="{{ old('featured_image') }}"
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
                                name="is_published" value="1" @if (old('is_published')) checked @endif>
                            <label class="form-check-label" for="is_published">
                                Publish this post immediately
                            </label>
                        </div>

                        <div class="mb-3">
                            <label for="published_at" class="form-label">Publication Date</label>
                            <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror"
                                id="published_at" name="published_at"
                                value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}">
                            @error('published_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn-primary-orange me-2">
                        <i class="bi bi-check-circle me-2"></i>Create Blog Post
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
                        <i class="bi bi-lightbulb me-2"></i>Writing Tips
                    </h5>
                </div>
                <div class="card-body">
                    <h6 class="mb-3" style="color: var(--primary-blue);">Best Practices</h6>
                    <ul class="small">
                        <li>Write compelling headlines</li>
                        <li>Add featured images</li>
                        <li>Include detailed content</li>
                        <li>Set accurate read time</li>
                        <li>Add author information</li>
                        <li>Publish when ready</li>
                        <li>Use clear categories</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
