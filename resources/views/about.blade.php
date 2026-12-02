@extends('layouts.app')

@section('title', 'Tentang Klinik – HALOPAW')

@section('styles')
<style>
    .about-contact-card {
        background: linear-gradient(155deg, #0F4C3A 0%, #0a3629 100%);
        color: #FFFFFF;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
    }
    .about-contact-card::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        right: -70px;
        top: -70px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, rgba(16, 185, 129, 0) 70%);
        pointer-events: none;
    }
    .about-contact-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.12);
        color: #6EE7B7;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1rem;
    }
    .about-pillar-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background-color: #E6F7F2;
        color: #0F4C3A;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.1rem;
    }
</style>
@endsection

@section('content')
<div class="hp-page-header">
    <div class="container">
        <div class="hp-eyebrow mb-2"><i class="bi bi-hospital-fill text-success"></i><span>Tentang Klinik</span></div>
        <div class="row align-items-end g-3">
            <div class="col-lg-8">
                <h1 class="fw-bold mb-2" style="color: #0F4C3A;">{{ $settings['name'] }}</h1>
                <p class="text-muted mb-0" style="max-width: 640px;">
                    Healthy Pets, Happy Paws — komitmen kami adalah menyediakan layanan kesehatan, grooming, penitipan, dan kebutuhan hewan peliharaan secara transparan dan terintegrasi.
                </p>
            </div>
            <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="{{ route('services') }}" class="btn btn-hp-primary px-3 py-2">Lihat Layanan</a>
                <a href="{{ route('doctors') }}" class="btn btn-hp-outline px-3 py-2">Profil Dokter</a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4 py-lg-5">
    <div class="row g-4 align-items-stretch">
        <div class="col-lg-7">
            <div class="card-hp p-4 p-lg-5 h-100 d-flex flex-column justify-content-between">
                <div>
                    <span class="badge bg-success-subtle text-success mb-2 px-3 py-2 rounded-pill">Satu Akun Terintegrasi</span>
                    <h4 class="fw-bold mb-2" style="color: #0F4C3A;">Perawatan Menyeluruh dalam Satu Platform</h4>
                    <p class="text-secondary mb-4">
                        Melalui satu akun HALOPAW, pemilik hewan dapat menyimpan data rekam medis dan jadwal vaksinasi, berkonsultasi langsung dengan dokter hewan via chat disertai foto, memesan kunjungan homecare, hingga memantau pesanan pet shop secara real-time.
                    </p>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <span class="about-pillar-icon"><i class="bi bi-file-earmark-medical"></i></span>
                            <div>
                                <div class="fw-bold small" style="color: #0F4C3A;">Rekam Medis &amp; Vaksin</div>
                                <div class="text-muted small">Riwayat pemeriksaan dan pengingat jadwal vaksin tersimpan rapi.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <span class="about-pillar-icon"><i class="bi bi-chat-dots"></i></span>
                            <div>
                                <div class="fw-bold small" style="color: #0F4C3A;">Konsultasi Chat + Foto</div>
                                <div class="text-muted small">Tanya langsung ke dokter hewan tanpa antre di klinik.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <span class="about-pillar-icon"><i class="bi bi-house-heart"></i></span>
                            <div>
                                <div class="fw-bold small" style="color: #0F4C3A;">Klinik, Hotel &amp; Homecare</div>
                                <div class="text-muted small">Booking layanan klinik, grooming, penitipan, atau kunjungan rumah.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <span class="about-pillar-icon"><i class="bi bi-bag-check"></i></span>
                            <div>
                                <div class="fw-bold small" style="color: #0F4C3A;">Pet Shop Real-Time</div>
                                <div class="text-muted small">Pesan pakan, vitamin, dan perlengkapan dengan pelacakan status.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="about-contact-card p-4 p-lg-5 h-100 d-flex flex-column justify-content-between shadow-sm">
                <div>
                    <div class="small text-uppercase fw-bold mb-1" style="color: #6EE7B7; letter-spacing: 0.06em;">Kontak &amp; Kunjungan</div>
                    <h4 class="fw-bold mb-4 text-white">Informasi Kontak &amp; Lokasi</h4>

                    <div class="d-flex flex-column gap-3 mb-4">
                        <div class="d-flex align-items-start gap-3">
                            <span class="about-contact-icon"><i class="bi bi-geo-alt-fill"></i></span>
                            <div>
                                <div class="small text-white-50">Alamat Klinik</div>
                                <div class="small fw-medium text-white">{{ $settings['address'] }}</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="about-contact-icon"><i class="bi bi-telephone-fill"></i></span>
                            <div>
                                <div class="small text-white-50">Telepon / WhatsApp</div>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['phone']) }}" class="small fw-semibold text-white text-decoration-none">{{ $settings['phone'] }}</a>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="about-contact-icon"><i class="bi bi-envelope-fill"></i></span>
                            <div>
                                <div class="small text-white-50">Email</div>
                                <a href="mailto:{{ $settings['email'] }}" class="small fw-semibold text-white text-decoration-none">{{ $settings['email'] }}</a>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="about-contact-icon"><i class="bi bi-clock-fill"></i></span>
                            <div>
                                <div class="small text-white-50">Jam Buka</div>
                                <div class="small fw-medium text-white">{{ $settings['hours'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="https://maps.app.goo.gl/LQXZV7inJJWzVEWS8" target="_blank" rel="noopener" class="btn btn-hp-mint w-100 py-2">
                    <i class="bi bi-geo-alt me-1"></i>Petunjuk Arah Google Maps
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
