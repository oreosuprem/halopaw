@extends('layouts.dashboard')

@section('title', 'Edit Data Hewan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Edit Data: {{ $pet->name }}</h3>
    <a href="{{ route('customer.pets') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>

<div class="card-halopaw p-4" style="max-width: 720px;">
    <form action="{{ route('customer.pets.update', $pet->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Hewan</label>
                <input type="text" name="name" value="{{ old('name', $pet->name) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Jenis Hewan</label>
                <select name="species" class="form-select" required>
                    @foreach(['Kucing', 'Anjing', 'Kelinci'] as $sp)
                        <option value="{{ $sp }}" {{ $pet->species === $sp ? 'selected' : '' }}>{{ $sp }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Ras / Breed</label>
                <input type="text" name="breed" value="{{ old('breed', $pet->breed) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Jenis Kelamin</label>
                <select name="gender" class="form-select" required>
                    <option value="Jantan" {{ $pet->gender === 'Jantan' ? 'selected' : '' }}>Jantan</option>
                    <option value="Betina" {{ $pet->gender === 'Betina' ? 'selected' : '' }}>Betina</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Umur (Tahun)</label>
                <input type="number" name="age_years" value="{{ old('age_years', $pet->age_years) }}" min="0" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Umur (Bulan)</label>
                <input type="number" name="age_months" value="{{ old('age_months', $pet->age_months) }}" min="0" max="11" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Berat (kg)</label>
                <input type="number" step="0.1" name="weight_kg" value="{{ old('weight_kg', $pet->weight_kg) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Warna Bulu</label>
                <input type="text" name="color" value="{{ old('color', $pet->color) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Ganti Foto (Opsional)</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Catatan Alergi / Kondisi Khusus</label>
                <textarea name="allergy_notes" rows="2" class="form-control">{{ old('allergy_notes', $pet->allergy_notes) }}</textarea>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_sterilized" value="1" id="steril" {{ $pet->is_sterilized ? 'checked' : '' }}>
                    <label class="form-check-label" for="steril">Sudah disterilisasi</label>
                </div>
            </div>
            <div class="col-12 pt-2">
                <button type="submit" class="btn btn-halopaw-primary px-4">Perbarui Data</button>
            </div>
        </div>
    </form>
</div>
@endsection
