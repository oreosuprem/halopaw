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
        <div class="col-6 col-md-3">
            <div class="card-hp p-2 text-center h-100">
                <div class="rounded-3 overflow-hidden mb-2" style="aspect-ratio: 4 / 3;">
                    <img src="{{ asset('images/facilities/vet-practice.jpg') }}" alt="Ruang Periksa Dokter Hewan" class="w-100 h-100 d-block" style="object-fit: cover; object-position: center center;">
                </div>
                <div class="fw-bold" style="font-size: 0.78rem;">Ruang Periksa Dokter Hewan</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-hp p-2 text-center h-100">
                <div class="rounded-3 overflow-hidden mb-2" style="aspect-ratio: 4 / 3;">
                    <img src="{{ asset('images/facilities/grooming-area.jpg') }}" alt="Grooming Higienis &amp; Styling" class="w-100 h-100 d-block" style="object-fit: cover; object-position: center center;">
                </div>
                <div class="fw-bold" style="font-size: 0.78rem;">Grooming Higienis &amp; Styling</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-hp p-2 text-center h-100">
                <div class="rounded-3 overflow-hidden mb-2" style="aspect-ratio: 4 / 3;">
                    <img src="{{ asset('images/facilities/hotel-standard.jpg') }}" alt="Standard Room Terang &amp; Nyaman" class="w-100 h-100 d-block" style="object-fit: cover; object-position: center center;">
                </div>
                <div class="fw-bold" style="font-size: 0.78rem;">Standard Room Terang &amp; Nyaman</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-hp p-2 text-center h-100">
                <div class="rounded-3 overflow-hidden mb-2" style="aspect-ratio: 4 / 3;">
                    <img src="{{ asset('images/facilities/hotel-deluxe.jpg') }}" alt="Deluxe Room Ber-AC &amp; CCTV" class="w-100 h-100 d-block" style="object-fit: cover; object-position: center center;">
                </div>
                <div class="fw-bold" style="font-size: 0.78rem;">Deluxe Room Ber-AC &amp; CCTV</div>
            </div>
        </div>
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
        <div class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
                <h4 class="fw-bold mb-0" style="color: #0F4C3A;">{{ $categoryLabels[$cat]['title'] ?? ucfirst($cat) }}</h4>
                <a href="{{ $categoryLabels[$cat]['route'] ?? route('customer.appointments.create') }}" class="btn btn-sm btn-hp-mint rounded-pill px-3">
                    Booking Sekarang <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="row g-2 g-md-4">
                @foreach($items as $svc)
                    <div class="col-6 col-md-6 col-lg-4">
                        <div class="card-hp p-2 p-sm-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-2 gap-md-3 mb-2 mb-md-3">
                                    <span class="brand-badge flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.95rem;"><i class="bi {{ $svc->icon }}"></i></span>
                                    <h5 class="fw-bold mb-0" style="color: #0F4C3A; font-size: 0.85rem;">{{ $svc->name }}</h5>
                                </div>
                                <p class="small text-muted mb-2 mb-md-3 d-none d-md-block">{{ $svc->description }}</p>
                            </div>
                            <div class="pt-2 pt-md-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-1">
                                <span class="fw-bold text-success" style="font-size: 0.88rem;">Rp{{ number_format($svc->price, 0, ',', '.') }}</span>
                                <span class="badge rounded-pill bg-success-subtle text-success px-2 px-md-3 py-1 fw-semibold" style="font-size: 0.68rem;"><i class="bi bi-clock me-1"></i>{{ $svc->duration_minutes >= 1440 ? 'Per Malam' : $svc->duration_minutes . ' mnt' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endsection
