@extends('layouts.dashboard')

@section('title', 'Tambah Rekam Medis – ' . $pet->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Input Rekam Medis: {{ $pet->name }}</h3>
    <a href="{{ route('doctor.patients') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>

<div class="card-halopaw p-4" style="max-width: 740px;">
    <form action="{{ route('doctor.patients.record.store', $pet->id) }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Jenis Catatan</label>
                <select name="record_type" class="form-select" required>
                    @foreach(['Pemeriksaan', 'Vaksinasi', 'Steril', 'Scaling', 'Konsultasi'] as $rt)
                        <option value="{{ $rt }}">{{ $rt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Judul Tindakan / Pemeriksaan</label>
                <input type="text" name="title" class="form-control" placeholder="Contoh: Vaksinasi Tahunan Rabies" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Nama Vaksin (jika vaksinasi)</label>
                <input type="text" name="vaccine_name" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Berat (kg)</label>
                <input type="number" step="0.1" name="weight_kg" value="{{ old('weight_kg', $pet->weight_kg) }}" class="form-control" placeholder="3.5">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Kunjungan</label>
                <input type="date" name="visit_date" value="{{ now()->toDateString() }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kontrol Berikutnya</label>
                <input type="date" name="next_visit_date" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Diagnosis</label>
                <textarea name="diagnosis" rows="2" class="form-control"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Tindakan Medis</label>
                <textarea name="treatment" rows="2" class="form-control"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Resep Obat / Vitamin</label>
                <textarea name="prescription" rows="2" class="form-control"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Tautkan Produk Obat / Vitamin Pet Shop (Opsional)</label>
                <select name="prescription_product_id" class="form-select">
                    <option value="">-- Tidak menautkan produk Pet Shop --</option>
                    @foreach($products ?? [] as $prod)
                        <option value="{{ $prod->id }}">{{ $prod->name }} – Rp{{ number_format($prod->price, 0, ',', '.') }} (Stok: {{ $prod->stock }})</option>
                    @endforeach
                </select>
                <div class="form-text text-muted">Pelanggan dapat langsung membeli produk yang ditautkan dari halaman Rekam Medis.</div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-halopaw-primary px-4">Simpan Rekam Medis</button>
            </div>
        </div>
    </form>
</div>
@endsection
