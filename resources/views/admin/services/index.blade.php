@extends('layouts.dashboard')

@section('title', 'Kelola Layanan Klinik')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Kelola Layanan Klinik &amp; Perawatan</h3>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-halopaw p-4">
            <h5 class="fw-bold mb-3">Tambah Layanan Baru</h5>
            <form action="{{ route('admin.services.store') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Nama Layanan</label>
                    <input type="text" name="name" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Kategori</label>
                    <select name="category" class="form-select form-select-sm" required>
                        @foreach(['pemeriksaan', 'vaksinasi', 'steril', 'scaling', 'grooming', 'homecare', 'pet_hotel'] as $c)
                            <option value="{{ $c }}">{{ ucfirst(str_replace('_', ' ', $c)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Durasi (mnt)</label>
                        <input type="number" name="duration_minutes" value="30" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="description" rows="2" class="form-control form-control-sm"></textarea>
                </div>
                <button class="btn btn-sm btn-halopaw-mint w-100">Simpan Layanan</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-halopaw p-3">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Layanan</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $s)
                            <tr>
                                <td class="fw-bold">{{ $s->name }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $s->category }}</span></td>
                                <td>Rp{{ number_format($s->price, 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('admin.services.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
