@extends('admin.layout')

@section('title', 'Products')
@section('page_title', 'Products')
@section('page_subtitle', 'Manage all products in your catalog')

@section('content')
    <div class="row mb-4">
        <div class="col-md-6">
            <form method="GET" class="d-flex gap-2">
                <input type="text" class="form-control" placeholder="Search products..." name="search"
                    value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary-orange">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary-orange">
                <i class="bi bi-plus-circle me-2"></i>Add New Product
            </a>
        </div>
    </div>

    <div class="card admin-card">
        <div class="card-header">
            <h5 class="mb-0" style="color: white;">
                <i class="bi bi-box me-2"></i>All Products ({{ $products->count() }})
            </h5>
        </div>
        <div class="card-body p-0">
            @if ($products->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Featured</th>
                                <th>Sort Order</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td>
                                        <strong>{{ $product->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::words($product->short_description, 5, '...') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $product->category->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        @if ($product->is_featured)
                                            <span class="badge bg-success">Yes</span>
                                        @else
                                            <span class="badge bg-secondary">No</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->sort_order ?? '-' }}</td>
                                    <td style="text-align: center;">
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirmDelete('Are you sure you want to delete this product?');">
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
                    <i class="bi bi-info-circle me-2"></i>No products found. <a
                        href="{{ route('admin.products.create') }}">Create one now</a>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        Str = {
            words: function (text, count, end) {
                const words = text.split(' ');
                if (words.length > count) {
                    return words.slice(0, count).join(' ') + end;
                }
                return text;
            }
        };
    </script>
@endsection