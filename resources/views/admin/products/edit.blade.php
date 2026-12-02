@extends('layouts.dashboard')

@section('title', 'Edit Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Edit Produk: {{ $product->name }}</h3>
    <a href="{{ route('admin.products') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>

<div class="card-halopaw p-4" style="max-width: 740px;">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Berat (g)</label>
                <input type="number" name="weight_grams" value="{{ old('weight_grams', $product->weight_grams) }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Target Hewan (Opsional)</label>
                <input type="text" name="target_species" value="{{ old('target_species', $product->target_species) }}" class="form-control" placeholder="Kucing &amp; Anjing">
            </div>
            <div class="col-md-5">
                <label class="form-label fw-semibold">Aturan Pakai (Opsional)</label>
                <input type="text" name="dosage_info" value="{{ old('dosage_info', $product->dosage_info) }}" class="form-control" placeholder="1-2x sehari">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kedaluwarsa</label>
                <input type="date" name="expired_at" value="{{ old('expired_at', optional($product->expired_at)->format('Y-m-d')) }}" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6 d-flex flex-wrap align-items-end gap-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="requires_prescription" value="1" id="rx" {{ $product->requires_prescription ? 'checked' : '' }}>
                    <label class="form-check-label" for="rx">Perlu Resep Dokter</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="feat" {{ $product->is_featured ? 'checked' : '' }}>
                    <label class="form-check-label" for="feat">Tampilkan di Beranda</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="act" {{ $product->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="act">Aktif</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-halopaw-primary px-4">Perbarui Produk</button>
            </div>
        </div>
    </form>
</div>
@endsection
