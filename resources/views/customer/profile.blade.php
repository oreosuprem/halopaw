@extends('layouts.dashboard')

@section('title', 'Profil Pelanggan')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Pengaturan Profil Pelanggan</h3>

<div class="card-halopaw p-4" style="max-width: 650px;">
    <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
            @if($user->avatar)
                <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}" class="rounded-circle object-fit-cover border" style="width: 72px; height: 72px;">
            @else
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 72px; height: 72px; background-color: #0F4C3A; font-size: 1.4rem;">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
            @endif
            <div class="flex-grow-1">
                <label class="form-label fw-semibold mb-1">Foto Profil (Avatar)</label>
                <input type="file" name="avatar" class="form-control form-control-sm" accept="image/*">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" value="{{ $user->email }}" class="form-control" disabled>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Nomor HP / WhatsApp</label>
            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" inputmode="numeric" minlength="10" maxlength="14" pattern="08[1-9][0-9]{7,11}" title="Harus diawali 08, hanya angka, panjang 10–14 digit" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Kota</label>
            <input type="text" name="city" value="{{ old('city', $user->city) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Alamat Lengkap</label>
            <textarea name="address" rows="3" class="form-control" required>{{ old('address', $user->address) }}</textarea>
        </div>
        <button type="submit" class="btn btn-halopaw-primary px-4">Simpan Perubahan</button>
    </form>
</div>

@include('partials.change-password-card')
@endsection
