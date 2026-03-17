@extends('admin.layout')

@section('title', 'Certificates')
@section('page_title', 'Certificates')
@section('page_subtitle', 'Manage certificates and awards')

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card admin-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0" style="color: white;">
                        <i class="bi bi-award me-2"></i>All Certificates ({{ $certificates->count() }})
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if ($certificates->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 admin-table">
                                <thead>
                                    <tr>
                                        <th>Certificate Name</th>
                                        <th style="text-align: center;">Sort Order</th>
                                        <th style="text-align: center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($certificates as $certificate)
                                        <tr>
                                            <td>
                                                <strong>{{ $certificate->name }}</strong>
                                                @if ($certificate->description)
                                                    <br>
                                                    <small
                                                        class="text-muted">{{ Str::words($certificate->description, 8, '...') }}</small>
                                                @endif
                                            </td>
                                            <td style="text-align: center;">{{ $certificate->sort_order ?? '-' }}</td>
                                            <td style="text-align: center;">
                                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                    data-bs-target="#editModal{{ $certificate->id }}">
                                                    <i class="bi bi-pencil"></i>Edit
                                                </button>
                                                <form method="POST" action="{{ route('admin.certificates.destroy', $certificate) }}"
                                                    style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirmDelete('Delete this certificate?');">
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
                            <i class="bi bi-info-circle me-2"></i>No certificates yet. Add one using the form on the right.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card admin-card">
                <div class="card-header">
                    <h5 class="mb-0" style="color: white;">
                        <i class="bi bi-plus-circle me-2"></i>Add Certificate
                    </h5>
                </div>
                <form action="{{ route('admin.certificates.store') }}" method="POST" enctype="multipart/form-data"
                    class="admin-form">
                    @csrf
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Certificate Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ old('name') }}" required
                                placeholder="e.g., ISO 9001, Organic Certified">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                                name="description" rows="3"
                                placeholder="Certificate description">{{ old('description') }}</textarea>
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
                            <label for="image" class="form-label">Certificate Image</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image"
                                name="image" accept="image/*">
                            <small class="text-muted d-block mt-2">Max 10MB</small>
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary-orange w-100">
                            <i class="bi bi-plus-circle me-2"></i>Add Certificate
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modals -->
    @foreach ($certificates as $certificate)
        <div class="modal fade" id="editModal{{ $certificate->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit: {{ $certificate->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="{{ route('admin.certificates.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $certificate->id }}">
                        <div class="modal-body">
                            @if ($certificate->image)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $certificate->image) }}" alt="{{ $certificate->name }}"
                                        class="img-fluid rounded" style="max-width: 100%; max-height: 150px;">
                                </div>
                            @endif
                            <div class="mb-3">
                                <label class="form-label">Certificate Name *</label>
                                <input type="text" class="form-control" name="name" value="{{ $certificate->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description"
                                    rows="3">{{ $certificate->description }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sort Order</label>
                                <input type="number" class="form-control" name="sort_order"
                                    value="{{ $certificate->sort_order ?? 0 }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Certificate Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary-orange">Update Certificate</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection