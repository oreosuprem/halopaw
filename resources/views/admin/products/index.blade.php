@extends('layouts.dashboard')

@section('title', 'Kelola Produk Pet Shop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Produk &amp; Inventori Pet Shop</h3>
    <a href="{{ route('admin.products.create') }}" class="btn btn-halopaw-mint">+ Tambah Produk</a>
</div>

<div class="card-halopaw p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                    <tr>
                        <td class="small">{{ $p->sku }}</td>
                        <td class="fw-bold">
                            {{ $p->name }}
                            @if($p->requires_prescription)
                                <span class="badge bg-danger-subtle text-danger ms-1">Resep</span>
                            @endif
                            @if($p->expired_at && $p->expired_at->lte(now()->addDays(60)))
                                <span class="badge bg-warning text-dark ms-1">Exp {{ $p->expired_at->format('d/m/y') }}</span>
                            @endif
                        </td>
                        <td>{{ $p->category?->name }}</td>
                        <td>Rp{{ number_format($p->price, 0, ',', '.') }}</td>
                        <td>{{ $p->stock }}</td>
                        <td><span class="badge {{ $p->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="d-flex gap-1">
                            <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                            <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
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
@endsection
