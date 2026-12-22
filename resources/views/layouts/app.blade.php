<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HALOPAW – Healthy Pets, Happy Paws')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </noscript>
    @yield('head')
    <style>
        :root {
            --hp-dark-green: #0F4C3A;
            --hp-dark-green-hover: #0a3629;
            --hp-mint: #10B981;
            --hp-mint-light: #E6F7F2;
            --hp-mint-soft: #D1FAE5;
            --hp-text-dark: #0F172A;
            --hp-text-muted: #475569;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--hp-text-dark);
            background-color: #F7FAF9;
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, h4, h5, .font-heading {
            font-family: 'Montserrat', sans-serif;
            letter-spacing: -0.02em;
        }
        .form-control, .form-select {
            border-radius: 11px;
            border-color: #DCE5E1;
            padding: 0.58rem 0.85rem;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--hp-mint);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14);
        }
        .demo-bar {
            background-color: var(--hp-dark-green);
            color: #FFFFFF;
            font-size: 0.78rem;
            padding: 0.42rem 0;
        }
        .demo-bar a {
            color: var(--hp-mint-soft);
            text-decoration: none;
            font-weight: 600;
            padding: 0.15rem 0.65rem;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.22);
            transition: background-color 0.2s, border-color 0.2s;
        }
        .demo-bar a:hover {
            background-color: var(--hp-mint);
            color: #FFFFFF;
            border-color: var(--hp-mint);
        }
        .navbar-halopaw {
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid #E5ECE9;
            box-shadow: 0 4px 20px rgba(15, 76, 58, 0.045);
            padding: 0.72rem 0;
        }
        .hp-page-header {
            background: radial-gradient(circle at 92% 15%, rgba(16, 185, 129, 0.12) 0%, rgba(16, 185, 129, 0) 42%), linear-gradient(180deg, #EAF7F2 0%, #F7FAF9 100%);
            border-bottom: 1px solid #E5ECE9;
            padding: 2.35rem 0 1.85rem;
        }
        .hp-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: clamp(0.6rem, 2.35vw, 0.76rem);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            white-space: nowrap;
            max-width: 100%;
            color: var(--hp-dark-green);
            background: #FFFFFF;
            border: 1px solid #A7F3D0;
            padding: 0.25rem 0.68rem;
            border-radius: 999px;
        }
        .hp-quick-tile {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 1rem 0.65rem;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            text-decoration: none;
            color: var(--hp-text-dark);
            height: 100%;
            transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .hp-quick-tile:hover {
            transform: translateY(-3px);
            border-color: var(--hp-mint);
            box-shadow: 0 10px 24px rgba(15, 76, 58, 0.08);
            color: var(--hp-dark-green);
        }
        .hp-quick-tile-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: var(--hp-mint-light);
            color: var(--hp-dark-green);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.45rem;
            margin-bottom: 0.65rem;
        }
        .hp-search-box {
            background: #FFFFFF;
            border: 1.5px solid #CBD5E1;
            border-radius: 14px;
            padding: 0.35rem;
            box-shadow: 0 6px 20px rgba(15, 76, 58, 0.06);
        }
        .hp-search-box:focus-within {
            border-color: var(--hp-mint);
        }
        /* Mobile-first Halodoc-inspired refinements */
        .hp-hero-title {
            font-size: clamp(1.55rem, 4.2vw, 2.85rem);
            line-height: 1.15;
            color: #0F4C3A;
        }
        .hp-pill-scroll {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .hp-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 64px;
            background: #FFFFFF;
            border-top: 1px solid #E2E8F0;
            box-shadow: 0 -4px 18px rgba(15, 76, 58, 0.07);
            z-index: 1035;
            display: flex;
            align-items: center;
            justify-content: space-around;
            padding: 0 0.25rem;
        }
        .hp-bottom-nav-item {
            flex: 1;
            min-height: 48px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #64748B;
            font-size: 0.68rem;
            font-weight: 600;
            gap: 0.15rem;
            border-radius: 10px;
        }
        .hp-bottom-nav-item i {
            font-size: 1.2rem;
            line-height: 1;
        }
        .hp-bottom-nav-item.active {
            color: var(--hp-dark-green);
        }
        .hp-bottom-nav-item.active i {
            color: var(--hp-mint);
        }
        @media (max-width: 991.98px) {
            body {
                padding-bottom: 66px;
            }
            .floating-chat-btn {
                bottom: 68px !important;
                right: 12px !important;
                padding: 0.45rem 0.82rem !important;
                font-size: 0.76rem !important;
                z-index: 1030 !important;
            }
        }
        @media (max-width: 767.98px) {
            .navbar-halopaw {
                padding: 0.45rem 0;
            }
            .brand-logo img {
                height: 34px !important;
            }
            .hp-bottom-nav {
                height: 58px;
            }
            .hp-bottom-nav-item {
                font-size: 0.64rem;
            }
            .hp-bottom-nav-item i {
                font-size: 1.1rem;
            }
            .hp-page-header {
                padding: 1rem 0 0.85rem;
            }
            section.py-5 {
                padding-top: 1.65rem !important;
                padding-bottom: 1.65rem !important;
            }
            .hp-search-box {
                padding: 0.2rem 0.3rem;
                border-radius: 12px;
            }
            .hp-search-box .form-control,
            .hp-search-box .form-select {
                font-size: 0.84rem;
                padding: 0.4rem 0.5rem;
            }
            .hp-search-box .btn {
                min-height: 36px !important;
                padding: 0.35rem 0.85rem !important;
                font-size: 0.8rem;
            }
            .accordion-button {
                padding: 0.72rem 0.9rem;
                font-size: 0.85rem;
            }
            body {
                font-size: 0.875rem;
                line-height: 1.5;
            }
            .hp-hero-title {
                font-size: 1.25rem !important;
                line-height: 1.24 !important;
            }
            h1, .h1 { font-size: 1.22rem !important; line-height: 1.25; }
            h2, .h2 { font-size: 1.08rem !important; line-height: 1.28; }
            h3, .h3 { font-size: 0.98rem !important; line-height: 1.3; }
            h4, .h4 { font-size: 0.92rem !important; line-height: 1.32; }
            h5, .h5 { font-size: 0.86rem !important; line-height: 1.35; }
            h6, .h6 { font-size: 0.82rem !important; line-height: 1.35; }
            .lead { font-size: 0.9rem !important; }
            .fs-4 { font-size: 1.02rem !important; }
            .fs-5 { font-size: 0.9rem !important; }
            .small, small { font-size: 0.78rem !important; }
            .hp-quick-tile {
                padding: 0.6rem 0.3rem;
                border-radius: 13px;
            }
            .hp-quick-tile .fw-bold {
                font-size: 0.74rem !important;
            }
            .hp-quick-tile-icon {
                width: 38px;
                height: 38px;
                font-size: 1.12rem;
                border-radius: 11px;
                margin-bottom: 0.35rem;
            }
            .hp-pill-scroll {
                flex-wrap: wrap !important;
                gap: 0.35rem !important;
            }
            .hp-pill-scroll .btn {
                font-size: 0.72rem !important;
                padding: 0.26rem 0.65rem !important;
                line-height: 1.35 !important;
            }
            .hp-mobile-shelf {
                flex-wrap: nowrap !important;
                justify-content: flex-start !important;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch;
                padding-bottom: 0.5rem;
                scrollbar-width: none;
            }
            .hp-mobile-shelf::-webkit-scrollbar {
                display: none;
            }
            .hp-mobile-shelf > [class*="col-"] {
                flex: 0 0 68%;
                max-width: 68%;
                scroll-snap-align: start;
            }
            .hp-mobile-shelf.hp-shelf-compact > [class*="col-"] {
                flex: 0 0 54%;
                max-width: 54%;
            }
        }
        .brand-logo {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            color: var(--hp-dark-green);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
        }
        .brand-badge {
            width: 40px;
            height: 40px;
            background-color: var(--hp-mint-light);
            color: var(--hp-dark-green);
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .nav-link-hp {
            color: #334155;
            font-weight: 600;
            font-size: 0.92rem;
            padding: 0.5rem 0.9rem !important;
            border-radius: 8px;
        }
        .nav-link-hp:hover, .nav-link-hp.active {
            color: var(--hp-dark-green);
            background-color: var(--hp-mint-light);
        }
        .btn-hp-primary {
            background-color: var(--hp-dark-green);
            color: #FFFFFF;
            font-weight: 700;
            border-radius: 11px;
            padding: 0.65rem 1.35rem;
            border: none;
            transition: transform 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-hp-primary:hover {
            background-color: var(--hp-dark-green-hover);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(15, 76, 58, 0.18);
        }
        .btn-hp-mint {
            background-color: var(--hp-mint);
            color: #FFFFFF;
            font-weight: 700;
            border-radius: 11px;
            padding: 0.65rem 1.35rem;
            border: none;
            transition: transform 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-hp-mint:hover {
            background-color: #059669;
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.24);
        }
        .btn-hp-outline {
            border: 1.5px solid var(--hp-dark-green);
            color: var(--hp-dark-green);
            font-weight: 700;
            border-radius: 11px;
            padding: 0.6rem 1.3rem;
            background: transparent;
            transition: transform 0.15s ease, background-color 0.15s ease, color 0.15s ease;
        }
        .btn-hp-outline:hover {
            background-color: var(--hp-dark-green);
            color: #FFFFFF;
            transform: translateY(-1px);
        }
        .btn-sm.btn-hp-primary,
        .btn-sm.btn-hp-mint,
        .btn-sm.btn-hp-outline {
            padding: 0.32rem 0.8rem;
            font-size: 0.82rem;
            border-radius: 9px;
        }
        .card-hp {
            background: #FFFFFF;
            border: 1px solid #E5ECE9;
            border-radius: 18px;
            box-shadow: 0 2px 10px rgba(15, 76, 58, 0.025);
            transition: transform 0.18s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hp:hover {
            border-color: #6EE7B7;
            box-shadow: 0 14px 30px rgba(15, 76, 58, 0.075);
        }
        .hp-no-shadow,
        .hp-no-shadow:hover {
            box-shadow: none !important;
        }
        .floating-chat-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1040;
            background-color: var(--hp-mint);
            color: #FFFFFF;
            border-radius: 50px;
            padding: 0.75rem 1.25rem;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .floating-chat-btn:hover {
            background-color: var(--hp-dark-green);
            color: #FFFFFF;
        }
        .footer-hp {
            background-color: var(--hp-dark-green);
            color: #E2E8F0;
            padding: 3.5rem 0 1.75rem;
        }
        .footer-hp a {
            color: #CBD5E1;
            text-decoration: none;
        }
        .footer-hp a:hover {
            color: #FFFFFF;
        }
        .accordion-button:not(.collapsed) {
            background-color: var(--hp-mint-light);
            color: var(--hp-dark-green);
            box-shadow: none;
        }
        .accordion-button:focus {
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Main Navbar -->
    <nav class="navbar navbar-expand-lg navbar-halopaw sticky-top">
        <div class="container">
            <a class="brand-logo" href="{{ route('home') }}">
                <img src="{{ asset('images/halopaw-logo.svg') }}" alt="HALOPAW" style="height: 52px; width: auto; object-fit: contain;">
            </a>

            <div class="d-flex align-items-center gap-2 d-lg-none ms-auto me-2">
                @auth
                    @php
                        $mobileCartCount = Auth::user()->role === 'customer'
                            ? Auth::user()->cartItems()->sum('quantity')
                            : 0;
                        $mobileNotifCount = Auth::user()->unreadNotificationsCount();
                    @endphp
                    @if(Auth::user()->role === 'customer')
                        <button type="button" class="btn btn-light position-relative border d-inline-flex align-items-center justify-content-center" style="min-width: 44px; min-height: 44px;" data-bs-toggle="offcanvas" data-bs-target="#miniCartDrawer" title="Keranjang">
                            <i class="bi bi-cart3"></i>
                            @if($mobileCartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">{{ $mobileCartCount }}</span>
                            @endif
                        </button>
                    @endif
                    <a href="{{ route('notifications.index') }}" class="btn btn-light position-relative border d-inline-flex align-items-center justify-content-center" style="min-width: 44px; min-height: 44px;" title="Notifikasi">
                        <i class="bi bi-bell"></i>
                        @if($mobileNotifCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $mobileNotifCount }}</span>
                        @endif
                    </a>
                @endauth
            </div>

            <button class="navbar-toggler" style="min-width: 44px; min-height: 44px;" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-link nav-link-hp {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-hp {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-hp {{ request()->routeIs('doctors') ? 'active' : '' }}" href="{{ route('doctors') }}">Dokter Hewan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-hp {{ request()->routeIs('shop.*') ? 'active' : '' }}" href="{{ route('shop.index') }}">Pet Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-hp {{ request()->routeIs('articles.*') ? 'active' : '' }}" href="{{ route('articles.index') }}">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-hp {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Klinik</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        @php
                            $navCartItems = Auth::user()->role === 'customer'
                                ? Auth::user()->cartItems()->with('product')->get()
                                : collect();
                            $cartCount = $navCartItems->sum('quantity');
                            $notifCount = Auth::user()->unreadNotificationsCount();
                        @endphp
                        <button type="button" class="btn btn-light position-relative border" data-bs-toggle="offcanvas" data-bs-target="#miniCartDrawer" title="Keranjang">
                            <i class="bi bi-cart3"></i>
                            @if($cartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">{{ $cartCount }}</span>
                            @endif
                        </button>
                        <a href="{{ route('notifications.index') }}" class="btn btn-light position-relative border" title="Notifikasi">
                            <i class="bi bi-bell"></i>
                            @if($notifCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $notifCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route(Auth::user()->dashboardRoute()) }}" class="btn btn-hp-primary">
                            <i class="bi bi-grid-fill me-1"></i>Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-hp-outline">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-hp-mint">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if(session('success') || session('error'))
        <div class="container mt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    @endif

    @yield('content')

    <!-- Floating Quick Chat CTA -->
    <a href="{{ route('customer.consultations.create') }}" class="floating-chat-btn">
        <i class="bi bi-chat-dots-fill fs-5"></i>
        <span>Chat Dokter</span>
    </a>

    <!-- Mobile Bottom Navigation (Halodoc-style) -->
    <nav class="hp-bottom-nav d-lg-none" aria-label="Navigasi Mobile">
        <a href="{{ route('home') }}" class="hp-bottom-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
            <i class="bi {{ request()->routeIs('home') ? 'bi-house-door-fill' : 'bi-house-door' }}"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('services') }}" class="hp-bottom-nav-item {{ request()->routeIs('services') ? 'active' : '' }}">
            <i class="bi {{ request()->routeIs('services') ? 'bi-grid-fill' : 'bi-grid' }}"></i>
            <span>Layanan</span>
        </a>
        <a href="{{ route('doctors') }}" class="hp-bottom-nav-item {{ request()->routeIs('doctors') ? 'active' : '' }}">
            <i class="bi {{ request()->routeIs('doctors') ? 'bi-heart-pulse-fill' : 'bi-heart-pulse' }}"></i>
            <span>Dokter</span>
        </a>
        <a href="{{ route('shop.index') }}" class="hp-bottom-nav-item {{ request()->routeIs('shop.*') ? 'active' : '' }}">
            <i class="bi {{ request()->routeIs('shop.*') ? 'bi-bag-heart-fill' : 'bi-bag-heart' }}"></i>
            <span>Pet Shop</span>
        </a>
        @auth
            <a href="{{ route(Auth::user()->dashboardRoute()) }}" class="hp-bottom-nav-item">
                <i class="bi bi-person-circle"></i>
                <span>Akun</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="hp-bottom-nav-item {{ request()->routeIs('login') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Masuk</span>
            </a>
        @endauth
    </nav>

    @auth
    <!-- Mini Cart Offcanvas Drawer -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="miniCartDrawer" aria-labelledby="miniCartLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="miniCartLabel" style="color: #0F4C3A;">
                <i class="bi bi-cart3 me-2 text-success"></i>Keranjang Belanja
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <div>
                @forelse($navCartItems ?? [] as $ci)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                        <div>
                            <div class="fw-bold">{{ $ci->product->name }}</div>
                            <span class="text-muted">{{ $ci->quantity }} x Rp{{ number_format($ci->product->price, 0, ',', '.') }}</span>
                        </div>
                        <span class="fw-bold text-success">Rp{{ number_format($ci->subtotal, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted small">
                        <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                        Keranjang belanja masih kosong.
                    </div>
                @endforelse
            </div>
            @if(($navCartItems ?? collect())->isNotEmpty())
                <div class="pt-3 border-top">
                    <div class="d-flex justify-content-between fw-bold mb-3">
                        <span>Subtotal</span>
                        <span class="text-success">Rp{{ number_format($navCartItems->sum('subtotal'), 0, ',', '.') }}</span>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('shop.checkout') }}" class="btn btn-hp-mint">Checkout Sekarang</a>
                        <a href="{{ route('shop.cart') }}" class="btn btn-hp-outline">Lihat Keranjang Lengkap</a>
                    </div>
                </div>
            @else
                <a href="{{ route('shop.index') }}" class="btn btn-hp-primary w-100">Belanja di Pet Shop</a>
            @endif
        </div>
    </div>
    @endauth

    <footer class="footer-hp mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="mb-3">
                        <img src="{{ asset('images/halopaw-logo-light.svg') }}" alt="HALOPAW" style="height: 46px; width: auto; object-fit: contain;">
                    </div>
                    <p class="small text-white-50 mb-3">Healthy Pets, Happy Paws. Platform klinik hewan, grooming, vaksinasi, steril, scaling, pet hotel, homecare, konsultasi dokter, dan pet shop online.</p>
                    <div class="small"><i class="bi bi-geo-alt me-2 text-success"></i>Jl. Margonda No. 262, Kemiri Muka, Kec. Beji, Kota Depok, Jawa Barat 16432</div>
                    <div class="small mt-1"><i class="bi bi-telephone me-2 text-success"></i>085693957894</div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h6 class="fw-bold text-white mb-3">Layanan</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('services') }}">Praktik Dokter</a></li>
                        <li><a href="{{ route('services') }}">Vaksin, Steril &amp; Scaling</a></li>
                        <li><a href="{{ route('services') }}">Grooming</a></li>
                        <li><a href="{{ route('services') }}">Pet Hotel</a></li>
                        <li><a href="{{ route('services') }}">Homecare</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h6 class="fw-bold text-white mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('doctors') }}">Jadwal Dokter Hewan</a></li>
                        <li><a href="{{ route('shop.index') }}">Belanja di Pet Shop</a></li>
                        <li><a href="{{ route('register') }}">Daftar Pelanggan Baru</a></li>
                        <li><a href="{{ route('about') }}">Tentang HALOPAW</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h6 class="fw-bold text-white mb-3">Jam Operasional</h6>
                    <p class="small text-white-50 mb-1">Senin – Minggu: 08:00 – 20:00 WIB</p>
                    <p class="small text-white-50">Konsultasi online, reservasi klinik, homecare, dan pemesanan kebutuhan hewan tersedia dalam satu dashboard.</p>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="d-flex flex-wrap justify-content-between small text-white-50">
                <span>&copy; {{ date('Y') }} HALOPAW – Healthy Pets, Happy Paws.</span>
                <span>Platform Pet Care &amp; Pet Shop Online</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-toggle-password]');
            if (!btn) return;
            const input = btn.closest('.input-group')?.querySelector('input');
            const icon = btn.querySelector('i');
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            if (icon) {
                icon.classList.toggle('bi-eye', !show);
                icon.classList.toggle('bi-eye-slash', show);
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
