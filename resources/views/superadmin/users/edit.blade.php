@extends('layouts.dashboard')

@section('title', 'Edit Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Edit Pengguna: {{ $user->name }}</h3>
    <a href="{{ route('superadmin.users') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>

<div class="card-halopaw p-4" style="max-width: 700px;">
    <form action="{{ route('superadmin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Peran</label>
                <select name="role" class="form-select" required>
                    @foreach(['customer', 'doctor', 'admin', 'super_admin'] as $r)
                        <option value="{{ $r }}" {{ $user->role === $r ? 'selected' : '' }}>{{ $r === 'super_admin' ? 'OWNER' : strtoupper(str_replace('_', ' ', $r)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kata Sandi Baru (Kosongkan jika tetap)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor HP</label>
                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" inputmode="numeric" minlength="10" maxlength="14" pattern="08[1-9][0-9]{7,11}" title="Harus diawali 08, hanya angka, panjang 10–14 digit">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kota</label>
                <input type="text" name="city" value="{{ old('city', $user->city) }}" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="address" rows="2" class="form-control">{{ old('address', $user->address) }}</textarea>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active" {{ $user->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="active">Akun Aktif</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-halopaw-primary px-4">Simpan Perubahan</button>
            </div>
        </div>
    </form>
</div>
@endsection
