@extends('layouts.dashboard')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Tambah Pengguna Baru</h3>
    <a href="{{ route('superadmin.users') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>

<div class="card-halopaw p-4" style="max-width: 700px;">
    <form action="{{ route('superadmin.users.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Peran (Role)</label>
                <select name="role" class="form-select" required>
                    <option value="customer">Customer (Pelanggan)</option>
                    <option value="doctor">Doctor (Dokter Hewan)</option>
                    <option value="admin">Admin Klinik</option>
                    <option value="super_admin">Owner</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kata Sandi</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor HP</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control" inputmode="numeric" minlength="10" maxlength="14" pattern="08[1-9][0-9]{7,11}" title="Harus diawali 08, hanya angka, panjang 10–14 digit">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kota</label>
                <input type="text" name="city" value="{{ old('city') }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Spesialisasi (Jika Dokter)</label>
                <input type="text" name="specialization" value="{{ old('specialization') }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">No. SIP (Jika Dokter)</label>
                <input type="text" name="sip_number" value="{{ old('sip_number') }}" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="address" rows="2" class="form-control">{{ old('address') }}</textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-halopaw-primary px-4">Simpan Pengguna</button>
            </div>
        </div>
    </form>
</div>
@endsection
