<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIAKAD')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@auth
{{-- ─────────────────────────────── SIDEBAR LAYOUT ─────────────────────────────── --}}
<div class="app-layout">

    {{-- Sidebar --}}
    <aside class="sidebar">

        {{-- Branding --}}
        <div class="sidebar-header">
            <div class="sidebar-logo">SA</div>
            <div class="sidebar-brand">
                <strong>SIAKAD</strong>
                <small>Sistem Informasi Akademik</small>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="sidebar-nav">
            <p class="nav-label">Menu Utama</p>

            @if (auth()->user()->role === 'admin')

                <a href="{{ route('dashboard') }}"
                   class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.dosen.index') }}"
                   class="nav-item {{ request()->routeIs('admin.dosen.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i>
                    Data Dosen
                </a>

                <a href="{{ route('admin.mahasiswa.index') }}"
                   class="nav-item {{ request()->routeIs('admin.mahasiswa.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    Data Mahasiswa
                </a>

                <a href="{{ route('admin.matakuliah.index') }}"
                   class="nav-item {{ request()->routeIs('admin.matakuliah.*') ? 'active' : '' }}">
                    <i class="bi bi-book"></i>
                    Mata Kuliah
                </a>

                <a href="{{ route('admin.jadwal.index') }}"
                   class="nav-item {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i>
                    Jadwal Kuliah
                </a>

                <a href="{{ route('admin.krs.index') }}"
                   class="nav-item {{ request()->routeIs('admin.krs.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-data"></i>
                    Data KRS
                </a>

            @else

                <a href="{{ route('dashboard') }}"
                   class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a href="{{ route('mahasiswa.jadwal.index') }}"
                   class="nav-item {{ request()->routeIs('mahasiswa.jadwal.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i>
                    Jadwal Kuliah
                </a>

                <a href="{{ route('mahasiswa.krs.index') }}"
                   class="nav-item {{ request()->routeIs('mahasiswa.krs.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i>
                    KRS Saya
                </a>

            @endif
        </nav>

        {{-- User & Logout --}}
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="sidebar-user-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ ucfirst(auth()->user()->role) }}</small>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <i class="bi bi-box-arrow-right"></i>
                    Keluar
                </button>
            </form>
        </div>

    </aside>

    {{-- Main content --}}
    <div class="main-wrapper">
        <main class="main-content">

            @if (session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

        <footer class="footer">
            &copy; {{ date('Y') }} SIAKAD &mdash; Sistem Informasi Akademik
        </footer>
    </div>

</div>

@else
{{-- ─────────────────────────────── AUTH LAYOUT ─────────────────────────────── --}}
<div class="auth-layout">
    @yield('content')
</div>
@endauth

</body>
</html>
