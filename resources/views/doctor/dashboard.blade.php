@extends('layouts.dashboard')

@section('title', 'Panel Praktik Dokter Hewan')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1" style="color: #0F4C3A;">Panel Praktik Dokter Hewan</h3>
    <p class="text-muted small mb-0">Kelola antrean chat konsultasi, jadwal pemeriksaan, kunjungan homecare, dan rekam medis pasien.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card-halopaw p-3">
            <div class="small text-muted">Chat Konsultasi Aktif</div>
            <div class="fs-3 fw-bold text-success">{{ $activeConsultations->count() }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-halopaw p-3">
            <div class="small text-muted">Janji Temu Mendatang</div>
            <div class="fs-3 fw-bold text-dark">{{ $upcomingAppointments->count() }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-halopaw p-3">
            <div class="small text-muted">Kunjungan Homecare</div>
            <div class="fs-3 fw-bold text-dark">{{ $assignedHomecares->count() }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-halopaw p-3">
            <div class="small text-muted">Rekam Medis Ditulis</div>
            <div class="fs-3 fw-bold text-dark">{{ $recordsCount }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-halopaw p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Konsultasi Chat Aktif</h5>
                <a href="{{ route('doctor.consultations') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
            </div>
            @forelse($activeConsultations as $con)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                    <div>
                        <div class="fw-bold">{{ $con->topic }}</div>
                        <span class="text-muted">{{ $con->pet->name }} ({{ $con->user->name }})</span>
                    </div>
                    <a href="{{ route('doctor.consultations.chat', $con->id) }}" class="btn btn-sm btn-halopaw-mint">Balas Chat</a>
                </div>
            @empty
                <p class="text-muted small mb-0">Tidak ada konsultasi aktif saat ini.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-halopaw p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Jadwal Pemeriksaan Klinik</h5>
                <a href="{{ route('doctor.appointments') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            @forelse($upcomingAppointments as $apt)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                    <div>
                        <div class="fw-bold">{{ $apt->service_type }} – {{ $apt->pet->name }}</div>
                        <span class="text-muted">{{ $apt->user->name }} &bull; {{ $apt->appointment_date->format('d M Y') }} {{ $apt->appointment_time }}</span>
                    </div>
                    <span class="badge bg-success-subtle text-success">{{ strtoupper($apt->status) }}</span>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada jadwal pemeriksaan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
