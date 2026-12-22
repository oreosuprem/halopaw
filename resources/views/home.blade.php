@extends('layouts.app')

@section('title', 'HALOPAW – Healthy Pets, Happy Paws')

@section('head')
<link rel="preload" as="image" href="{{ asset('images/hero-clinic.jpg') }}?v={{ filemtime(public_path('images/hero-clinic.jpg')) }}" fetchpriority="high">
<style>
    @media (max-width: 767.98px) {
        .hp-mini-card-title {
            font-size: 0.76rem !important;
            line-height: 1.25;
        }
        .hp-mini-badge {
            font-size: 0.65rem !important;
        }
        #serviceFilterTabs {
            flex-wrap: wrap !important;
            gap: 0.35rem !important;
        }
        #serviceFilterTabs .service-tab {
            font-size: 0.72rem !important;
            padding: 0.28rem 0.65rem !important;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section (Modern Clean Healthcare with HALOPAW Emerald & Mint) -->
<section class="py-4 py-lg-5" style="background: radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.14) 0%, rgba(16, 185, 129, 0) 45%), linear-gradient(135deg, #E8F7F2 0%, #F7FAF9 60%, #FFFFFF 100%); border-bottom: 1px solid #E5ECE9;">
    <div class="container py-lg-2">
        <div class="row align-items-center g-4 mb-4">
            <div class="col-lg-7">
                <div class="hp-eyebrow mb-3">
                    <i class="bi bi-patch-check-fill text-success"></i>
                    <span>Klinik Hewan, Grooming, Pet Hotel &amp; Pet Shop</span>
                </div>
                <h1 class="hp-hero-title fw-bold mb-2 mb-lg-3">
                    Solusi Kesehatan &amp; Perawatan Hewan Terlengkap
                </h1>
                <p class="text-secondary mb-3 mb-lg-4 small fs-lg-6" style="max-width: 600px; line-height: 1.65;">
                    Chat dokter hewan ber-SIP, pesan pemeriksaan klinik, vaksinasi, grooming, pet hotel, homecare, hingga belanja kebutuhan anabul di Pet Shop.
                </p>

                <!-- Unified Search Bar -->
                <form action="{{ route('shop.index') }}" method="GET" class="hp-search-box d-flex align-items-center gap-2 mb-3 shadow-sm" style="max-width: 620px;">
                    <i class="bi bi-search text-success ms-2 fs-5"></i>
                    <input type="text" name="cari" class="form-control border-0 shadow-none bg-transparent" placeholder="Cari obat, vitamin, atau pakan...">
                    <button type="submit" class="btn btn-hp-primary px-3 px-sm-4 text-nowrap" style="min-height: 44px;">Cari</button>
                </form>

                <div class="hp-pill-scroll align-items-center small">
                    <span class="text-muted fw-medium">Populer:</span>
                    <a href="{{ route('shop.index', ['kategori' => 'obat-vitamin']) }}" class="badge rounded-pill bg-white border text-decoration-none text-dark px-3 py-2 shadow-xs">Obat &amp; Vitamin</a>
                    <a href="{{ route('customer.appointments.create', ['kategori' => 'vaksinasi']) }}" class="badge rounded-pill bg-white border text-decoration-none text-dark px-3 py-2 shadow-xs">Vaksinasi</a>
                    <a href="{{ route('customer.grooming.create') }}" class="badge rounded-pill bg-white border text-decoration-none text-dark px-3 py-2 shadow-xs">Grooming</a>
                    <a href="{{ route('customer.hotel.create') }}" class="badge rounded-pill bg-white border text-decoration-none text-dark px-3 py-2 shadow-xs">Pet Hotel</a>
                </div>
            </div>

            <div class="col-lg-5 d-none d-md-block">
                <div class="card border-0 p-3 bg-white" style="border-radius: 22px; box-shadow: 0 18px 40px rgba(15, 76, 58, 0.08); border: 1px solid #E5ECE9 !important;">
                    <div class="position-relative overflow-hidden rounded-4 mb-3">
                        <img src="{{ asset('images/hero-clinic.jpg') }}?v={{ filemtime(public_path('images/hero-clinic.jpg')) }}" alt="Dokter Hewan HALOPAW Memeriksa Kucing dan Anjing" class="img-fluid w-100 d-block" fetchpriority="high" decoding="async" style="height: 225px; object-fit: cover; object-position: center 20%;">
                        <span class="position-absolute top-0 start-0 m-3 badge rounded-pill bg-white text-dark shadow-sm px-3 py-2 d-inline-flex align-items-center gap-2">
                            <span class="rounded-circle bg-success d-inline-block" style="width: 8px; height: 8px;"></span>
                            <span class="fw-semibold" style="font-size: 0.74rem; color: #0F4C3A;">Buka 08:00 – 20:00 WIB</span>
                        </span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-2 px-1">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ asset('images/doctors/dr-aero.jpg') }}" alt="drh. Aero" class="rounded-circle border border-success-subtle" style="width: 40px; height: 40px; object-fit: cover; object-position: top center;">
                            <div>
                                <div class="fw-bold small" style="color: #0F4C3A;">drh. Aero &amp; Tim</div>
                                <div class="text-muted" style="font-size: 0.74rem;">Siap konsultasi &amp; tindakan medis</div>
                            </div>
                        </div>
                        <a href="{{ route('customer.consultations.create') }}" class="btn btn-sm btn-hp-mint rounded-pill px-3 py-2 text-nowrap">
                            Chat Dokter
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6 Quick-Access Service Tiles (Halodoc Signature 3x2 Mobile Grid) -->
        <div class="row g-2 g-md-3">
            <div class="col-4 col-lg-2">
                <a href="{{ route('customer.consultations.create') }}" class="hp-quick-tile">
                    <span class="hp-quick-tile-icon"><i class="bi bi-chat-dots-fill"></i></span>
                    <div class="fw-bold small mb-0 mb-md-1">Chat Dokter</div>
                    <span class="text-muted d-none d-md-inline" style="font-size: 0.74rem;">Konsultasi &amp; kirim foto</span>
                </a>
            </div>
            <div class="col-4 col-lg-2">
                <a href="{{ route('shop.index') }}" class="hp-quick-tile">
                    <span class="hp-quick-tile-icon"><i class="bi bi-bag-heart-fill"></i></span>
                    <div class="fw-bold small mb-0 mb-md-1">Pet Shop</div>
                    <span class="text-muted d-none d-md-inline" style="font-size: 0.74rem;">Obat, pakan &amp; vitamin</span>
                </a>
            </div>
            <div class="col-4 col-lg-2">
                <a href="{{ route('customer.appointments.create') }}" class="hp-quick-tile">
                    <span class="hp-quick-tile-icon"><i class="bi bi-calendar2-check-fill"></i></span>
                    <div class="fw-bold small mb-0 mb-md-1">Janji Klinik</div>
                    <span class="text-muted d-none d-md-inline" style="font-size: 0.74rem;">Periksa, vaksin &amp; steril</span>
                </a>
            </div>
            <div class="col-4 col-lg-2">
                <a href="{{ route('customer.homecares.create') }}" class="hp-quick-tile">
                    <span class="hp-quick-tile-icon"><i class="bi bi-house-heart-fill"></i></span>
                    <div class="fw-bold small mb-0 mb-md-1">Homecare</div>
                    <span class="text-muted d-none d-md-inline" style="font-size: 0.74rem;">Dokter datang ke rumah</span>
                </a>
            </div>
            <div class="col-4 col-lg-2">
                <a href="{{ route('customer.grooming.create') }}" class="hp-quick-tile">
                    <span class="hp-quick-tile-icon"><i class="bi bi-scissors"></i></span>
                    <div class="fw-bold small mb-0 mb-md-1">Grooming</div>
                    <span class="text-muted d-none d-md-inline" style="font-size: 0.74rem;">Mandi higienis &amp; kutu</span>
                </a>
            </div>
            <div class="col-4 col-lg-2">
                <a href="{{ route('customer.hotel.create') }}" class="hp-quick-tile">
                    <span class="hp-quick-tile-icon"><i class="bi bi-building-check"></i></span>
                    <div class="fw-bold small mb-0 mb-md-1">Pet Hotel</div>
                    <span class="text-muted d-none d-md-inline" style="font-size: 0.74rem;">Penitipan nyaman &amp; CCTV</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Trust Strip -->
<section class="py-4 border-bottom bg-white">
    <div class="container">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4" style="color: #0F4C3A;">4 Peran Dashboard</div>
                <div class="small text-muted">Pelanggan, Dokter, Admin, Owner</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4" style="color: #0F4C3A;">Dokter Ber-SIP</div>
                <div class="small text-muted">Praktik klinik, chat &amp; homecare</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4" style="color: #0F4C3A;">Rekam Medis</div>
                <div class="small text-muted">Catatan vaksin, steril &amp; scaling</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4" style="color: #0F4C3A;">Pet Shop Lengkap</div>
                <div class="small text-muted">Makanan, snack, vitamin &amp; obat</div>
            </div>
        </div>
    </div>
</section>

<!-- Hewan yang Kami Layani -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #0F4C3A;">Hewan Peliharaan yang Kami Tangani</h2>
            <p class="text-muted mb-0">Perawatan disesuaikan dengan ras, usia, dan kondisi medis masing-masing hewan.</p>
        </div>
        <div class="row g-2 g-md-4 justify-content-center">
            @foreach([
                ['img' => 'images/pet-cat.jpg', 'name' => 'Kucing', 'desc' => 'Persia, Scottish Fold, British Shorthair, Domestik, dan ras lainnya.'],
                ['img' => 'images/pet-dog.jpg', 'name' => 'Anjing', 'desc' => 'Golden Retriever, Toy Poodle, Pomeranian, Husky, hingga ras kecil & besar.'],
                ['img' => 'images/pet-rabbit.jpg', 'name' => 'Kelinci & Hewan Kecil', 'desc' => 'Perawatan gigi, pencernaan, dan nutrisi untuk kelinci, hamster, dan hewan kecil lainnya.'],
            ] as $petType)
                <div class="col-4">
                    <div class="card-hp hp-no-shadow p-2 p-md-3 h-100 text-center">
                        <div class="rounded-4 overflow-hidden mb-2 mb-md-3" style="aspect-ratio: 1 / 1; background-color: #E3F0EC;">
                            <img src="{{ asset($petType['img']) }}?v=20261222" alt="{{ $petType['name'] }}" loading="lazy" decoding="async" class="w-100 h-100 d-block" style="object-fit: cover; object-position: center 20%;">
                        </div>
                        <h5 class="fw-bold mb-0 mb-md-2 hp-mini-card-title" style="color: #0F4C3A;">{{ $petType['name'] }}</h5>
                        <p class="small text-muted mb-0 d-none d-md-block">{{ $petType['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Layanan Utama HALOPAW + Filter Tab + Simulasi Pet Hotel -->
<section class="py-5" style="background-color: #F3F8F6;">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h2 class="fw-bold mb-1" style="color: #0F4C3A;">Layanan Kesehatan &amp; Perawatan</h2>
                <p class="text-muted small mb-0">Filter kategori layanan di bawah atau buka halaman layanan lengkap.</p>
            </div>
            <a href="{{ route('services') }}" class="btn btn-sm btn-hp-outline rounded-pill px-3 py-1">Semua Layanan <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        <!-- Tab Filter Kategori -->
        <div class="hp-pill-scroll mb-3 mb-md-4" id="serviceFilterTabs">
            <button type="button" class="btn btn-sm rounded-pill btn-hp-primary service-tab active" data-filter="all">Semua</button>
            <button type="button" class="btn btn-sm rounded-pill btn-outline-secondary service-tab" data-filter="medis">Klinik &amp; Vaksin</button>
            <button type="button" class="btn btn-sm rounded-pill btn-outline-secondary service-tab" data-filter="grooming">Grooming</button>
            <button type="button" class="btn btn-sm rounded-pill btn-outline-secondary service-tab" data-filter="pet_hotel">Pet Hotel</button>
            <button type="button" class="btn btn-sm rounded-pill btn-outline-secondary service-tab" data-filter="homecare">Homecare</button>
        </div>

        <div class="row g-2 g-md-4" id="servicesGrid">
            @foreach($services as $svc)
                @php
                    $group = in_array($svc->category, ['pemeriksaan', 'vaksinasi', 'steril', 'scaling']) ? 'medis' : $svc->category;
                @endphp
                <div class="col-6 col-md-6 col-lg-4 service-card-item" data-group="{{ $group }}">
                    <div class="card-hp p-2 p-sm-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start gap-1 mb-2 mb-md-3">
                                <span class="brand-badge" style="width: 34px; height: 34px; font-size: 0.95rem;"><i class="bi {{ $svc->icon }}"></i></span>
                                <span class="badge text-bg-light border text-capitalize" style="font-size: 0.64rem;">{{ str_replace('_', ' ', $svc->category) }}</span>
                            </div>
                            <h5 class="fw-bold mb-1 mb-md-2 hp-mini-card-title">{{ $svc->name }}</h5>
                            <p class="small text-muted d-none d-md-block">{{ $svc->description }}</p>
                        </div>
                        <div class="pt-2 pt-md-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                            <span class="fw-bold text-success small fs-md-6">Rp{{ number_format($svc->price, 0, ',', '.') }}</span>
                            <a href="{{ route('services') }}" class="btn btn-sm btn-hp-primary py-1 px-2 px-md-3" style="font-size: 0.75rem;">Pesan</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Cara Kerja 3 Langkah -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #0F4C3A;">Cara Mudah Menggunakan HALOPAW</h2>
            <p class="text-muted mb-0">Semua riwayat booking, chat dokter, dan transaksi tercatat otomatis.</p>
        </div>
        <div class="row g-2 g-md-4">
            <div class="col-4">
                <div class="card-hp p-2 p-md-4 h-100 text-center text-md-start">
                    <span class="badge bg-success mb-2 mb-md-3 px-2 px-md-3 py-1 py-md-2 hp-mini-badge">Langkah 1</span>
                    <h5 class="fw-bold mb-0 mb-md-2 hp-mini-card-title">Daftar &amp; Lengkapi Profil Hewan</h5>
                    <p class="small text-muted mb-0 d-none d-md-block">Buat akun pelanggan dan simpan data kucing/anjing Anda termasuk berat badan dan catatan alergi.</p>
                </div>
            </div>
            <div class="col-4">
                <div class="card-hp p-2 p-md-4 h-100 text-center text-md-start">
                    <span class="badge bg-success mb-2 mb-md-3 px-2 px-md-3 py-1 py-md-2 hp-mini-badge">Langkah 2</span>
                    <h5 class="fw-bold mb-0 mb-md-2 hp-mini-card-title">Booking Layanan atau Chat Dokter</h5>
                    <p class="small text-muted mb-0 d-none d-md-block">Pilih janji temu klinik, vaksin/steril/scaling, grooming, pet hotel, homecare, atau chat dokter dengan foto.</p>
                </div>
            </div>
            <div class="col-4">
                <div class="card-hp p-2 p-md-4 h-100 text-center text-md-start">
                    <span class="badge bg-success mb-2 mb-md-3 px-2 px-md-3 py-1 py-md-2 hp-mini-badge">Langkah 3</span>
                    <h5 class="fw-bold mb-0 mb-md-2 hp-mini-card-title">Pantau Notifikasi &amp; Rekam Medis</h5>
                    <p class="small text-muted mb-0 d-none d-md-block">Terima notifikasi status booking secara langsung dan akses riwayat medis serta pesanan Pet Shop kapan saja.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tim Dokter Hewan -->
<section class="py-5" style="background-color: #F3F8F6;">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 mb-md-4 gap-2">
            <div>
                <h2 class="fw-bold mb-1" style="color: #0F4C3A;">Tim Dokter Hewan Kami</h2>
                <p class="text-muted small mb-0">Konsultasi online via chat atau buat janji pemeriksaan langsung bersama dokter pilihan Anda.</p>
            </div>
            <a href="{{ route('doctors') }}" class="btn btn-sm btn-hp-outline rounded-pill px-3 py-1">Lihat Jadwal Dokter</a>
        </div>
        <div class="row g-3 g-md-4 {{ $doctors->count() > 1 ? 'hp-mobile-shelf' : '' }}">
            @foreach($doctors as $doc)
                <div class="{{ $doctors->count() === 1 ? 'col-12 col-md-8 col-lg-5' : 'col-md-4' }}">
                    <div class="card-hp p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                @if($doc->avatar)
                                    <img src="{{ asset($doc->avatar) }}" alt="{{ $doc->name }}" loading="lazy" decoding="async" class="rounded-circle flex-shrink-0 border border-2 border-success-subtle bg-white" style="width: 72px; height: 72px; object-fit: contain; object-position: center center;">
                                @else
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0" style="width: 72px; height: 72px; background-color: #0F4C3A; font-size: 1.15rem;">
                                        {{ substr($doc->name, 0, 2) }}
                                    </div>
                                @endif
                                <div>
                                    <h5 class="fw-bold mb-1">{{ $doc->name }}</h5>
                                    <div class="small text-success fw-semibold lh-sm">{{ $doc->doctorProfile?->specialization }}</div>
                                </div>
                            </div>
                            <p class="small text-muted mb-3">{{ $doc->doctorProfile?->bio }}</p>
                            <div class="small text-secondary d-flex flex-column gap-1 mb-3">
                                <div><i class="bi bi-calendar3 me-2 text-success"></i>{{ $doc->doctorProfile?->schedule_days }} ({{ $doc->doctorProfile?->schedule_hours }})</div>
                                <div><i class="bi bi-award me-2 text-success"></i>Pengalaman {{ $doc->doctorProfile?->experience_years }} tahun</div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('customer.consultations.create') }}" class="btn btn-sm btn-hp-mint flex-fill py-2 text-nowrap">Chat Konsultasi</a>
                            <a href="{{ route('customer.appointments.create') }}" class="btn btn-sm btn-hp-outline flex-fill py-2 text-nowrap">Buat Janji</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Pet Shop & Promo -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 mb-md-4 gap-2">
            <div>
                <h2 class="fw-bold mb-1" style="color: #0F4C3A;">Produk Pilihan Pet Shop</h2>
                <p class="text-muted small mb-0">Makanan, snack, obat, vitamin, dan perlengkapan harian hewan.</p>
            </div>
            <a href="{{ route('shop.index') }}" class="btn btn-sm btn-hp-outline rounded-pill px-3 py-1">Buka Katalog <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-2 g-md-4 mb-5">
            @php
                $svgMap = [
                    'makanan-hewan' => 'images/prod-food.svg',
                    'snack-treats' => 'images/prod-snack.svg',
                    'obat-vitamin' => 'images/prod-med.svg',
                    'perlengkapan-hewan' => 'images/prod-gear.svg',
                ];
            @endphp
            @foreach($products as $product)
                @php $fallbackSvg = $svgMap[$product->category?->slug] ?? 'images/prod-food.svg'; @endphp
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-hp hp-no-shadow p-2 p-md-3 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="rounded-4 d-flex align-items-center justify-content-center mb-2 mb-md-3 overflow-hidden p-2" style="aspect-ratio: 1 / 1; background-color: #FFFFFF; border: 1px solid #EEF2F0;">
                                <img src="{{ asset($product->image ?: $fallbackSvg) }}?v=20261222" alt="{{ $product->name }}" loading="lazy" decoding="async" class="w-100 h-100 d-block" style="object-fit: contain;">
                            </div>
                            <span class="badge bg-light text-dark border mb-1" style="font-size: 0.64rem;">{{ $product->category?->name }}</span>
                            <h6 class="fw-bold mb-1 hp-mini-card-title">{{ $product->name }}</h6>
                            <p class="small text-muted mb-2 d-none d-md-block">{{ Str::limit($product->description, 60) }}</p>
                        </div>
                        <div>
                            <div class="fw-bold text-success small fs-md-6 mb-2">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                            <a href="{{ route('shop.show', $product->slug) }}" class="btn btn-sm btn-hp-primary w-100 py-1" style="font-size: 0.76rem;">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($promotions->isNotEmpty())
            <h3 class="fw-bold mb-3" style="color: #0F4C3A;">Promo &amp; Voucher Aktif</h3>
            <div class="row g-2 g-md-4">
                @foreach($promotions as $promo)
                    <div class="col-6 col-md-4">
                        <div class="card-hp p-2 p-sm-3 p-md-4 h-100 d-flex flex-column justify-content-between" style="background: #F8FAFC;">
                            <div>
                                <span class="badge bg-success mb-2 hp-mini-badge">{{ $promo->badge_text }}</span>
                                <h5 class="fw-bold mb-1 mb-md-2 hp-mini-card-title">{{ $promo->title }}</h5>
                                <p class="small text-muted d-none d-md-block">{{ $promo->description }}</p>
                            </div>
                            <div class="pt-2 pt-md-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 small">
                                <span style="font-size: 0.74rem;">Kode: <strong class="text-dark">{{ $promo->code }}</strong></span>
                                <button type="button" class="btn btn-sm btn-outline-success py-1 px-2 text-nowrap copy-promo-btn" data-code="{{ $promo->code }}" style="font-size: 0.72rem;">
                                    <i class="bi bi-clipboard me-1"></i>Salin
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@if(($articles ?? collect())->isNotEmpty())
<section class="py-5 border-top bg-white">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 mb-md-4 gap-2">
            <div>
                <h2 class="fw-bold mb-1" style="color: #0F4C3A;">Baca Artikel Kesehatan Hewan</h2>
                <p class="text-muted small mb-0">Panduan perawatan kucing, anjing, dan kelinci langsung dari dokter HALOPAW.</p>
            </div>
            <a href="{{ route('articles.index') }}" class="btn btn-sm btn-hp-outline rounded-pill px-3 py-1">Semua Artikel <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-2 g-md-4">
            @foreach($articles as $art)
                <div class="col-6 col-md-4">
                    <div class="card-hp p-2 p-sm-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex flex-wrap gap-1 mb-2">
                                <span class="badge bg-success-subtle text-success hp-mini-badge">{{ $art->category }}</span>
                                @if($art->target_species)
                                    <span class="badge bg-info-subtle text-info hp-mini-badge d-none d-sm-inline-block">{{ $art->target_species }}</span>
                                @endif
                            </div>
                            <h5 class="fw-bold mb-1 mb-md-2 hp-mini-card-title">
                                <a href="{{ route('articles.show', $art->slug) }}" class="text-decoration-none text-dark">{{ $art->title }}</a>
                            </h5>
                            <p class="small text-muted mb-0 d-none d-md-block">{{ Str::limit($art->summary, 110) }}</p>
                        </div>
                        <div class="pt-2 pt-md-3 mt-2 mt-md-3 border-top d-flex justify-content-between align-items-center gap-1" style="font-size: 0.74rem;">
                            <span class="text-muted text-truncate">{{ $art->author?->name ?? 'Tim Dokter' }}</span>
                            <a href="{{ route('articles.show', $art->slug) }}" class="fw-bold text-success text-decoration-none text-nowrap">Baca <i class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Testimoni & Peta Klinik -->
<section class="py-5" style="background-color: #F3F8F6;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3" style="color: #0F4C3A;">Pengalaman Pemilik Hewan</h2>
                <div class="d-flex flex-column gap-3">
                    <div class="card-hp p-4">
                        <div class="text-warning small mb-2">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                        </div>
                        <p class="small text-secondary mb-2">"Chat dokter sangat membantu saat Milo tiba-tiba sering menggaruk telinga. Kirim foto langsung direspon dokter dan catatan medisnya tersimpan otomatis."</p>
                        <div class="small fw-bold text-dark">Olivia Rodrigo – Pemilik Milo (Scottish Fold)</div>
                    </div>
                    <div class="card-hp p-4">
                        <div class="text-warning small mb-2">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                        </div>
                        <p class="small text-secondary mb-2">"Layanan homecare dan Pet Hotel sangat memudahkan saat harus dinas luar kota. Jadwal vaksinasi dan riwayat belanja pakan juga rapi di satu dashboard."</p>
                        <div class="small fw-bold text-dark">Mckenna Grace – Pemilik Coco (Persia Medium)</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3" style="color: #0F4C3A;">Lokasi Klinik HALOPAW</h2>
                <div class="card-hp p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="ratio ratio-16x9 rounded-4 overflow-hidden border position-relative mb-3 bg-light">
                        <iframe
                            src="https://maps.google.com/maps?q=-6.3799616,106.8310735&amp;z=16&amp;hl=id&amp;output=embed"
                            style="border:0;"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Peta Lokasi Klinik HALOPAW">
                        </iframe>
                        <span class="position-absolute top-0 start-0 m-3 badge rounded-pill bg-white text-dark shadow-sm border px-3 py-2 d-inline-flex align-items-center gap-2" style="width: auto; height: auto; pointer-events: none;">
                            <span class="rounded-circle bg-success d-inline-block" style="width: 8px; height: 8px;"></span>
                            <span class="fw-semibold" style="font-size: 0.74rem; color: #0F4C3A;">Buka Setiap Hari &bull; 08:00–20:00 WIB</span>
                        </span>
                    </div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-1">
                        <div class="d-flex align-items-start gap-2" style="max-width: 360px;">
                            <span class="rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background-color: #E6F7F2; color: #0F4C3A;">
                                <i class="bi bi-geo-alt-fill"></i>
                            </span>
                            <div>
                                <div class="fw-bold small" style="color: #0F4C3A;">Klinik Utama HALOPAW Depok</div>
                                <div class="text-muted" style="font-size: 0.8rem;">Jl. Margonda No. 262, Kemiri Muka, Kec. Beji, Kota Depok, Jawa Barat 16432</div>
                            </div>
                        </div>
                        <a href="https://maps.app.goo.gl/LQXZV7inJJWzVEWS8" target="_blank" rel="noopener" class="btn btn-sm btn-hp-primary rounded-pill px-3 py-2 text-nowrap">
                            <i class="bi bi-compass me-1"></i>Petunjuk Arah
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Accordion -->
<section class="py-5">
    <div class="container" style="max-width: 820px;">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #0F4C3A;">Pertanyaan yang Sering Diajukan</h2>
        </div>
        <div class="accordion" id="faqHalopaw">
            <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        Bagaimana cara booking pemeriksaan, vaksinasi, steril, atau scaling?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqHalopaw">
                    <div class="accordion-body small text-muted">
                        Masuk ke akun pelanggan, tambahkan data hewan peliharaan Anda, lalu buka menu <strong>Klinik &amp; Vaksin/Steril</strong> untuk memilih dokter, layanan, tanggal, dan jam kunjungan.
                    </div>
                </div>
            </div>
            <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                        Apakah bisa konsultasi online dengan dokter hewan dan mengirim foto?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqHalopaw">
                    <div class="accordion-body small text-muted">
                        Ya. Melalui fitur <strong>Chat Dokter</strong>, Anda dapat mengirim keluhan beserta foto kondisi hewan. Setelah sesi selesai, dokter akan mencatat ringkasan diagnosis langsung ke rekam medis hewan Anda.
                    </div>
                </div>
            </div>
            <div class="accordion-item border rounded-3 overflow-hidden">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                        Apa perbedaan layanan Homecare dan Pet Hotel?
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqHalopaw">
                    <div class="accordion-body small text-muted">
                        <strong>Homecare</strong> menghadirkan dokter atau tim grooming langsung ke alamat rumah Anda, sedangkan <strong>Pet Hotel</strong> adalah layanan penitipan menginap di klinik dengan pilihan kamar Standard Room dan Deluxe Room.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    // Service category tabs
    document.querySelectorAll('.service-tab').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.service-tab').forEach(b => {
                b.classList.remove('btn-hp-primary', 'active');
                b.classList.add('btn-outline-secondary');
            });
            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-hp-primary', 'active');

            const filter = this.dataset.filter;
            document.querySelectorAll('.service-card-item').forEach(card => {
                card.style.display = (filter === 'all' || card.dataset.group === filter) ? '' : 'none';
            });
        });
    });

    // One-click promo code copy
    document.querySelectorAll('.copy-promo-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const code = this.dataset.code;
            if (navigator.clipboard) {
                navigator.clipboard.writeText(code);
            }
            const original = this.innerHTML;
            this.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin!';
            this.classList.replace('btn-outline-success', 'btn-success');
            setTimeout(() => {
                this.innerHTML = original;
                this.classList.replace('btn-success', 'btn-outline-success');
            }, 1800);
        });
    });
</script>
@endsection
