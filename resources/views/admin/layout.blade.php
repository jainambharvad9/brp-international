<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - BRP International</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary-orange: #E87A1E;
            --primary-blue: #1B2A4A;
            --secondary-blue: #243660;
            --light-gray: #F8F9FA;
            --dark-gray: #6C757D;
            --border-color: #E9ECEF;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--light-gray);
            display: flex;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        /* Sidebar Styling */
        .admin-sidebar {
            width: 280px;
            background: var(--primary-blue);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            padding: 20px 0;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .admin-sidebar .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .admin-sidebar .sidebar-header h3 {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-orange);
        }

        .admin-sidebar .sidebar-header p {
            margin: 5px 0 0 0;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .admin-sidebar .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .admin-sidebar .nav-menu li {
            margin: 0;
            padding: 0;
        }

        .admin-sidebar .nav-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .admin-sidebar .nav-menu a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: var(--primary-orange);
        }

        .admin-sidebar .nav-menu a.active {
            background-color: rgba(232, 122, 30, 0.2);
            color: var(--primary-orange);
            border-left-color: var(--primary-orange);
            font-weight: 600;
        }

        .admin-sidebar .nav-menu i {
            width: 25px;
            text-align: center;
            margin-right: 12px;
            font-size: 1.1rem;
        }

        /* Main Content Area */
        .admin-content {
            margin-left: 280px;
            width: calc(100% - 280px);
            display: flex;
            flex-direction: column;
        }

        .admin-header {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 500;
        }

        .admin-header .header-title h1 {
            margin: 0;
            font-size: 1.5rem;
            color: var(--primary-blue);
            font-weight: 700;
        }

        .admin-header .header-title small {
            display: block;
            color: var(--dark-gray);
            font-size: 0.9rem;
            margin-top: 3px;
        }

        .admin-header .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-header .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-right: 15px;
            border-right: 1px solid var(--border-color);
        }

        .admin-header .user-info span {
            font-size: 0.9rem;
            color: var(--primary-blue);
            font-weight: 500;
        }

        .admin-header .user-avatar {
            width: 35px;
            height: 35px;
            background: var(--primary-orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .admin-header .logout-btn {
            background: var(--primary-orange);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .admin-header .logout-btn:hover {
            background: #d66a0f;
            color: white;
        }

        /* Main Content */
        .admin-main {
            padding: 30px;
            overflow-y: auto;
            flex: 1;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .admin-content {
                margin-left: 0;
                width: 100%;
            }

            .admin-main {
                padding: 15px;
            }

            .admin-header {
                padding: 15px;
                flex-direction: column;
                gap: 15px;
            }

            .admin-header .header-actions {
                width: 100%;
                justify-content: space-between;
            }

            .admin-sidebar .nav-menu a {
                padding: 10px 15px;
                font-size: 0.9rem;
            }

            .admin-sidebar .nav-menu i {
                margin-right: 8px;
            }
        }

        /* Utility Classes */
        .btn-primary-orange {
            background-color: var(--primary-orange);
            border-color: var(--primary-orange);
            color: white;
        }

        .btn-primary-orange:hover {
            background-color: #d66a0f;
            border-color: #d66a0f;
            color: white;
        }

        .text-primary-orange {
            color: var(--primary-orange) !important;
        }

        .border-orange {
            border-color: var(--primary-orange) !important;
        }

        /* Card Styling */
        .admin-card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .admin-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        .admin-card .card-header {
            background: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 8px 8px 0 0;
        }

        /* Stat Card */
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: all 0.3s ease;
            border-top: 3px solid var(--primary-orange);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        .stat-card .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin: 10px 0 5px 0;
        }

        .stat-card .stat-label {
            font-size: 0.95rem;
            color: var(--dark-gray);
        }

        .stat-card .stat-icon {
            font-size: 2rem;
            color: var(--primary-orange);
            margin-bottom: 10px;
        }

        /* Table Styling */
        .admin-table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .admin-table thead {
            background: var(--primary-blue);
            color: white;
        }

        .admin-table thead th {
            padding: 15px;
            font-weight: 600;
            border: none;
        }

        .admin-table tbody td {
            padding: 12px 15px;
            border-color: var(--border-color);
            vertical-align: middle;
        }

        .admin-table tbody tr:hover {
            background-color: var(--light-gray);
        }

        /* Form Styling */
        .admin-form .form-label {
            color: var(--primary-blue);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .admin-form .form-control,
        .admin-form .form-select {
            border-color: var(--border-color);
            padding: 10px 12px;
            border-radius: 5px;
        }

        .admin-form .form-control:focus,
        .admin-form .form-select:focus {
            border-color: var(--primary-orange);
            box-shadow: 0 0 0 0.2rem rgba(232, 122, 30, 0.25);
        }

        /* Alert Styling */
        .alert {
            border: none;
            border-radius: 8px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
        }

        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <h3>BRP Admin</h3>
            <p>Content Management</p>
        </div>

        <ul class="nav-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                    class="@if (request()->routeIs('admin.dashboard')) active @endif">
                    <i class="bi bi-house-door"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.products.index') }}"
                    class="@if (request()->routeIs('admin.products.*')) active @endif">
                    <i class="bi bi-box"></i>
                    <span>Products</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.categories.index') }}"
                    class="@if (request()->routeIs('admin.categories.*')) active @endif">
                    <i class="bi bi-tag"></i>
                    <span>Categories</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.blogs.index') }}"
                    class="@if (request()->routeIs('admin.blogs.*')) active @endif">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Blog Posts</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.certificates.index') }}"
                    class="@if (request()->routeIs('admin.certificates.*')) active @endif">
                    <i class="bi bi-award"></i>
                    <span>Certificates</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.contacts.index') }}"
                    class="@if (request()->routeIs('admin.contacts.*')) active @endif">
                    <i class="bi bi-chat-left-text"></i>
                    <span>Messages</span>
                    @php
                        $unreadCount = \App\Models\Contact::where('is_read', false)->count();
                    @endphp
                    @if ($unreadCount > 0)
                        <span class="badge bg-danger ms-auto"
                            style="font-size: 0.7rem; padding: 4px 8px;">{{ $unreadCount }}</span>
                    @endif
                </a>
            </li>

            <li style="margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="nav-menu-text"
                        style="background: none; border: none; width: 100%; text-align: left;">
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            style="display: flex; align-items: center; padding: 12px 20px; color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: all 0.3s ease;">
                            <i class="bi bi-box-arrow-right"
                                style="width: 25px; text-align: center; margin-right: 12px; font-size: 1.1rem;"></i>
                            <span>Logout</span>
                        </a>
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="admin-content">
        <!-- Header -->
        <header class="admin-header">
            <div class="header-title">
                <h1>@yield('page_title', 'Dashboard')</h1>
                <small>@yield('page_subtitle', 'Welcome to BRP Admin Panel')</small>
            </div>

            <div class="header-actions">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span>{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="admin-main">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> There were some errors with your submission:
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom Scripts -->
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function () {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });

        // Confirm delete actions
        function confirmDelete(message = 'Are you sure you want to delete this item?') {
            return confirm(message);
        }
    </script>

    @yield('scripts')
</body>

</html>