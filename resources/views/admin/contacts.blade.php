@extends('admin.layout')

@section('title', 'Contact Messages')
@section('page_title', 'Contact Messages')
@section('page_subtitle', 'Manage contact form submissions')

@section('content')
    <div class="row mb-4">
        <div class="col-md-6">
            <form method="GET" class="d-flex gap-2">
                <select class="form-select" name="status" style="max-width: 150px;">
                    <option value="">All Status</option>
                    <option value="read" @if (request('status') == 'read') selected @endif>Read</option>
                    <option value="unread" @if (request('status') == 'unread') selected @endif>Unread</option>
                </select>
                <button type="submit" class="btn btn-primary-orange">
                    <i class="bi bi-filter"></i>Filter
                </button>
                @if (request('status'))
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </form>
        </div>
        <div class="col-md-6 text-end">
            <span class="badge bg-warning" style="font-size: 1rem;">
                {{ \App\Models\Contact::where('is_read', false)->count() }} Unread
            </span>
        </div>
    </div>

    <div class="card admin-card">
        <div class="card-header">
            <h5 class="mb-0" style="color: white;">
                <i class="bi bi-chat-left-text me-2"></i>All Messages ({{ $contacts->count() }})
            </h5>
        </div>
        <div class="card-body p-0">
            @if ($contacts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>From</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($contacts as $contact)
                                <tr style="@if (!$contact->is_read) background-color: var(--light-gray); font-weight: 600; @endif">
                                    <td>{{ $contact->name }}</td>
                                    <td>
                                        <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                                    </td>
                                    <td>
                                        @if ($contact->phone)
                                            <a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($contact->is_read)
                                            <span class="badge bg-success">Read</span>
                                        @else
                                            <span class="badge bg-warning">Unread</span>
                                        @endif
                                    </td>
                                    <td>{{ $contact->created_at->format('M d, Y') }}</td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#messageModal{{ $contact->id }}">
                                            <i class="bi bi-eye"></i>View
                                        </button>
                                        @if (!$contact->is_read)
                                            <form method="POST" action="{{ route('admin.contacts.read', $contact) }}"
                                                style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Mark as read">
                                                    <i class="bi bi-check"></i>Mark Read
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info m-3 mb-0">
                    <i class="bi bi-info-circle me-2"></i>No messages
                    @if (request('status'))
                        with the selected filter.
                    @else
                        yet.
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Message Modals -->
    @foreach ($contacts as $contact)
        <div class="modal fade" id="messageModal{{ $contact->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Message from {{ $contact->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <strong class="d-block" style="color: var(--primary-blue);">From:</strong>
                            <span>{{ $contact->name }}</span>
                        </div>
                        <div class="mb-3">
                            <strong class="d-block" style="color: var(--primary-blue);">Email:</strong>
                            <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                        </div>
                        @if ($contact->phone)
                            <div class="mb-3">
                                <strong class="d-block" style="color: var(--primary-blue);">Phone:</strong>
                                <a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a>
                            </div>
                        @endif
                        <div class="mb-3">
                            <strong class="d-block" style="color: var(--primary-blue);">Date:</strong>
                            <span>{{ $contact->created_at->format('F d, Y \a\t H:i A') }}</span>
                        </div>
                        <div>
                            <strong class="d-block" style="color: var(--primary-blue);">Message:</strong>
                            <div class="p-3 bg-light rounded mt-2" style="border-left: 3px solid var(--primary-orange);">
                                {{ $contact->message }}
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        @if (!$contact->is_read)
                            <form method="POST" action="{{ route('admin.contacts.read', $contact) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-primary-orange">
                                    <i class="bi bi-check me-1"></i>Mark as Read
                                </button>
                            </form>
                        @endif
                        <a href="mailto:{{ $contact->email }}" class="btn btn-outline-primary">
                            <i class="bi bi-envelope me-1"></i>Reply via Email
                        </a>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection