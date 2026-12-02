@extends('layouts.dashboard')

@section('title', 'Kelola Promo & Voucher')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Kelola Promo &amp; Kode Voucher</h3>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-halopaw p-4">
            <h5 class="fw-bold mb-3">Tambah Promo Baru</h5>
            <form action="{{ route('admin.promotions.store') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Judul Promo</label>
                    <input type="text" name="title" class="form-control form-control-sm" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kode Promo</label>
                        <input type="text" name="code" class="form-control form-control-sm" placeholder="PAW20" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Teks Badge</label>
                        <input type="text" name="badge_text" value="PROMO" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Diskon %</label>
                        <input type="number" name="discount_percent" value="0" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Potongan Rp</label>
                        <input type="number" name="discount_amount" value="0" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Min Belanja</label>
                        <input type="number" name="min_purchase" value="100000" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Berlaku Hingga</label>
                    <input type="date" name="valid_until" class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="description" rows="2" class="form-control form-control-sm"></textarea>
                </div>
                <button class="btn btn-sm btn-halopaw-mint w-100">Terbitkan Promo</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-halopaw p-3">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Judul</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($promotions as $pr)
                            <tr>
                                <td><code>{{ $pr->code }}</code></td>
                                <td class="fw-bold">{{ $pr->title }}</td>
                                <td><span class="badge {{ $pr->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $pr->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td class="d-flex gap-1">
                                    <form action="{{ route('admin.promotions.toggle', $pr->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-secondary">Toggle</button>
                                    </form>
                                    <form action="{{ route('admin.promotions.destroy', $pr->id) }}" method="POST" onsubmit="return confirm('Hapus promo?')">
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
