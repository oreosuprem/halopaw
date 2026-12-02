@extends('layouts.dashboard')

@section('title', 'Pesan Layanan Grooming')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Booking Paket Grooming</h3>
    <a href="{{ route('customer.grooming') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>

<div class="card-halopaw p-4" style="max-width: 700px;">
    @if($pets->isEmpty())
        <div class="alert alert-warning mb-0">Tambahkan data hewan terlebih dahulu di menu <a href="{{ route('customer.pets.create') }}">Hewan Peliharaan</a>.</div>
    @else
        <form action="{{ route('customer.grooming.store') }}" method="POST">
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
                    <label class="form-label fw-semibold">Paket Grooming</label>
                    <select name="service_id" class="form-select" required>
                        @foreach($packages as $pkg)
                            <option value="{{ $pkg->id }}">{{ $pkg->name }} – Rp{{ number_format($pkg->price, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal</label>
                    <input type="date" name="booking_date" value="{{ old('booking_date', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jam (WIB)</label>
                    <input type="time" name="booking_time" value="{{ old('booking_time', '09:00') }}" min="08:00" max="20:00" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Catatan Khusus (Potongan bulu / kondisi kulit)</label>
                    <textarea name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-halopaw-primary px-4">Konfirmasi Booking Grooming</button>
                </div>
            </div>
        </form>
    @endif
</div>
@endsection
