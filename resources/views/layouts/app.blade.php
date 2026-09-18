<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Booking Aula')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('build/assets/css/admin.css') }}">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-soft: #eef2ff;
            --sidebar-bg: #1e1b4b;
            --sidebar-text: #c7d2fe;
        }

        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; }

        .navbar-brand span { color: var(--primary); }

        .sidebar {
            background: var(--sidebar-bg);
            min-height: 100vh;
            width: 240px;
            position: fixed;
            left: 0; top: 0;
            padding-top: 1rem;
            z-index: 100;
        }

        .sidebar .nav-link {
            color: var(--sidebar-text);
            padding: .6rem 1.2rem;
            border-radius: 8px;
            margin: 2px 8px;
            font-size: .9rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,.1);
            color: #fff;
        }

        .sidebar .nav-link i { width: 20px; }

        .main-content { margin-left: 240px; padding: 1.5rem; }

        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .card-header { background: #fff; border-bottom: 1px solid #f1f5f9; border-radius: 12px 12px 0 0 !important; }

        .stat-card { border-left: 4px solid var(--primary); }
        .stat-card .stat-number { font-size: 2rem; font-weight: 700; color: var(--primary); }

        .badge-pending  { background-color: #fef3c7; color: #92400e; }
        .badge-approved { background-color: #d1fae5; color: #065f46; }
        .badge-rejected { background-color: #fee2e2; color: #991b1b; }

        .table th { font-size: .8rem; text-transform: uppercase; color: #64748b; letter-spacing: .05em; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

@auth
    <div class="sidebar d-flex flex-column">
        <div class="px-3 pb-3 mb-2 border-bottom border-indigo-900">
            <h6 class="text-white fw-bold mb-0">
                <i class="bi bi-book"></i>Booking Aula
            </h6>
            <small class="text-muted" style="font-size:.75rem">{{ auth()->user()->name }}</small>
        </div>

        <nav class="nav flex-column flex-grow-1">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a href="{{ route('admin.bookings') }}"
                   class="nav-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check me-2"></i>Semua Booking
                </a>
                <a href="{{ route('admin.users') }}"
                   class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i>Kelola User
                </a>
            @else
                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house me-2"></i>Beranda
                </a>
                <a href="{{ route('bookings.create') }}"
                   class="nav-link {{ request()->routeIs('bookings.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle me-2"></i>Buat Booking
                </a>
                <a href="{{ route('bookings.index') }}"
                   class="nav-link {{ request()->routeIs('bookings.index') ? 'active' : '' }}">
                    <i class="bi bi-list-check me-2"></i>Riwayat Booking
                </a>
            @endif
        </nav>

        <div class="p-3 border-top border-indigo-900">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-light w-100">
                    <i class="bi bi-box-arrow-left me-1"></i>Logout
                </button>
            </form>
        </div>
    </div>

    <main class="main-content">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
@else
    @yield('content')
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>