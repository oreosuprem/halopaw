<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') – HALOPAW</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </noscript>
    <style>
        :root {
            --hp-dark-green: #0F4C3A;
            --hp-dark-green-hover: #0a3629;
            --hp-mint: #10B981;
            --hp-mint-light: #E6F7F2;
            --hp-text-dark: #1E293B;
            --sidebar-width: 265px;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F6F9F8;
            color: var(--hp-text-dark);
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, h4, h5 {
            font-family: 'Montserrat', sans-serif;
            letter-spacing: -0.02em;
        }
        .form-control, .form-select {
            border-radius: 11px;
            border-color: #DCE5E1;
            padding: 0.55rem 0.85rem;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--hp-mint);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14);
        }
        .sidebar {
            width: var(--sidebar-width);
            background-color: #FFFFFF;
            border-right: 1px solid #E5ECE9;
            box-shadow: 2px 0 18px rgba(15, 76, 58, 0.035);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1030;
            overflow-y: auto;
            transition: transform 0.25s ease;
        }
        .sidebar-brand {
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: var(--hp-dark-green);
            font-weight: 800;
            font-size: 1.3rem;
            border-bottom: 1px solid #F1F5F9;
        }
        .sidebar-brand .paw-icon {
            background-color: var(--hp-mint-light);
            color: var(--hp-dark-green);
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }
        .sidebar-menu {
            padding: 0.85rem 0.75rem;
        }
        .sidebar-heading {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94A3B8;
            padding: 0.75rem 0.75rem 0.25rem;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.6rem 0.85rem;
            color: #475569;
            font-weight: 600;
            font-size: 0.89rem;
            border-radius: 10px;
            text-decoration: none;
            margin-bottom: 0.18rem;
            transition: all 0.15s;
        }
        .sidebar-link i {
            width: 20px;
            text-align: center;
            font-size: 1.05rem;
        }
        .sidebar-link:hover {
            background-color: var(--hp-mint-light);
            color: var(--hp-dark-green);
        }
        .sidebar-link.active {
            background-color: var(--hp-dark-green);
            color: #FFFFFF;
            box-shadow: 0 6px 14px rgba(15, 76, 58, 0.16);
        }
        .sidebar-link.active i {
            color: #6EE7B7;
        }
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .top-navbar {
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid #E5ECE9;
            box-shadow: 0 2px 12px rgba(15, 76, 58, 0.035);
            padding: 0.85rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .content-area {
            padding: 1.65rem 1.85rem;
            flex-grow: 1;
        }
        .card-halopaw {
            background-color: #FFFFFF;
            border: 1px solid #E5ECE9;
            border-radius: 18px;
            box-shadow: 0 2px 12px rgba(15, 76, 58, 0.03);
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .table > :not(caption) > * > * {
            padding: 0.82rem 0.85rem;
            border-bottom-color: #EDF2F0;
        }
        .table tbody tr {
            transition: background-color 0.15s ease;
        }
        .table tbody tr:hover {
            background-color: #F9FCFB;
        }
        .table thead th {
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            background-color: #F3F7F5;
            border-bottom: 1px solid #E5ECE9;
        }
        @media print {
            .sidebar, .top-navbar, .no-print { display: none !important; }
            .main-wrapper { margin-left: 0 !important; }
            .content-area { padding: 0 !important; }
            body { background: #FFFFFF !important; }
            .card-halopaw { border: 1px solid #CBD5E1 !important; box-shadow: none !important; break-inside: avoid; }
        }
        .btn-halopaw-primary {
            background-color: var(--hp-dark-green);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 11px;
            border: none;
            transition: transform 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-halopaw-primary:hover {
            background-color: var(--hp-dark-green-hover);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(15, 76, 58, 0.16);
        }
        .btn-halopaw-mint {
            background-color: var(--hp-mint);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 11px;
            border: none;
            transition: transform 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-halopaw-mint:hover {
            background-color: #059669;
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(16, 185, 129, 0.22);
        }
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
            .top-navbar {
                padding: 0.65rem 1rem;
            }
            .content-area {
                padding: 0.9rem;
            }
            .sidebar-link {
                min-height: 44px;
            }
            body {
                font-size: 0.875rem;
            }
            h1, .h1 { font-size: 1.22rem !important; }
            h2, .h2 { font-size: 1.08rem !important; }
            h3, .h3 { font-size: 1rem !important; }
            h4, .h4 { font-size: 0.92rem !important; }
            h5, .h5 { font-size: 0.86rem !important; }
            .fs-3 { font-size: 1.22rem !important; }
            .fs-4 { font-size: 1.05rem !important; }
            .fs-5 { font-size: 0.9rem !important; }
            .card-halopaw {
                border-radius: 14px;
            }
            .table > :not(caption) > * > * {
                padding: 0.55rem 0.6rem;
                font-size: 0.82rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    @php
        $user = Auth::user();
        $role = $user->role;
        $unreadNotifs = $user->unreadNotificationsCount();
    @endphp

    <aside class="sidebar" id="dashboardSidebar">
        <a href="{{ route('home') }}" class="sidebar-brand justify-content-center">
            <img src="{{ asset('images/halopaw-logo.svg') }}" alt="HALOPAW" style="height: 46px; width: auto; object-fit: contain;">
        </a>

        <div class="sidebar-menu">
            @if($role === 'customer')
                <div class="sidebar-heading">Menu Pelanggan</div>
                <a href="{{ route('customer.dashboard') }}" class="sidebar-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i> Ringkasan Akun
                </a>
                <a href="{{ route('customer.pets') }}" class="sidebar-link {{ request()->routeIs('customer.pets*') ? 'active' : '' }}">
                    <i class="bi bi-heart-fill"></i> Hewan Peliharaan
                </a>
                <a href="{{ route('customer.appointments') }}" class="sidebar-link {{ request()->routeIs('customer.appointments*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check-fill"></i> Klinik &amp; Vaksin/Steril
                </a>
                <a href="{{ route('customer.grooming') }}" class="sidebar-link {{ request()->routeIs('customer.grooming*') ? 'active' : '' }}">
                    <i class="bi bi-scissors"></i> Grooming
                </a>
                <a href="{{ route('customer.hotel') }}" class="sidebar-link {{ request()->routeIs('customer.hotel*') ? 'active' : '' }}">
                    <i class="bi bi-building-check"></i> Pet Hotel
                </a>
                <a href="{{ route('customer.homecares') }}" class="sidebar-link {{ request()->routeIs('customer.homecares*') ? 'active' : '' }}">
                    <i class="bi bi-house-heart-fill"></i> Homecare
                </a>
                <a href="{{ route('customer.consultations') }}" class="sidebar-link {{ request()->routeIs('customer.consultations*') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots-fill"></i> Chat Dokter
                </a>
                <a href="{{ route('customer.medical.history') }}" class="sidebar-link {{ request()->routeIs('customer.medical.history') ? 'active' : '' }}">
                    <i class="bi bi-journal-medical"></i> Rekam Medis &amp; Vaksin
                </a>
                <a href="{{ route('customer.history') }}" class="sidebar-link {{ request()->routeIs('customer.history') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Semua Riwayat
                </a>

                <div class="sidebar-heading mt-2">Pet Shop</div>
                <a href="{{ route('shop.index') }}" class="sidebar-link">
                    <i class="bi bi-shop"></i> Belanja Pet Shop
                </a>
                <a href="{{ route('shop.cart') }}" class="sidebar-link {{ request()->routeIs('shop.cart') ? 'active' : '' }}">
                    <i class="bi bi-cart3"></i> Keranjang Belanja
                </a>
                <a href="{{ route('shop.orders') }}" class="sidebar-link {{ request()->routeIs('shop.orders*') ? 'active' : '' }}">
                    <i class="bi bi-bag-check-fill"></i> Pesanan Saya
                </a>
                <a href="{{ route('shop.wishlist') }}" class="sidebar-link {{ request()->routeIs('shop.wishlist*') ? 'active' : '' }}">
                    <i class="bi bi-heart-fill"></i> Wishlist Produk
                </a>

                <div class="sidebar-heading mt-2">Akun</div>
                <a href="{{ route('customer.profile') }}" class="sidebar-link {{ request()->routeIs('customer.profile') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> Profil Saya
                </a>

            @elseif($role === 'doctor')
                <div class="sidebar-heading">Panel Dokter Hewan</div>
                <a href="{{ route('doctor.dashboard') }}" class="sidebar-link {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard Praktik
                </a>
                <a href="{{ route('doctor.consultations') }}" class="sidebar-link {{ request()->routeIs('doctor.consultations*') ? 'active' : '' }}">
                    <i class="bi bi-chat-square-text-fill"></i> Konsultasi Chat
                </a>
                <a href="{{ route('doctor.appointments') }}" class="sidebar-link {{ request()->routeIs('doctor.appointments*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event-fill"></i> Jadwal Pemeriksaan
                </a>
                <a href="{{ route('doctor.queue') }}" class="sidebar-link {{ request()->routeIs('doctor.queue*') ? 'active' : '' }}">
                    <i class="bi bi-list-ol"></i> Antrean Hari Ini
                </a>
                <a href="{{ route('doctor.homecares') }}" class="sidebar-link {{ request()->routeIs('doctor.homecares*') ? 'active' : '' }}">
                    <i class="bi bi-house-heart-fill"></i> Kunjungan Homecare
                </a>
                <a href="{{ route('doctor.patients') }}" class="sidebar-link {{ request()->routeIs('doctor.patients*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard2-pulse-fill"></i> Pasien &amp; Rekam Medis
                </a>
                <a href="{{ route('doctor.profile') }}" class="sidebar-link {{ request()->routeIs('doctor.profile') ? 'active' : '' }}">
                    <i class="bi bi-person-badge-fill"></i> Profil &amp; Jadwal SIP
                </a>

            @elseif($role === 'admin')
                <div class="sidebar-heading">Operasional Klinik</div>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard Admin
                </a>
                <a href="{{ route('admin.queue') }}" class="sidebar-link {{ request()->routeIs('admin.queue*') ? 'active' : '' }}">
                    <i class="bi bi-list-ol"></i> Antrean Hari Ini
                </a>
                <a href="{{ route('admin.appointments') }}" class="sidebar-link {{ request()->routeIs('admin.appointments*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-range-fill"></i> Pemeriksaan &amp; Medis
                </a>
                <a href="{{ route('admin.groomings') }}" class="sidebar-link {{ request()->routeIs('admin.groomings*') ? 'active' : '' }}">
                    <i class="bi bi-scissors"></i> Booking Grooming
                </a>
                <a href="{{ route('admin.hotels') }}" class="sidebar-link {{ request()->routeIs('admin.hotels*') ? 'active' : '' }}">
                    <i class="bi bi-building-check"></i> Reservasi Pet Hotel
                </a>
                <a href="{{ route('admin.homecares') }}" class="sidebar-link {{ request()->routeIs('admin.homecares*') ? 'active' : '' }}">
                    <i class="bi bi-house-heart-fill"></i> Layanan Homecare
                </a>
                <a href="{{ route('admin.articles') }}" class="sidebar-link {{ request()->routeIs('admin.articles*') ? 'active' : '' }}">
                    <i class="bi bi-journal-richtext"></i> Artikel Edukasi
                </a>
                <a href="{{ route('admin.orders') }}" class="sidebar-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff"></i> Pesanan Pet Shop
                </a>
                <a href="{{ route('admin.payments') }}" class="sidebar-link {{ request()->routeIs('admin.payments*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card-2-front-fill"></i> Pusat Pembayaran
                </a>

                <div class="sidebar-heading mt-2">Katalog &amp; Promo</div>
                <a href="{{ route('admin.products') }}" class="sidebar-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam-fill"></i> Produk Pet Shop
                </a>
                <a href="{{ route('admin.services') }}" class="sidebar-link {{ request()->routeIs('admin.services*') ? 'active' : '' }}">
                    <i class="bi bi-hospital-fill"></i> Layanan Klinik
                </a>
                <a href="{{ route('admin.promotions') }}" class="sidebar-link {{ request()->routeIs('admin.promotions*') ? 'active' : '' }}">
                    <i class="bi bi-tag-fill"></i> Promo &amp; Voucher
                </a>
                <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> Profil &amp; Kata Sandi
                </a>

            @elseif($role === 'super_admin')
                <div class="sidebar-heading">Owner Klinik</div>
                <a href="{{ route('superadmin.dashboard') }}" class="sidebar-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-pie-chart-fill"></i> Pusat Kendali
                </a>
                <a href="{{ route('superadmin.users') }}" class="sidebar-link {{ request()->routeIs('superadmin.users*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Kelola Pengguna
                </a>
                <a href="{{ route('superadmin.reports') }}" class="sidebar-link {{ request()->routeIs('superadmin.reports*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i> Laporan Keuangan
                </a>
                <a href="{{ route('admin.products') }}" class="sidebar-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam-fill"></i> Produk Pet Shop
                </a>
                <a href="{{ route('superadmin.settings') }}" class="sidebar-link {{ request()->routeIs('superadmin.settings*') ? 'active' : '' }}">
                    <i class="bi bi-sliders"></i> Pengaturan Klinik
                </a>
                <a href="{{ route('superadmin.logs') }}" class="sidebar-link {{ request()->routeIs('superadmin.logs*') ? 'active' : '' }}">
                    <i class="bi bi-journal-text"></i> Log Aktivitas
                </a>
                <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> Profil &amp; Kata Sandi
                </a>
            @endif

            <hr class="my-3">
            <a href="{{ route('notifications.index') }}" class="sidebar-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="bi bi-bell-fill"></i> Notifikasi
                @if($unreadNotifs > 0)
                    <span class="badge bg-danger ms-auto">{{ $unreadNotifs }}</span>
                @endif
            </a>
            <a href="{{ route('home') }}" class="sidebar-link">
                <i class="bi bi-globe"></i> Website Utama
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link text-danger w-100 border-0 bg-transparent text-start">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="top-navbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-light border d-lg-none" id="sidebarToggleBtn">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="d-flex align-items-center gap-2">
                    @if($user->avatar)
                        <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}" class="rounded-circle object-fit-cover border" style="width: 32px; height: 32px;">
                    @endif
                    <span class="text-muted small">Halo,</span>
                    <span class="fw-bold">{{ $user->name }}</span>
                    <span class="badge ms-1 {{ $role === 'super_admin' ? 'bg-danger' : ($role === 'admin' ? 'bg-warning text-dark' : ($role === 'doctor' ? 'bg-success' : 'bg-primary')) }}">
                        {{ $role === 'super_admin' ? 'OWNER' : strtoupper(str_replace('_', ' ', $role)) }}
                    </span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-light border position-relative">
                    <i class="bi bi-bell"></i>
                    @if($unreadNotifs > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unreadNotifs }}</span>
                    @endif
                </a>
            </div>
        </header>

        <div class="px-4 pt-3">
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
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="fw-bold mb-1">Periksa kembali isian Anda:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        <main class="content-area">
            @yield('content')
        </main>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .flatpickr-calendar {
            border-radius: 14px;
            border: 1px solid #d1e7dd;
            box-shadow: 0 12px 28px rgba(15, 76, 58, 0.12);
        }
        .flatpickr-day.selected,
        .flatpickr-day.selected:hover {
            background: #0F4C3A;
            border-color: #0F4C3A;
        }
        .flatpickr-day.today {
            border-color: #10B981;
        }
        .flatpickr-day:hover {
            background: #E6F7F2;
            border-color: #E6F7F2;
        }
        .hp-picker-wrap {
            position: relative;
        }
        .hp-picker-wrap .hp-picker-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #0F4C3A;
            pointer-events: none;
        }
        .hp-picker-wrap input.form-control {
            padding-right: 2.2rem;
            background-color: #fff;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script>
        document.getElementById('sidebarToggleBtn')?.addEventListener('click', function () {
            document.getElementById('dashboardSidebar').classList.toggle('show');
        });

        document.addEventListener('DOMContentLoaded', function () {
            if (typeof flatpickr === 'undefined') return;

            function wrapWithIcon(el, iconClass) {
                if (!el || el.parentElement?.classList.contains('hp-picker-wrap')) return;
                const wrap = document.createElement('div');
                wrap.className = 'hp-picker-wrap';
                el.parentNode.insertBefore(wrap, el);
                wrap.appendChild(el);
                const icon = document.createElement('i');
                icon.className = `bi ${iconClass} hp-picker-icon`;
                wrap.appendChild(icon);
            }

            document.querySelectorAll('input[type="date"]').forEach(function (input) {
                if (input.dataset.fpInitialized) return;
                input.dataset.fpInitialized = '1';

                const fp = flatpickr(input, {
                    locale: 'id',
                    dateFormat: 'Y-m-d',
                    altInput: true,
                    altFormat: 'l, j F Y',
                    altInputClass: input.className,
                    minDate: input.getAttribute('min') || null,
                    maxDate: input.getAttribute('max') || null,
                    defaultDate: input.value || null,
                    allowInput: false,
                    onChange: function () {
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
                wrapWithIcon(fp.altInput, 'bi-calendar3');
            });

            document.querySelectorAll('input[type="time"]').forEach(function (input) {
                if (input.dataset.fpInitialized) return;
                input.dataset.fpInitialized = '1';

                flatpickr(input, {
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: 'H:i',
                    time_24hr: true,
                    minTime: input.getAttribute('min') || '08:00',
                    maxTime: input.getAttribute('max') || '20:00',
                    defaultDate: input.value || '09:00',
                    allowInput: true,
                    onChange: function () {
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
                wrapWithIcon(input, 'bi-clock');
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
