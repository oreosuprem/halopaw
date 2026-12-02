@extends('layouts.dashboard')

@section('title', 'Hewan Peliharaan Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Data Hewan Peliharaan</h3>
    <a href="{{ route('customer.pets.create') }}" class="btn btn-halopaw-mint">+ Tambah Hewan</a>
</div>

<div class="row g-4">
    @forelse($pets as $pet)
        <div class="col-md-6 col-lg-4">
            <div class="card-halopaw p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        @if($pet->photo)
                            <img src="{{ asset($pet->photo) }}" alt="{{ $pet->name }}" class="rounded-circle object-fit-cover" style="width: 58px; height: 58px;">
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-success" style="width: 58px; height: 58px; background-color: #E6F7F2;">
                                <i class="bi bi-heart-fill fs-4"></i>
                            </div>
                        @endif
                        <div>
                            <h5 class="fw-bold mb-0">{{ $pet->name }}</h5>
                            <span class="badge bg-success-subtle text-success">{{ $pet->species }}</span>
                            @if($pet->is_sterilized)
                                <span class="badge bg-light text-dark border">Sudah Steril</span>
                            @endif
                        </div>
                    </div>
                    <ul class="list-unstyled small text-secondary mb-3">
                        <li>Ras: <strong>{{ $pet->breed ?: '-' }}</strong></li>
                        <li>Kelamin: <strong>{{ $pet->gender }}</strong> &bull; Umur: <strong>{{ $pet->age_text }}</strong></li>
                        <li>Berat: <strong>{{ $pet->weight_kg ?? '-' }} kg</strong></li>
                        <li>Catatan Rekam Medis: <strong>{{ $pet->medical_records_count }}</strong></li>
                    </ul>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('customer.pets.show', $pet->id) }}" class="btn btn-sm btn-halopaw-primary flex-fill">Detail</a>
                    <a href="{{ route('customer.pets.edit', $pet->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <form action="{{ route('customer.pets.destroy', $pet->id) }}" method="POST" onsubmit="return confirm('Hapus data {{ $pet->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card-halopaw p-5 text-center text-muted">
                Belum ada hewan terdaftar. Klik "Tambah Hewan" untuk memulai.
            </div>
        </div>
    @endforelse
</div>
@endsection
