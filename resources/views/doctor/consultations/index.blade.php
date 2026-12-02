@extends('layouts.dashboard')

@section('title', 'Antrean Konsultasi Chat')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Antrean Konsultasi Online</h3>

<div class="row g-3">
    @forelse($consultations as $con)
        <div class="col-md-6">
            <div class="card-halopaw p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-bold text-muted">{{ $con->consultation_code }}</span>
                    <span class="badge {{ $con->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ strtoupper($con->status) }}</span>
                </div>
                <h5 class="fw-bold mb-1">{{ $con->topic }}</h5>
                <p class="small text-muted mb-3">Pasien: <strong>{{ $con->pet->name }}</strong> ({{ $con->pet->species }}) &bull; Pemilik: <strong>{{ $con->user->name }}</strong></p>
                <a href="{{ route('doctor.consultations.chat', $con->id) }}" class="btn btn-sm btn-halopaw-primary">Buka Ruang Chat</a>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card-halopaw p-5 text-center text-muted">Belum ada sesi konsultasi.</div>
        </div>
    @endforelse
</div>
@endsection
