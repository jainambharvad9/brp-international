@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Welcome to BRP International Admin Panel')

@section('content')
    <div class="row mb-4">
        <!-- Total Products Card -->
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-box"></i>
                </div>
                <div class="stat-value">{{ $totalProducts }}</div>
                <div class="stat-label">Total Products</div>
            </div>
        </div>

        <!-- Total Categories Card -->
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-tag"></i>
                </div>
                <div class="stat-value">{{ $totalCategories }}</div>
                <div class="stat-label">Categories</div>
            </div>
        </div>

        <!-- Total Blog Posts Card -->
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="stat-value">{{ $totalBlogs }}</div>
                <div class="stat-label">Blog Posts</div>
            </div>
        </div>

        <!-- Unread Messages Card -->
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-chat-left-text"></i>
                </div>
                <div class="stat-value" style="color: @if ($unreadContacts > 0) #e74c3c @else var(--primary-blue) @endif;">
                    {{ $unreadContacts }}
                </div>
                <div class="stat-label">Unread Messages</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Messages -->
        <div class="col-lg-8">
            <div class="card admin-card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0" style="color: white;">
                            <i class="bi bi-chat-left-text me-2"></i>Recent Messages
                        </h5>
                        <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-light">View All</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($recentContacts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead
                                    style="background-color: var(--light-gray); border-bottom: 1px solid var(--border-color);">
                                    <tr>
                                        <th style="color: var(--primary-blue); font-weight: 600;">Name</th>
                                        <th style="color: var(--primary-blue); font-weight: 600;">Email</th>
                                        <th style="color: var(--primary-blue); font-weight: 600;">Status</th>
                                        <th style="color: var(--primary-blue); font-weight: 600;">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentContacts as $contact)
                                        <tr>
                                            <td>
                                                <strong>{{ $contact->name }}</strong>
                                            </td>
                                            <td>{{ $contact->email }}</td>
                                            <td>
                                                @if ($contact->is_read)
                                                    <span class="badge bg-success">Read</span>
                                                @else
                                                    <span class="badge bg-warning">Unread</span>
                                                @endif
                                            </td>
                                            <td>{{ $contact->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info m-0 mb-0 rounded-0" style="margin: 0;">
                            <i class="bi bi-info-circle me-2"></i>No messages yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4">
            <div class="card admin-card">
                <div class="card-header">
                    <h5 class="mb-0" style="color: white;">
                        <i class="bi bi-lightning me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.products.create') }}" class="btn btn-outline-primary w-100 mb-2">
                        <i class="bi bi-plus-circle me-2"></i>Add New Product
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary w-100 mb-2">
                        <i class="bi bi-plus-circle me-2"></i>Add New Category
                    </a>
                    <a href="{{ route('admin.blogs.create') }}" class="btn btn-outline-primary w-100 mb-2">
                        <i class="bi bi-plus-circle me-2"></i>Add New Blog Post
                    </a>
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-primary w-100">
                        <i class="bi bi-chat-left-text me-2"></i>View All Messages
                    </a>
                </div>
            </div>

            <!-- System Info -->
            <div class="card admin-card mt-3">
                <div class="card-header">
                    <h5 class="mb-0" style="color: white;">
                        <i class="bi bi-info-circle me-2"></i>System Info
                    </h5>
                </div>
                <div class="card-body">
                    <small class="text-muted d-block mb-2">
                        <strong>Application:</strong> BRP International
                    </small>
                    <small class="text-muted d-block mb-2">
                        <strong>Framework:</strong> Laravel 11
                    </small>
                    <small class="text-muted d-block mb-2">
                        <strong>Database:</strong> MySQL
                    </small>
                    <small class="text-muted d-block">
                        <strong>Admin Panel Version:</strong> 1.0.0
                    </small>
                </div>
            </div>
        </div>
    </div>
@endsection