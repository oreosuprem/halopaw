@extends('layouts.dashboard')

@section('title', 'Dashboard Pelanggan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1" style="color: #0F4C3A;">Ringkasan Akun Pelanggan</h3>
        <p class="text-muted small mb-0">Kelola data hewan peliharaan, jadwal klinik, grooming, pet hotel, homecare, dan konsultasi dokter.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('customer.appointments.create') }}" class="btn btn-sm btn-halopaw-primary">+ Booking Klinik</a>
        <a href="{{ route('customer.consultations.create') }}" class="btn btn-sm btn-halopaw-mint">+ Chat Dokter</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card-halopaw p-3">
            <div class="small text-muted">Hewan Terdaftar</div>
            <div class="fs-3 fw-bold text-success">{{ $pets->count() }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-halopaw p-3">
            <div class="small text-muted">Janji Temu Klinik</div>
            <div class="fs-3 fw-bold text-dark">{{ $upcomingAppointments->count() }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-halopaw p-3">
            <div class="small text-muted">Grooming &amp; Pet Hotel</div>
            <div class="fs-3 fw-bold text-dark">{{ $groomingsCount + $hotelsCount }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-halopaw p-3">
            <div class="small text-muted">Homecare &amp; Chat</div>
            <div class="fs-3 fw-bold text-dark">{{ $homecaresCount + $activeConsultations->count() }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-halopaw p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Hewan Peliharaan Saya</h5>
                <a href="{{ route('customer.pets.create') }}" class="btn btn-sm btn-outline-success">+ Tambah Hewan</a>
            </div>
            @forelse($pets as $pet)
                <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
                    <div>
                        <div class="fw-bold">{{ $pet->name }} <span class="badge bg-light text-dark border">{{ $pet->species }}</span></div>
                        <small class="text-muted">{{ $pet->breed ?: '-' }} &bull; {{ $pet->age_text }} &bull; {{ $pet->weight_kg ?? '-' }} kg</small>
                    </div>
                    <a href="{{ route('customer.pets.show', $pet->id) }}" class="btn btn-sm btn-outline-dark">Rekam Medis</a>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada hewan peliharaan terdaftar.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-halopaw p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Janji Temu &amp; Konsultasi Terbaru</h5>
                <a href="{{ route('customer.history') }}" class="btn btn-sm btn-outline-secondary">Semua Riwayat</a>
            </div>
            @foreach($upcomingAppointments as $apt)
                <div class="d-flex justify-content-between align-items-center p-2 border-bottom small">
                    <div>
                        <div class="fw-bold">{{ $apt->service_type }} – {{ $apt->pet->name }}</div>
                        <span class="text-muted">{{ $apt->doctor->name }} &bull; {{ $apt->appointment_date->format('d M Y') }} {{ $apt->appointment_time }}</span>
                    </div>
                    <span class="badge bg-success-subtle text-success">{{ strtoupper($apt->status) }}</span>
                </div>
            @endforeach
            @foreach($activeConsultations as $con)
                <div class="d-flex justify-content-between align-items-center p-2 border-bottom small">
                    <div>
                        <div class="fw-bold">Chat: {{ $con->topic }}</div>
                        <span class="text-muted">{{ $con->doctor->name }} ({{ $con->pet->name }})</span>
                    </div>
                    <a href="{{ route('customer.consultations.chat', $con->id) }}" class="btn btn-sm btn-halopaw-mint">Buka Chat</a>
                </div>
            @endforeach
        </div>
    </div>
</div>

@if($upcomingReminders->isNotEmpty())
<div class="card-halopaw p-4 mt-4 border-success-subtle" style="background-color: #f8fcfa;">
    <h5 class="fw-bold mb-3" style="color: #0F4C3A;"><i class="bi bi-calendar2-check-fill text-success me-2"></i>Pengingat Vaksin &amp; Kontrol Berikutnya</h5>
    <div class="row g-2">
        @foreach($upcomingReminders as $rem)
            <div class="col-md-6">
                <div class="p-3 bg-white border rounded-3 d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <div class="fw-bold small">{{ $rem->pet->name }} – {{ $rem->record_type }}</div>
                        <div class="text-muted small">{{ $rem->title }} ({{ $rem->doctor?->name ?? 'Dokter Klinik' }})</div>
                        <span class="badge bg-warning text-dark mt-1">{{ \Carbon\Carbon::parse($rem->next_visit_date)->format('d M Y') }}</span>
                    </div>
                    <a href="{{ route('customer.appointments.create') }}" class="btn btn-sm btn-halopaw-primary text-nowrap">Booking Sekarang</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection
