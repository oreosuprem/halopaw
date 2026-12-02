@extends('layouts.dashboard')

@section('title', 'Riwayat Pesanan Pet Shop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Riwayat Pesanan Pet Shop</h3>
    <a href="{{ route('shop.index') }}" class="btn btn-sm btn-halopaw-mint">Belanja Lagi</a>
</div>

<div class="card-halopaw p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Pesanan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold">{{ $order->order_number }}</td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td class="fw-bold text-success">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge text-bg-light border">{{ strtoupper(str_replace('_', ' ', $order->payment_status)) }}</span></td>
                        <td><span class="badge bg-success-subtle text-success">{{ strtoupper($order->status) }}</span></td>
                        <td><a href="{{ route('shop.orders.show', $order->id) }}" class="btn btn-sm btn-outline-dark">Detail &amp; Bayar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
