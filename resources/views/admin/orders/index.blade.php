@extends('layouts.dashboard')

@section('title', 'Kelola Pesanan Pet Shop')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Kelola Pesanan Pet Shop</h3>

<div class="card-halopaw p-3">
    <form method="GET" class="row g-2 align-items-center mb-3">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari no. pesanan, no. resi, atau nama pelanggan...">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">-- Semua Status Pesanan --</option>
                @foreach(['pending', 'processing', 'shipped', 'completed', 'cancelled'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="payment_status" class="form-select form-select-sm">
                <option value="">-- Pembayaran --</option>
                @foreach(['unpaid' => 'Belum Bayar', 'waiting_verification' => 'Verifikasi', 'paid' => 'Lunas', 'rejected' => 'Ditolak', 'refunded' => 'Refunded'] as $pk => $pv)
                    <option value="{{ $pk }}" {{ request('payment_status') === $pk ? 'selected' : '' }}>{{ $pv }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-halopaw-primary flex-grow-1">Filter</button>
            @if(request()->hasAny(['q', 'status', 'payment_status']))
                <a href="{{ route('admin.orders') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pelanggan &amp; Item</th>
                    <th>Total</th>
                    <th>Bukti</th>
                    <th>Pembayaran, Status &amp; Resi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $o)
                    <tr>
                        <td class="fw-bold small">
                            {{ $o->order_number }}
                            @if($o->tracking_number)
                                <div class="text-muted fw-normal mt-1">{{ $o->courier ?? 'Kurir' }}: {{ $o->tracking_number }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $o->user->name }}</div>
                            <small class="text-muted d-block">{{ $o->shipping_city }}</small>
                            <button type="button" class="btn btn-sm btn-link p-0 text-success small text-decoration-none" data-bs-toggle="modal" data-bs-target="#orderItemsModal{{ $o->id }}">
                                Lihat Item ({{ $o->items->count() }})
                            </button>

                            <div class="modal fade" id="orderItemsModal{{ $o->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow rounded-4">
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="modal-title fw-bold" style="color: #0F4C3A;">Item Pesanan {{ $o->order_number }}</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body small">
                                            @foreach($o->items as $it)
                                                <div class="d-flex justify-content-between py-2 border-bottom">
                                                    <span>{{ $it->product_name }} <strong>x{{ $it->quantity }}</strong></span>
                                                    <span class="fw-semibold">Rp{{ number_format($it->subtotal, 0, ',', '.') }}</span>
                                                </div>
                                            @endforeach
                                            <div class="mt-2 text-muted">
                                                <strong>Alamat:</strong> {{ $o->shipping_address }}, {{ $o->shipping_city }} ({{ $o->shipping_phone }})
                                                @if($o->shipping_latitude && $o->shipping_longitude)
                                                    <br><a href="https://www.google.com/maps?q={{ $o->shipping_latitude }},{{ $o->shipping_longitude }}" target="_blank" class="badge bg-info-subtle text-info text-decoration-none mt-1">
                                                        <i class="bi bi-geo-alt-fill me-1"></i>Buka Google Maps
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="fw-bold text-success">Rp{{ number_format($o->total_amount, 0, ',', '.') }}</td>
                        <td>
                            @if($o->payment_proof)
                                <a href="{{ asset($o->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Lihat Bukti</a>
                            @else
                                <span class="small text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.orders.status', $o->id) }}" method="POST" class="d-flex flex-wrap gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="payment_status" class="form-select form-select-sm" style="width: 145px;">
                                    @foreach(['unpaid' => 'Belum Bayar', 'waiting_verification' => 'Verifikasi', 'paid' => 'Lunas', 'rejected' => 'Ditolak', 'refunded' => 'Refunded'] as $ps => $pl)
                                        <option value="{{ $ps }}" {{ $o->payment_status === $ps ? 'selected' : '' }}>{{ $pl }}</option>
                                    @endforeach
                                </select>
                                <select name="status" class="form-select form-select-sm" style="width: 138px;">
                                    @foreach(['pending', 'processing', 'shipped', 'completed', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $o->status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                                    @endforeach
                                </select>
                                <select name="courier" class="form-select form-select-sm courier-select" data-order-id="{{ $o->id }}" style="width: 105px;">
                                    <option value="">-- Kurir --</option>
                                    <option value="J&T" {{ $o->courier === 'J&T' ? 'selected' : '' }}>J&amp;T</option>
                                    <option value="JNE" {{ $o->courier === 'JNE' ? 'selected' : '' }}>JNE</option>
                                </select>
                                <input type="text" name="tracking_number" id="tracking-{{ $o->id }}" value="{{ $o->tracking_number }}" class="form-control form-control-sm bg-light" style="width: 155px;" placeholder="Otomatis sesuai kurir" readonly>
                                <button class="btn btn-sm btn-outline-success">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const today = '{{ now()->format("Ymd") }}';
    document.querySelectorAll('.courier-select').forEach(function (select) {
        select.addEventListener('change', function () {
            const orderId = String(select.dataset.orderId || '').padStart(4, '0');
            const trackingInput = document.getElementById('tracking-' + select.dataset.orderId);
            if (!trackingInput) return;

            if (select.value === 'J&T') {
                trackingInput.value = `JNT-${today}-${orderId}`;
            } else if (select.value === 'JNE') {
                trackingInput.value = `JNE-${today}-${orderId}`;
            } else {
                trackingInput.value = '';
            }
        });
    });
});
</script>
@endsection
