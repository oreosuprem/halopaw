@extends('layouts.dashboard')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Keranjang Belanja</h3>
    <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-success">Lanjut Belanja</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-halopaw p-3">
            @forelse($items as $item)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 p-3 border-bottom">
                    <div>
                        <h6 class="fw-bold mb-1">{{ $item->product->name }}</h6>
                        <div class="small text-muted">Rp{{ number_format($item->product->price, 0, ',', '.') }} / pcs</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <form action="{{ route('shop.cart.update', $item->id) }}" method="POST" class="d-flex gap-1">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="form-control form-control-sm" style="width: 70px;">
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Ubah</button>
                        </form>
                        <form action="{{ route('shop.cart.remove', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                    <div class="fw-bold text-success">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                    Keranjang belanja Anda masih kosong.
                </div>
            @endforelse
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-halopaw p-4">
            <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
            <div class="d-flex justify-content-between mb-2 small">
                <span>Subtotal Produk</span>
                <strong>Rp{{ number_format($subtotal, 0, ',', '.') }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-3 small">
                <span>Estimasi Ongkir</span>
                <strong>Rp{{ number_format($items->isEmpty() ? 0 : $shippingFee, 0, ',', '.') }}</strong>
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-4">
                <span class="fw-bold">Total</span>
                <span class="fw-bold fs-5 text-success">Rp{{ number_format($items->isEmpty() ? 0 : $subtotal + $shippingFee, 0, ',', '.') }}</span>
            </div>
            @if($items->isNotEmpty())
                <a href="{{ route('shop.checkout') }}" class="btn btn-halopaw-mint w-100 py-2">Lanjut ke Checkout</a>
            @endif
        </div>
    </div>
</div>
@endsection
