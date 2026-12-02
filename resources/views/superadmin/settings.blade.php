@extends('layouts.dashboard')

@section('title', 'Pengaturan Sistem Klinik')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Pengaturan Sistem &amp; Informasi Klinik</h3>

<div class="card-halopaw p-4" style="max-width: 720px;">
    <form action="{{ route('superadmin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Klinik</label>
                <input type="text" name="clinic_name" value="{{ old('clinic_name', $settings['clinic_name']) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Tagline</label>
                <input type="text" name="clinic_tagline" value="{{ old('clinic_tagline', $settings['clinic_tagline']) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Telepon Klinik</label>
                <input type="tel" name="clinic_phone" value="{{ old('clinic_phone', $settings['clinic_phone']) }}" class="form-control" inputmode="numeric" minlength="10" maxlength="14" pattern="08[1-9][0-9]{7,11}" title="Harus diawali 08, hanya angka, panjang 10–14 digit" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email Klinik</label>
                <input type="email" name="clinic_email" value="{{ old('clinic_email', $settings['clinic_email']) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Jam Operasional</label>
                <input type="text" name="clinic_hours" value="{{ old('clinic_hours', $settings['clinic_hours']) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Ongkos Kirim Flat Pet Shop (Rp)</label>
                <input type="number" name="shipping_flat_fee" value="{{ old('shipping_flat_fee', $settings['shipping_flat_fee']) }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Alamat Lengkap Klinik</label>
                <textarea name="clinic_address" rows="2" class="form-control" required>{{ old('clinic_address', $settings['clinic_address']) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Rekening Transfer Klinik</label>
                <input type="text" name="bank_account" value="{{ old('bank_account', $settings['bank_account']) }}" class="form-control" placeholder="BCA 1234-5678-90 a.n. HALOPAW">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Gambar QRIS Resmi Klinik (PNG/JPG)</label>
                <input type="file" name="qris_image" class="form-control" accept="image/*">
                @if(!empty($settings['qris_image']))
                    <div class="mt-2">
                        <img src="{{ asset($settings['qris_image']) }}" alt="QRIS HALOPAW" class="rounded border p-1 bg-white" style="max-height: 110px;">
                    </div>
                @endif
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-halopaw-primary px-4">Simpan Pengaturan</button>
            </div>
        </div>
    </form>
</div>
@endsection
