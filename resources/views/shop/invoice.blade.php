<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $order->order_number }} – HALOPAW</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #F1F5F9; font-family: 'Segoe UI', Arial, sans-serif; }
        .invoice-box { max-width: 800px; margin: 2rem auto; background: #FFF; border-radius: 16px; border: 1px solid #CBD5E1; padding: 2.25rem; }
        @media print {
            body { background: #FFF; }
            .no-print { display: none !important; }
            .invoice-box { border: none; margin: 0; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <a href="{{ route('shop.orders.show', $order->id) }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            <button onclick="window.print()" class="btn btn-sm btn-success">Cetak / Simpan PDF</button>
        </div>

        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <img src="{{ asset('images/halopaw-logo.svg') }}" alt="HALOPAW" style="height: 44px;">
                <div class="small text-muted mt-2">Jl. Margonda No. 262, Kemiri Muka, Beji, Depok &bull; help@halopaw.com</div>
            </div>
            <div class="text-end">
                <h5 class="fw-bold mb-1" style="color: #0F4C3A;">INVOICE PET SHOP</h5>
                <div class="fw-bold">{{ $order->order_number }}</div>
                <div class="small text-muted">{{ $order->created_at->format('d M Y H:i') }}</div>
            </div>
        </div>

        <div class="row g-3 mb-4 small">
            <div class="col-md-6">
                <div class="text-muted">Ditagihkan Kepada:</div>
                <div class="fw-bold">{{ $order->shipping_name }}</div>
                <div>{{ $order->shipping_phone }}</div>
                <div>{{ $order->shipping_address }}, {{ $order->shipping_city }}</div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="text-muted">Pembayaran:</div>
                <div class="fw-bold">{{ $order->payment_method }}</div>
                <div>Status Bayar: <span class="badge bg-success">{{ strtoupper(str_replace('_', ' ', $order->payment_status)) }}</span></div>
                <div>Status Pesanan: <span class="badge bg-dark">{{ strtoupper($order->status) }}</span></div>
            </div>
        </div>

        <table class="table table-bordered table-sm small align-middle mb-4">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td class="text-end">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end fw-semibold">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="ms-auto small" style="max-width: 300px;">
            <div class="d-flex justify-content-between mb-1"><span>Subtotal</span><span>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
            <div class="d-flex justify-content-between mb-1"><span>Ongkos Kirim</span><span>Rp{{ number_format($order->shipping_fee, 0, ',', '.') }}</span></div>
            @if($order->discount_amount > 0)
                <div class="d-flex justify-content-between mb-1 text-success"><span>Diskon ({{ $order->promo_code }})</span><span>-Rp{{ number_format($order->discount_amount, 0, ',', '.') }}</span></div>
            @endif
            <div class="d-flex justify-content-between fw-bold fs-6 pt-2 border-top">
                <span>Total Bayar</span>
                <span class="text-success">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</body>
</html>
