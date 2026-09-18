<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Booking Aula')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    @stack('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/css/layouts/user.css') }}">
</head>
<body>

{{-- ── TOP NAVBAR ── --}}
<nav class="top-navbar">
    <div class="container-lg">
        <div class="d-flex align-items-center justify-content-between">

            {{-- Brand --}}
            <a href="{{ route('dashboard') }}" class="navbar-brand-text">
                <div class="brand-icon"><i class="bi bi-book"></i></div>
                Booking Aula
            </a>

            {{-- Nav Links (desktop) --}}
            <div class="d-none d-md-flex align-items-center gap-1">
                <a href="{{ route('dashboard') }}"
                   class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house"></i> Beranda
                </a>
                <a href="{{ route('bookings.create') }}"
                   class="nav-link-custom {{ request()->routeIs('bookings.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i> Buat Booking
                </a>
                <a href="{{ route('bookings.index') }}"
                   class="nav-link-custom {{ request()->routeIs('bookings.index') ? 'active' : '' }}">
                    <i class="bi bi-list-check"></i> Riwayat
                </a>
            </div>

            {{-- User Dropdown --}}
            <div class="dropdown">
                <button class="btn d-flex align-items-center gap-2 px-2 py-1 border rounded-pill"
                        style="background:#f8fafc; font-size:.875rem"
                        data-bs-toggle="dropdown">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="d-none d-sm-inline text-dark fw-medium">
                        {{ auth()->user()->name }}
                    </span>
                    <i class="bi bi-chevron-down text-muted" style="font-size:.7rem"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-1" style="border-radius:12px; min-width:180px">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-semibold text-dark" style="font-size:.875rem">{{ auth()->user()->name }}</div>
                        <div class="text-muted" style="font-size:.775rem">{{ auth()->user()->email }}</div>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('bookings.create') }}">
                            <i class="bi bi-plus-circle text-primary"></i> Buat Booking
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('bookings.index') }}">
                            <i class="bi bi-list-check text-primary"></i> Riwayat Booking
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger">
                                <i class="bi bi-box-arrow-left"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</nav>

{{-- ── MOBILE BOTTOM NAV ── --}}
<nav class="d-md-none fixed-bottom bg-white border-top px-3 py-2" style="z-index:998">
    <div class="d-flex justify-content-around">
        <a href="{{ route('dashboard') }}"
           class="d-flex flex-column align-items-center text-decoration-none {{ request()->routeIs('dashboard') ? 'text-primary' : 'text-muted' }}"
           style="font-size:.7rem; gap:2px">
            <i class="bi bi-house fs-5"></i> Beranda
        </a>
        <a href="{{ route('bookings.create') }}"
           class="d-flex flex-column align-items-center text-decoration-none {{ request()->routeIs('bookings.create') ? 'text-primary' : 'text-muted' }}"
           style="font-size:.7rem; gap:2px">
            <i class="bi bi-plus-circle fs-5"></i> Booking
        </a>
        <a href="{{ route('bookings.index') }}"
           class="d-flex flex-column align-items-center text-decoration-none {{ request()->routeIs('bookings.index') ? 'text-primary' : 'text-muted' }}"
           style="font-size:.7rem; gap:2px">
            <i class="bi bi-list-check fs-5"></i> Riwayat
        </a>
    </div>
</nav>

{{-- ── FLASH MESSAGES ── --}}
@if(session('success') || session('error'))
<div class="container-lg mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ session('error') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>
@endif

{{-- ── PAGE HERO (opsional per halaman) ── --}}
@hasSection('hero')
<div class="page-hero">
    <div class="container-lg">
        @yield('hero')
    </div>
</div>
@endif

{{-- ── MAIN CONTENT ── --}}
<main class="main-content container-lg py-4" style="padding-bottom: 5rem !important">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>