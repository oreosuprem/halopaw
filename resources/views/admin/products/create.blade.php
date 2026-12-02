@extends('layouts.dashboard')

@section('title', 'Tambah Produk Pet Shop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Tambah Produk Baru</h3>
    <a href="{{ route('admin.products') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>

<div class="card-halopaw p-4" style="max-width: 740px;">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', 'HP-' . rand(100, 999)) }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', 20) }}" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Berat (g)</label>
                <input type="number" name="weight_grams" value="{{ old('weight_grams', 500) }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Target Hewan (Opsional)</label>
                <input type="text" name="target_species" value="{{ old('target_species') }}" class="form-control" placeholder="Kucing &amp; Anjing">
            </div>
            <div class="col-md-5">
                <label class="form-label fw-semibold">Aturan Pakai (Opsional)</label>
                <input type="text" name="dosage_info" value="{{ old('dosage_info') }}" class="form-control" placeholder="1-2x sehari">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kedaluwarsa</label>
                <input type="date" name="expired_at" value="{{ old('expired_at') }}" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Gambar Produk (Opsional)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6 d-flex flex-wrap align-items-end gap-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="requires_prescription" value="1" id="rx">
                    <label class="form-check-label" for="rx">Perlu Resep Dokter</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="feat">
                    <label class="form-check-label" for="feat">Tampilkan di Beranda</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="act" checked>
                    <label class="form-check-label" for="act">Aktif</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-halopaw-primary px-4">Simpan Produk</button>
            </div>
        </div>
    </form>
</div>
@endsection
