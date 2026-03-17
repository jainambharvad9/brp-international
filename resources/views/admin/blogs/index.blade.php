@extends('admin.layout')

@section('title', 'Blog Posts')
@section('page_title', 'Blog Posts')
@section('page_subtitle', 'Manage your blog content')

@section('content')
    <div class="row mb-4">
        <div class="col-md-6">
            <form method="GET" class="d-flex gap-2">
                <input type="text" class="form-control" placeholder="Search blog posts..." name="search"
                    value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary-orange">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary-orange">
                <i class="bi bi-plus-circle me-2"></i>New Blog Post
            </a>
        </div>
    </div>

    <div class="card admin-card">
        <div class="card-header">
            <h5 class="mb-0" style="color: white;">
                <i class="bi bi-file-earmark-text me-2"></i>All Blog Posts ({{ $blogs->count() }})
            </h5>
        </div>
        <div class="card-body p-0">
            @if ($blogs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>Blog Title</th>
                                <th style="text-align: center;">Views</th>
                                <th>Status</th>
                                <th>Published</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogs as $blog)
                                <tr>
                                    <td>
                                        <strong>{{ $blog->title }}</strong>
                                        <br>
                                        <small class="text-muted">by {{ $blog->author ?? 'Unknown' }}</small>
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="badge bg-secondary">{{ $blog->views ?? 0 }}</span>
                                    </td>
                                    <td>
                                        @if ($blog->is_published)
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-warning">Draft</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($blog->published_at)
                                            {{ $blog->published_at->format('M d, Y') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirmDelete('Delete this blog post?');">
                                                <i class="bi bi-trash"></i>Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info m-3 mb-0">
                    <i class="bi bi-info-circle me-2"></i>No blog posts yet.
                    <a href="{{ route('admin.blogs.create') }}">Create one now</a>
                </div>
            @endif
        </div>
    </div>
@endsection