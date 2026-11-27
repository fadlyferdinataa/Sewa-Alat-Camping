<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Sewa Alat Camping</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- AdminLTE 3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">

    <style>
        :root {
            --primary: #2d6a4f;
            --primary-dark: #1b4332;
            --primary-light: #52b788;
            --accent: #f9a825;
            --sidebar-bg: #1b4332;
            --sidebar-text: #d8f3dc;
            --sidebar-hover: rgba(82,183,136,.18);
            --card-shadow: 0 4px 24px rgba(0,0,0,.08);
        }

        body { font-family: 'Inter', sans-serif; background: #f0f4f8; }

        /* ── Sidebar ── */
        .main-sidebar { background: var(--sidebar-bg) !important; }
        .brand-link {
            background: var(--primary-dark) !important;
            border-bottom: 1px solid rgba(255,255,255,.1) !important;
        }
        .brand-link .brand-text {
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: .5px;
            color: #fff !important;
        }
        .sidebar-dark-success .nav-sidebar > .nav-item > .nav-link { color: var(--sidebar-text); }
        .sidebar-dark-success .nav-sidebar > .nav-item > .nav-link:hover,
        .sidebar-dark-success .nav-sidebar > .nav-item.menu-open > .nav-link {
            background: var(--sidebar-hover) !important;
            color: #fff !important;
        }
        .sidebar-dark-success .nav-sidebar > .nav-item > .nav-link.active {
            background: var(--primary-light) !important;
            color: #fff !important;
        }
        .nav-header { color: rgba(216,243,220,.5) !important; font-size: .7rem; letter-spacing: 1px; }

        /* ── Topbar ── */
        .main-header.navbar {
            background: #fff !important;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
            border-bottom: none !important;
        }

        /* ── Cards ── */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            transition: transform .2s, box-shadow .2s;
        }
        .card:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(0,0,0,.12); }
        .card-header {
            border-radius: 12px 12px 0 0 !important;
            font-weight: 600;
            background: #fff;
            border-bottom: 1px solid #f0f0f0;
        }

        /* ── Stat cards ── */
        .stat-card { border-radius: 16px; overflow: hidden; position: relative; }
        .stat-card .stat-icon {
            font-size: 3rem;
            opacity: .2;
            position: absolute;
            right: 16px;
            bottom: 12px;
        }

        /* ── Badges & pills ── */
        .badge-aktif    { background: #d1fae5; color: #065f46; }
        .badge-selesai  { background: #dbeafe; color: #1e40af; }
        .badge-dibatalkan { background: #fee2e2; color: #991b1b; }
        .badge-baik     { background: #d1fae5; color: #065f46; }
        .badge-rusak-ringan { background: #fef3c7; color: #92400e; }
        .badge-rusak-berat  { background: #fee2e2; color: #991b1b; }

        /* ── Buttons ── */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); }

        /* ── Table ── */
        .table thead th {
            background: #f8fafc;
            font-weight: 600;
            font-size: .8rem;
            letter-spacing: .5px;
            text-transform: uppercase;
            border-bottom: 2px solid #e5e7eb;
        }
        .table tbody tr:hover { background: #f0fdf4; }

        /* ── Content ── */
        .content-wrapper { background: #f0f4f8 !important; }
        .content-header h1 { font-weight: 700; font-size: 1.4rem; color: #1e293b; }

        /* ── Form ── */
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 .25rem rgba(82,183,136,.2);
        }

        /* ── Pagination ── */
        .page-link { color: var(--primary); }
        .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }

        /* ── Alerts ── */
        .alert { border: none; border-radius: 10px; border-left: 4px solid transparent; }
        .alert-success { border-left-color: #10b981; background: #ecfdf5; color: #065f46; }
        .alert-danger  { border-left-color: #ef4444; background: #fef2f2; color: #991b1b; }

        /* ── Sidebar icon ── */
        .nav-icon { width: 1.6rem !important; }

        /* ── Animate ── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-in { animation: fadeInUp .35s ease both; }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- ── TOPBAR ── --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="bi bi-list fs-5"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('dashboard') }}" class="nav-link fw-semibold text-success">
                    <i class="bi bi-tent me-1"></i> Sewa Alat Camping
                </a>
            </li>
        </ul>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center text-white fw-bold"
                         style="width:32px;height:32px;font-size:.85rem">
                        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                    </div>
                    <span class="d-none d-md-inline fw-medium text-dark">{{ auth()->user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                    <li><h6 class="dropdown-header">{{ auth()->user()->email }}</h6></li>
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    {{-- ── SIDEBAR ── --}}
    <aside class="main-sidebar sidebar-dark-success elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link px-3 py-3">
            <i class="bi bi-tent-fill me-2 text-success fs-5"></i>
            <span class="brand-text">Sewa Alat Camping</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
                <div class="image">
                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center text-white fw-bold mx-2"
                         style="width:33px;height:33px">
                        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                    </div>
                </div>
                <div class="info">
                    <a href="{{ route('profile.edit') }}" class="d-block text-white fw-medium" style="font-size:.85rem">
                        {{ auth()->user()->name }}
                    </a>
                    <span class="badge {{ auth()->user()->isAdmin() ? 'bg-warning text-dark' : 'bg-info text-dark' }}" style="font-size:.65rem">
                        {{ strtoupper(auth()->user()->role) }}
                    </span>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                    <li class="nav-header">UTAMA</li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    {{-- MASTER DATA — Admin Only --}}
                    @if(auth()->user()->isAdmin())
                    <li class="nav-header">MASTER DATA</li>
                    <li class="nav-item">
                        <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-tags"></i>
                            <p>Kategori Alat</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('alat.index') }}" class="nav-link {{ request()->routeIs('alat.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-backpack3"></i>
                            <p>Alat Camping</p>
                        </a>
                    </li>
                    @else
                    <li class="nav-header">DATA ALAT</li>
                    <li class="nav-item">
                        <a href="{{ route('alat.index') }}" class="nav-link {{ request()->routeIs('alat.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-backpack3"></i>
                            <p>Alat Camping</p>
                        </a>
                    </li>
                    @endif

                    <li class="nav-header">OPERASIONAL</li>
                    <li class="nav-item">
                        <a href="{{ route('pelanggan.index') }}" class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Pelanggan</p>
                        </a>
                    </li>

                    <li class="nav-header">TRANSAKSI</li>
                    <li class="nav-item">
                        <a href="{{ route('transaksi.index') }}" class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-receipt"></i>
                            <p>Transaksi Sewa</p>
                        </a>
                    </li>

                    {{-- LAPORAN — Admin Only --}}
                    @if(auth()->user()->isAdmin())
                    <li class="nav-header">LAPORAN</li>
                    <li class="nav-item">
                        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-bar-chart-line"></i>
                            <p>Laporan</p>
                        </a>
                    </li>
                    @endif

                    <li class="nav-header">LAINNYA</li>
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link" target="_blank">
                            <i class="nav-icon bi bi-globe"></i>
                            <p>Halaman Publik <i class="bi bi-box-arrow-up-right ms-1" style="font-size:.7rem"></i></p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    {{-- ── CONTENT ── --}}
    <div class="content-wrapper">
        <div class="content-header py-3 px-4">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('title', 'Dashboard')</h1>
                    </div>
                    <div class="col-sm-6 text-end">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-end mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-success">Home</a></li>
                                @yield('breadcrumb')
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <section class="content px-4 pb-4">
            <div class="container-fluid">
                {{-- Alert Flash --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show animate-in" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show animate-in" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </section>
    </div>

    {{-- Footer --}}
    <footer class="main-footer text-center text-muted py-2" style="font-size:.8rem">
        <strong>&copy; {{ date('Y') }} Sewa Alat Camping.</strong> All rights reserved.
    </footer>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
@stack('scripts')
</body>
</html>
