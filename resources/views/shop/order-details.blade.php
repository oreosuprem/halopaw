@extends('layouts.dashboard')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Pesanan {{ $order->order_number }}</h3>
        <span class="small text-muted">Dibuat pada {{ $order->created_at->format('d M Y H:i') }}</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('shop.orders.invoice', $order->id) }}" target="_blank" class="btn btn-sm btn-halopaw-mint">
            <i class="bi bi-printer me-1"></i>Cetak Invoice
        </a>
        <a href="{{ route('shop.orders') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-halopaw p-4 mb-4">
            <h5 class="fw-bold mb-3">Daftar Produk</h5>
            @foreach($order->items as $item)
                <div class="d-flex justify-content-between border-bottom py-2 small">
                    <div>
                        <div class="fw-bold">{{ $item->product_name }}</div>
                        <div class="text-muted">{{ $item->quantity }} x Rp{{ number_format($item->price, 0, ',', '.') }}</div>
                    </div>
                    <div class="fw-bold">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</div>
                </div>
            @endforeach
            <div class="pt-3 d-flex flex-column gap-1 small">
                <div class="d-flex justify-content-between"><span>Subtotal</span><span>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                <div class="d-flex justify-content-between"><span>Ongkos Kirim</span><span>Rp{{ number_format($order->shipping_fee, 0, ',', '.') }}</span></div>
                @if($order->discount_amount > 0)
                    <div class="d-flex justify-content-between text-success"><span>Diskon ({{ $order->promo_code }})</span><span>-Rp{{ number_format($order->discount_amount, 0, ',', '.') }}</span></div>
                @endif
                <div class="d-flex justify-content-between fw-bold fs-6 pt-2 border-top"><span>Total Bayar</span><span class="text-success">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span></div>
            </div>
        </div>

        <div class="card-halopaw p-4">
            <h5 class="fw-bold mb-2">Informasi Pengiriman</h5>
            <p class="small mb-1"><strong>{{ $order->shipping_name }}</strong> ({{ $order->shipping_phone }})</p>
            <p class="small text-muted mb-0">{{ $order->shipping_address }}, {{ $order->shipping_city }}</p>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-halopaw p-4">
            <h5 class="fw-bold mb-3">Status &amp; Pembayaran</h5>
            <div class="mb-2 small">Metode: <strong>{{ $order->payment_method }}</strong></div>
            <div class="mb-2 small">Status Pembayaran: <span class="badge bg-warning text-dark">{{ strtoupper(str_replace('_', ' ', $order->payment_status)) }}</span></div>
            <div class="mb-3 small">Status Pesanan: <span class="badge bg-success">{{ strtoupper($order->status) }}</span></div>

            @if($order->status !== 'cancelled')
                @php
                    $steps = ['pending' => 'Menunggu', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai'];
                    $keys = array_keys($steps);
                    $currentIdx = array_search($order->status, $keys, true);
                    $currentIdx = $currentIdx === false ? 0 : $currentIdx;
                @endphp
                <div class="d-flex justify-content-between align-items-center bg-light rounded-3 p-2 mb-3 border small">
                    @foreach($steps as $key => $label)
                        @php $idx = array_search($key, $keys, true); @endphp
                        <div class="text-center flex-fill">
                            <div class="fw-bold {{ $idx <= $currentIdx ? 'text-success' : 'text-muted' }}">
                                <i class="bi {{ $idx <= $currentIdx ? 'bi-check-circle-fill' : 'bi-circle' }}"></i>
                            </div>
                            <div style="font-size: 0.72rem;" class="{{ $idx <= $currentIdx ? 'fw-semibold text-dark' : 'text-muted' }}">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($order->status === 'shipped')
                <form action="{{ route('shop.orders.receive', $order->id) }}" method="POST" class="mb-3" onsubmit="return confirm('Konfirmasi bahwa pesanan sudah Anda terima dengan baik?')">
                    @csrf
                    <button type="submit" class="btn btn-halopaw-primary w-100">
                        <i class="bi bi-box2-heart me-1"></i>Pesanan Diterima
                    </button>
                </form>
            @endif

            @if($order->tracking_number)
                <div class="p-2 rounded-3 bg-light border small mb-3">
                    <strong>Pengiriman ({{ $order->courier ?: 'Kurir' }}):</strong><br>
                    No. Resi: <code>{{ $order->tracking_number }}</code>
                </div>
            @endif

            @if($order->payment_proof)
                <div class="mb-3">
                    <div class="small fw-semibold mb-1">Bukti Pembayaran Terunggah:</div>
                    <img src="{{ asset($order->payment_proof) }}" alt="Bukti Bayar" class="img-fluid rounded border" style="max-height: 220px;">
                </div>
            @endif

            @if($order->payment_status !== 'paid' && $order->status !== 'cancelled')
                <a href="{{ route('payment.show', ['order', $order->id]) }}" class="btn btn-halopaw-primary w-100 mb-3">
                    <i class="bi bi-qr-code-scan me-1"></i>Bayar via QRIS / Virtual Account
                </a>
            @endif

            @if($order->payment_status === 'unpaid' && $order->status !== 'cancelled')
                <form action="{{ route('shop.orders.pay', $order->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Unggah Bukti Pembayaran (Opsional untuk simulasi)</label>
                        <input type="file" name="payment_proof" class="form-control form-control-sm" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-halopaw-mint w-100">Konfirmasi Pembayaran</button>
                </form>
            @endif

            @if($order->status === 'pending' && $order->payment_status !== 'paid')
                <form action="{{ route('shop.orders.cancel', $order->id) }}" method="POST" class="mt-2" onsubmit="return confirm('Batalkan pesanan ini? Stok produk akan dikembalikan.')">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">Batalkan Pesanan</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
