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

    <div class="row g-3 mb-5 hp-mobile-shelf hp-shelf-compact">
        <div class="col-md-3 col-6">
            <div class="card-hp p-2 text-center h-100">
                <div class="rounded-3 overflow-hidden mb-2" style="aspect-ratio: 4 / 3;">
                    <img src="{{ asset('images/facilities/vet-practice.jpg') }}" alt="Ruang Periksa Dokter Hewan" class="w-100 h-100 d-block" style="object-fit: cover; object-position: center center;">
                </div>
                <div class="small fw-bold">Ruang Periksa Dokter Hewan</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card-hp p-2 text-center h-100">
                <div class="rounded-3 overflow-hidden mb-2" style="aspect-ratio: 4 / 3;">
                    <img src="{{ asset('images/facilities/grooming-area.jpg') }}" alt="Grooming Higienis &amp; Styling" class="w-100 h-100 d-block" style="object-fit: cover; object-position: center center;">
                </div>
                <div class="small fw-bold">Grooming Higienis &amp; Styling</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card-hp p-2 text-center h-100">
                <div class="rounded-3 overflow-hidden mb-2" style="aspect-ratio: 4 / 3;">
                    <img src="{{ asset('images/facilities/hotel-standard.jpg') }}" alt="Standard Room Terang &amp; Nyaman" class="w-100 h-100 d-block" style="object-fit: cover; object-position: center center;">
                </div>
                <div class="small fw-bold">Standard Room Terang &amp; Nyaman</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card-hp p-2 text-center h-100">
                <div class="rounded-3 overflow-hidden mb-2" style="aspect-ratio: 4 / 3;">
                    <img src="{{ asset('images/facilities/hotel-deluxe.jpg') }}" alt="Deluxe Room Ber-AC &amp; CCTV" class="w-100 h-100 d-block" style="object-fit: cover; object-position: center center;">
                </div>
                <div class="small fw-bold">Deluxe Room Ber-AC &amp; CCTV</div>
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
