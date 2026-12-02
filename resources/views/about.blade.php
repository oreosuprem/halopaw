@extends('layouts.app')

@section('title', 'Tentang Klinik – HALOPAW')

@section('content')
<div class="container py-5">
    <div class="row g-5 align-items-center mb-5">
        <div class="col-lg-6">
            <h1 class="fw-bold mb-3" style="color: #0F4C3A;">{{ $settings['name'] }}</h1>
            <p class="lead text-muted">Healthy Pets, Happy Paws — komitmen kami adalah menyediakan layanan kesehatan, grooming, penitipan, dan kebutuhan hewan peliharaan secara transparan dan terintegrasi.</p>
            <p class="text-secondary">Melalui satu akun HALOPAW, pemilik hewan dapat menyimpan data rekam medis dan jadwal vaksinasi, berkonsultasi langsung dengan dokter hewan via chat disertai foto, memesan kunjungan homecare, hingga memantau pesanan pet shop secara real-time.</p>
        </div>
        <div class="col-lg-6">
            <div class="card-hp p-4" style="background-color: #E6F7F2;">
                <h5 class="fw-bold mb-3" style="color: #0F4C3A;">Informasi Kontak &amp; Lokasi</h5>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                    <li><i class="bi bi-geo-alt-fill text-success me-2"></i><strong>Alamat:</strong> {{ $settings['address'] }}</li>
                    <li><i class="bi bi-telephone-fill text-success me-2"></i><strong>Telepon:</strong> {{ $settings['phone'] }}</li>
                    <li><i class="bi bi-envelope-fill text-success me-2"></i><strong>Email:</strong> {{ $settings['email'] }}</li>
                    <li><i class="bi bi-clock-fill text-success me-2"></i><strong>Jam Buka:</strong> {{ $settings['hours'] }}</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="card-hp p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h5 class="fw-bold mb-0" style="color: #0F4C3A;">Peta Lokasi Klinik</h5>
            <a href="https://maps.app.goo.gl/LQXZV7inJJWzVEWS8" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success">
                <i class="bi bi-map me-1"></i>Buka di Google Maps
            </a>
        </div>
        <div class="ratio ratio-21x9 rounded-3 overflow-hidden">
            <iframe
                src="https://www.openstreetmap.org/export/embed.html?bbox=106.827%2C-6.384%2C106.835%2C-6.376&amp;layer=mapnik&amp;marker=-6.3799616%2C106.8310735"
                style="border:0;"
                loading="lazy"
                title="Peta Lokasi Klinik HALOPAW">
            </iframe>
        </div>
    </div>
</div>
@endsection
