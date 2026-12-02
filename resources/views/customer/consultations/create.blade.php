@extends('layouts.dashboard')

@section('title', 'Mulai Konsultasi Dokter')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Mulai Chat Konsultasi Dokter</h3>
    <a href="{{ route('customer.consultations') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>

<div class="card-halopaw p-4" style="max-width: 720px;">
    @if($pets->isEmpty())
        <div class="alert alert-warning mb-0">Tambahkan data hewan terlebih dahulu di menu <a href="{{ route('customer.pets.create') }}">Hewan Peliharaan</a>.</div>
    @else
        <form action="{{ route('customer.consultations.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Pilih Hewan</label>
                    <select name="pet_id" class="form-select" required>
                        @foreach($pets as $pet)
                            <option value="{{ $pet->id }}">{{ $pet->name }} ({{ $pet->species }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Pilih Dokter (Tersedia Hari Ini)</label>
                    <select name="doctor_id" class="form-select" required>
                        @forelse($doctors as $doc)
                            <option value="{{ $doc->id }}">{{ $doc->name }} (Rp{{ number_format($doc->doctorProfile?->consultation_fee ?? 50000, 0, ',', '.') }})</option>
                        @empty
                            <option value="" disabled selected>Tidak ada dokter tersedia hari ini</option>
                        @endforelse
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Topik / Keluhan Utama</label>
                    <input type="text" name="topic" value="{{ old('topic') }}" class="form-control" placeholder="Contoh: Nafsu makan menurun dan muntah" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Pesan Awal untuk Dokter</label>
                    <textarea name="initial_message" rows="3" class="form-control" required>{{ old('initial_message') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Lampirkan Foto Kondisi Hewan (Opsional)</label>
                    <input type="file" name="attachment" class="form-control" accept="image/*">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-halopaw-mint px-4">Mulai Sesi Chat</button>
                </div>
            </div>
        </form>
    @endif
</div>
@endsection
