@extends('layouts.dashboard')

@section('title', 'Kelola Artikel Edukasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Artikel Edukasi Kesehatan Hewan</h3>
    <a href="{{ route('articles.index') }}" target="_blank" class="btn btn-sm btn-outline-success">Lihat Halaman Publik</a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-halopaw p-4">
            <h5 class="fw-bold mb-3">Terbitkan Artikel Baru</h5>
            <form action="{{ route('admin.articles.store') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Judul Artikel</label>
                    <input type="text" name="title" class="form-control form-control-sm" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <input type="text" name="category" class="form-control form-control-sm" placeholder="Kesehatan Kucing" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Target Hewan</label>
                        <select name="target_species" class="form-select form-select-sm">
                            <option value="Kucing & Anjing">Kucing &amp; Anjing</option>
                            <option value="Kucing">Kucing</option>
                            <option value="Anjing">Anjing</option>
                            <option value="Kelinci">Kelinci</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Ringkasan Singkat</label>
                    <input type="text" name="summary" class="form-control form-control-sm" maxlength="300" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Isi Artikel</label>
                    <textarea name="content" rows="4" class="form-control form-control-sm" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Produk Pet Shop Terkait (Opsional)</label>
                    <select name="related_product_id" class="form-select form-select-sm">
                        <option value="">-- Tidak ada --</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-halopaw-primary btn-sm w-100">Terbitkan Artikel</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-halopaw p-3">
            <div class="table-responsive">
                <table class="table align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Produk Terkait</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($articles as $art)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $art->title }}</div>
                                    <span class="text-muted">{{ $art->target_species ?: 'Umum' }}</span>
                                </td>
                                <td><span class="badge bg-success-subtle text-success">{{ $art->category }}</span></td>
                                <td>{{ $art->relatedProduct?->name ?? '-' }}</td>
                                <td>
                                    <form action="{{ route('admin.articles.destroy', $art->id) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada artikel.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
