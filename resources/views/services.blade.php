@extends('layouts.app')

@section('title', 'Layanan Klinik & Pet Care – HALOPAW')

@section('content')
<div class="hp-page-header">
    <div class="container">
        <div class="hp-eyebrow mb-2"><i class="bi bi-heart-pulse-fill text-success"></i><span>Layanan Terpadu</span></div>
        <h1 class="fw-bold mb-1" style="color: #0F4C3A;">Daftar Layanan HALOPAW</h1>
        <p class="text-muted mb-0">Pilih layanan kesehatan, perawatan grooming, penitipan Pet Hotel, atau kunjungan homecare ke rumah Anda.</p>
    </div>
</div>
<div class="container py-4">

    <div class="row g-2 g-md-3 mb-4 mb-md-5">
        @foreach([
            ['href' => '#cat-pemeriksaan', 'icon' => 'bi-heart-pulse-fill', 'title' => 'Medis & Vaksin', 'sub' => 'Periksa, vaksin, steril & scaling'],
            ['href' => '#cat-grooming', 'icon' => 'bi-scissors', 'title' => 'Grooming Higienis', 'sub' => 'Mandi hangat, styling & anti-kutu'],
            ['href' => '#cat-pet_hotel', 'icon' => 'bi-building-check', 'title' => 'Pet Hotel', 'sub' => 'Standard Room & Deluxe AC CCTV'],
            ['href' => '#cat-homecare', 'icon' => 'bi-house-heart-fill', 'title' => 'Homecare', 'sub' => 'Dokter & tim datang ke rumah'],
        ] as $navCard)
            <div class="col-6 col-md-3">
                <a href="{{ $navCard['href'] }}" class="card-hp p-3 h-100 d-flex align-items-start gap-3 text-decoration-none">
                    <span class="brand-badge flex-shrink-0" style="width: 40px; height: 40px; font-size: 1.05rem;">
                        <i class="bi {{ $navCard['icon'] }}"></i>
                    </span>
                    <div>
                        <div class="fw-bold small mb-1" style="color: #0F4C3A;">{{ $navCard['title'] }}</div>
                        <div class="text-muted" style="font-size: 0.74rem; line-height: 1.35;">{{ $navCard['sub'] }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    @php
        $categoryLabels = [
            'pemeriksaan' => ['title' => 'Praktik Dokter Hewan', 'route' => route('customer.appointments.create', ['kategori' => 'pemeriksaan'])],
            'vaksinasi' => ['title' => 'Vaksinasi Resmi', 'route' => route('customer.appointments.create', ['kategori' => 'vaksinasi'])],
            'steril' => ['title' => 'Layanan Sterilisasi', 'route' => route('customer.appointments.create', ['kategori' => 'steril'])],
            'scaling' => ['title' => 'Scaling & Perawatan Gigi', 'route' => route('customer.appointments.create', ['kategori' => 'scaling'])],
            'grooming' => ['title' => 'Paket Grooming', 'route' => route('customer.grooming.create')],
            'pet_hotel' => ['title' => 'Pet Hotel & Penitipan', 'route' => route('customer.hotel.create')],
            'homecare' => ['title' => 'Layanan Homecare ke Rumah', 'route' => route('customer.homecares.create')],
        ];
    @endphp

    @foreach($services as $cat => $items)
        <div class="mb-5" id="cat-{{ $cat }}">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <h4 class="fw-bold mb-0" style="color: #0F4C3A;">{{ $categoryLabels[$cat]['title'] ?? ucfirst($cat) }}</h4>
                <a href="{{ $categoryLabels[$cat]['route'] ?? route('customer.appointments.create') }}" class="btn btn-sm btn-hp-mint">
                    Booking Sekarang <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="row g-4">
                @foreach($items as $svc)
                    <div class="col-md-6 col-lg-4">
                        <div class="card-hp p-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <span class="brand-badge"><i class="bi {{ $svc->icon }}"></i></span>
                                    <h5 class="fw-bold mb-0">{{ $svc->name }}</h5>
                                </div>
                                <p class="small text-muted">{{ $svc->description }}</p>
                            </div>
                            <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-success fs-5">Rp{{ number_format($svc->price, 0, ',', '.') }}</span>
                                <span class="small text-muted"><i class="bi bi-clock me-1"></i>{{ $svc->duration_minutes >= 1440 ? 'Per Malam' : $svc->duration_minutes . ' mnt' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endsection
