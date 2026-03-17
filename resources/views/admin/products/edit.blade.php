@extends('admin.layout')

@section('title', 'Edit Product')
@section('page_title', 'Edit Product')
@section('page_subtitle', 'Update product information')

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
                class="admin-form">
                @csrf
                @method('PUT')

                <div class="card admin-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0" style="color: white;">
                            <i class="bi bi-box me-2"></i>Product Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category *</label>
                            <select class="form-select @error('category_id') is-invalid @enderror"
                                id="category_id" name="category_id" required>
                                <option value="">Select a category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        @if (old('category_id', $product->category_id) == $category->id) selected @endif>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Product Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="name" name="name" value="{{ old('name', $product->name) }}" required
                                placeholder="Enter product name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="short_description" class="form-label">Short Description</label>
                            <textarea class="form-control @error('short_description') is-invalid @enderror"
                                id="short_description" name="short_description" rows="2"
                                placeholder="Brief description (appears in listings)">{{ old('short_description', $product->short_description) }}</textarea>
                            @error('short_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                id="description" name="description" rows="4"
                                placeholder="Full product description">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="export_quality" class="form-label">Export Quality</label>
                                <input type="text"
                                    class="form-control @error('export_quality') is-invalid @enderror"
                                    id="export_quality" name="export_quality"
                                    value="{{ old('export_quality', $product->export_quality) }}"
                                    placeholder="e.g., Premium, Grade A">
                                @error('export_quality')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="packaging" class="form-label">Packaging</label>
                                <input type="text" class="form-control @error('packaging') is-invalid @enderror"
                                    id="packaging" name="packaging" value="{{ old('packaging', $product->packaging) }}"
                                    placeholder="e.g., 50kg bags, 25kg boxes">
                                @error('packaging')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="sort_order" class="form-label">Sort Order</label>
                                <input type="number" class="form-control @error('sort_order') is-invalid @enderror"
                                    id="sort_order" name="sort_order"
                                    value="{{ old('sort_order', $product->sort_order ?? 0) }}" placeholder="Display order">
                                @error('sort_order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Featured</label>
                                <div class="form-check mt-2">
                                    <input type="hidden" name="is_featured" value="0">
                                    <input class="form-check-input" type="checkbox" id="is_featured"
                                        name="is_featured" value="1"
                                        @if (old('is_featured', $product->is_featured)) checked @endif>
                                    <label class="form-check-label" for="is_featured">
                                        Mark as featured product
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0" style="color: white;">
                            <i class="bi bi-image me-2"></i>Product Image
                        </h5>
                    </div>
                    <div class="card-body">
                        @if ($product->image)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="img-fluid rounded" style="max-width: 300px; max-height: 200px;">
                                <p class="small text-muted mt-2">Current image</p>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('image') is-invalid @enderror"
                            id="image" name="image" accept="image/*">
                        <small class="text-muted d-block mt-2">
                            <i class="bi bi-info-circle me-1"></i>Max 10MB. Leave empty to keep current image.
                        </small>
                        @error('image')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary-orange me-2">
                        <i class="bi bi-check-circle me-2"></i>Update Product
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="card admin-card">
                <div class="card-header">
                    <h5 class="mb-0" style="color: white;">
                        <i class="bi bi-info-circle me-2"></i>Product Info
                    </h5>
                </div>
                <div class="card-body">
                    <small class="text-muted d-block mb-2">
                        <strong>Product ID:</strong> {{ $product->id }}
                    </small>
                    <small class="text-muted d-block mb-2">
                        <strong>Created:</strong> {{ $product->created_at->format('M d, Y H:i') }}
                    </small>
                    <small class="text-muted d-block">
                        <strong>Updated:</strong> {{ $product->updated_at->format('M d, Y H:i') }}
                    </small>
                </div>
            </div>

            <div class="card admin-card mt-3">
                <div class="card-header">
                    <h5 class="mb-0" style="color: white;">
                        <i class="bi bi-lightbulb me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('products.show', $product->slug) }}" target="_blank"
                        class="btn btn-sm btn-outline-primary w-100 mb-2">
                        <i class="bi bi-eye me-1"></i>View on Website
                    </a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100"
                            onclick="return confirmDelete('Are you sure you want to delete this product? This action cannot be undone.');">
                            <i class="bi bi-trash me-1"></i>Delete Product
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
