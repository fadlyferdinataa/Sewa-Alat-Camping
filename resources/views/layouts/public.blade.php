<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sewa Alat Camping')</title>
    <meta name="description" content="@yield('meta_desc', 'Sewa alat camping berkualitas dengan harga terjangkau.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --green-dark:  #1b4332;
            --green:       #2d6a4f;
            --green-mid:   #40916c;
            --green-light: #52b788;
            --accent:      #f9a825;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; color: #1e293b; }

        /* ── Navbar ── */
        .navbar-public {
            background: rgba(27,67,50,.97);
            backdrop-filter: blur(12px);
            position: sticky; top: 0; z-index: 999;
            padding: 14px 0;
            box-shadow: 0 2px 20px rgba(0,0,0,.3);
        }
        .navbar-brand-custom {
            font-size: 1.2rem; font-weight: 800;
            color: #fff !important; text-decoration: none;
            display: flex; align-items: center; gap: 10px;
        }
        .navbar-brand-custom .icon {
            width: 40px; height: 40px;
            background: var(--green-light);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }
        .nav-link-custom {
            color: rgba(255,255,255,.8) !important;
            font-weight: 500; text-decoration: none;
            transition: color .2s;
            padding: 6px 14px;
            border-radius: 8px;
        }
        .nav-link-custom:hover, .nav-link-custom.active {
            color: #fff !important;
            background: rgba(255,255,255,.12);
        }
        .btn-nav-login {
            background: var(--green-light);
            color: #fff !important;
            border-radius: 8px;
            padding: 8px 20px !important;
            font-weight: 600 !important;
            transition: background .2s, transform .15s;
        }
        .btn-nav-login:hover {
            background: var(--green-mid) !important;
            transform: translateY(-1px);
        }

        /* ── Footer ── */
        footer {
            background: var(--green-dark);
            color: rgba(255,255,255,.7);
            padding: 48px 0 24px;
        }
        footer h5 { color: #fff; font-weight: 700; }
        footer a  { color: rgba(255,255,255,.6); text-decoration: none; }
        footer a:hover { color: #fff; }
        footer .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.1);
            padding-top: 20px; margin-top: 32px;
            font-size: .82rem;
        }

        @stack('page-styles')
    </style>
    @stack('styles')
</head>
<body>

{{-- ── NAVBAR ── --}}
<nav class="navbar-public">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="navbar-brand-custom">
                <div class="icon">🏕️</div>
                Sewa Alat Camping
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}"
                   class="nav-link-custom d-none d-md-block {{ request()->routeIs('home') ? 'active' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('katalog') }}"
                   class="nav-link-custom d-none d-md-block {{ request()->routeIs('katalog') ? 'active' : '' }}">
                    Katalog Alat
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link-custom btn-nav-login">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="nav-link-custom btn-nav-login">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- ── MAIN CONTENT ── --}}
@yield('content')

{{-- ── FOOTER ── --}}
<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="mb-3">🏕️ Sewa Alat Camping</h5>
                <p style="font-size:.88rem">
                    Menyediakan perlengkapan camping berkualitas untuk petualangan Anda.
                    Tersedia berbagai alat dengan harga terjangkau.
                </p>
            </div>
            <div class="col-md-4">
                <h5 class="mb-3">Navigasi</h5>
                <ul class="list-unstyled" style="font-size:.88rem">
                    <li class="mb-1"><a href="{{ route('home') }}">🏠 Beranda</a></li>
                    <li class="mb-1"><a href="{{ route('katalog') }}">🎒 Katalog Alat</a></li>
                    <li class="mb-1"><a href="{{ route('login') }}">🔐 Login Admin</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="mb-3">Hubungi Kami</h5>
                <ul class="list-unstyled" style="font-size:.88rem">
                    <li class="mb-1"><i class="bi bi-telephone me-2 text-success"></i>0812-3456-7890</li>
                    <li class="mb-1"><i class="bi bi-envelope me-2 text-success"></i>info@sewacamping.com</li>
                    <li class="mb-1"><i class="bi bi-geo-alt me-2 text-success"></i>Jl. Pendaki No.1, Indonesia</li>
                    <li class="mt-2">
                        <a href="#" class="me-2"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="me-2"><i class="bi bi-whatsapp fs-5"></i></a>
                        <a href="#"><i class="bi bi-facebook fs-5"></i></a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom text-center">
            &copy; {{ date('Y') }} Sewa Alat Camping. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
