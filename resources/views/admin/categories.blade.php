@extends('admin.layout')

@section('title', 'Categories')
@section('page_title', 'Categories')
@section('page_subtitle', 'Manage product categories')

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card admin-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0" style="color: white;">
                        <i class="bi bi-list-ul me-2"></i>All Categories ({{ $categories->count() }})
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if ($categories->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 admin-table">
                                <thead>
                                    <tr>
                                        <th>Category Name</th>
                                        <th style="text-align: center;">Products</th>
                                        <th style="text-align: center;">Sort Order</th>
                                        <th style="text-align: center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $category)
                                        <tr>
                                            <td>
                                                <strong>{{ $category->name }}</strong>
                                                @if ($category->description)
                                                    <br>
                                                    <small class="text-muted">{{ Str::words($category->description, 8, '...') }}</small>
                                                @endif
                                            </td>
                                            <td style="text-align: center;">
                                                <span class="badge bg-info">{{ $category->products_count ?? 0 }}</span>
                                            </td>
                                            <td style="text-align: center;">{{ $category->sort_order ?? '-' }}</td>
                                            <td style="text-align: center;">
                                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                    data-bs-target="#editModal{{ $category->id }}">
                                                    <i class="bi bi-pencil"></i>Edit
                                                </button>
                                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                                    style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirmDelete('Delete this category?');">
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
                            <i class="bi bi-info-circle me-2"></i>No categories yet. Create one using the form on the right.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card admin-card">
                <div class="card-header">
                    <h5 class="mb-0" style="color: white;">
                        <i class="bi bi-plus-circle me-2"></i>Create New Category
                    </h5>
                </div>
                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data"
                    class="admin-form">
                    @csrf
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Category Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ old('name') }}" required placeholder="e.g., Spices, Grains">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                                name="description" rows="3"
                                placeholder="Category description">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="sort_order" class="form-label">Sort Order</label>
                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror"
                                id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}"
                                placeholder="Display order">
                            @error('sort_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Category Image</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image"
                                name="image" accept="image/*">
                            <small class="text-muted d-block mt-2">Max 10MB</small>
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary-orange w-100">
                            <i class="bi bi-plus-circle me-2"></i>Create Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modals -->
    @foreach ($categories as $category)
        <div class="modal fade" id="editModal{{ $category->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Category: {{ $category->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $category->id }}">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Category Name *</label>
                                <input type="text" class="form-control" name="name" value="{{ $category->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description"
                                    rows="3">{{ $category->description }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sort Order</label>
                                <input type="number" class="form-control" name="sort_order"
                                    value="{{ $category->sort_order ?? 0 }}">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary-orange">Update Category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection