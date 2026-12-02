@extends('layouts.dashboard')

@section('title', 'Profil Praktik Dokter')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Profil Dokter &amp; Jadwal Praktik</h3>

<div class="card-halopaw p-4" style="max-width: 720px;">
    <form action="{{ route('doctor.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
            @if($doctor->avatar)
                <img src="{{ asset($doctor->avatar) }}" alt="{{ $doctor->name }}" class="rounded-circle object-fit-cover border" style="width: 72px; height: 72px;">
            @else
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 72px; height: 72px; background-color: #0F4C3A; font-size: 1.4rem;">
                    {{ strtoupper(substr($doctor->name, 0, 2)) }}
                </div>
            @endif
            <div class="flex-grow-1">
                <label class="form-label fw-semibold mb-1">Foto Profil Dokter (Avatar)</label>
                <input type="file" name="avatar" class="form-control form-control-sm" accept="image/*">
            </div>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Lengkap &amp; Gelar</label>
                <input type="text" name="name" value="{{ old('name', $doctor->name) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor HP</label>
                <input type="tel" name="phone" value="{{ old('phone', $doctor->phone) }}" class="form-control" inputmode="numeric" minlength="10" maxlength="14" pattern="08[1-9][0-9]{7,11}" title="Harus diawali 08, hanya angka, panjang 10–14 digit" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Spesialisasi</label>
                <input type="text" name="specialization" value="{{ old('specialization', $doctor->doctorProfile?->specialization) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor SIP</label>
                <input type="text" name="sip_number" value="{{ old('sip_number', $doctor->doctorProfile?->sip_number) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Hari Praktik</label>
                <input type="text" name="schedule_days" value="{{ old('schedule_days', $doctor->doctorProfile?->schedule_days ?? 'Senin - Sabtu') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Jam Praktik</label>
                <input type="text" name="schedule_hours" value="{{ old('schedule_hours', $doctor->doctorProfile?->schedule_hours ?? '09:00 - 17:00') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tarif Chat Online (Rp)</label>
                <input type="number" name="consultation_fee" value="{{ old('consultation_fee', $doctor->doctorProfile?->consultation_fee ?? 50000) }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Bio Singkat</label>
                <textarea name="bio" rows="3" class="form-control">{{ old('bio', $doctor->doctorProfile?->bio) }}</textarea>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_available" value="1" id="avail" {{ $doctor->doctorProfile?->is_available ? 'checked' : '' }}>
                    <label class="form-check-label" for="avail">Tersedia untuk konsultasi &amp; janji temu</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-halopaw-primary px-4">Simpan Profil</button>
            </div>
        </div>
    </form>
</div>

@include('partials.change-password-card')
@endsection
