@extends('layouts.app')

@section('title', 'Wishlist Produk – HALOPAW Pet Shop')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2 class="fw-bold mb-1" style="color: #0F4C3A;">Wishlist Produk Favorit</h2>
            <p class="small text-muted mb-0">Simpan kebutuhan hewan kesayangan Anda untuk dibeli kapan saja.</p>
        </div>
        <a href="{{ route('shop.index') }}" class="btn btn-outline-success">Kembali ke Pet Shop</a>
    </div>

    <div class="row g-4">
        @forelse($items as $wish)
            @php($product = $wish->product)
            @if($product)
                <div class="col-md-6 col-lg-3">
                    <div class="card-hp h-100 d-flex flex-column overflow-hidden">
                        <a href="{{ route('shop.show', $product->slug) }}">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-100" style="height: 190px; object-fit: cover;">
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <span class="badge bg-success-subtle text-success align-self-start mb-2">{{ $product->category?->name }}</span>
                            <h6 class="fw-bold mb-1">
                                <a href="{{ route('shop.show', $product->slug) }}" class="text-decoration-none text-dark">{{ $product->name }}</a>
                            </h6>
                            <div class="fw-bold text-success mb-3">Rp{{ number_format($product->price, 0, ',', '.') }}</div>

                            <div class="mt-auto d-flex gap-2">
                                <form action="{{ route('shop.cart.add', $product->id) }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-hp-primary w-100" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                        {{ $product->stock > 0 ? '+ Keranjang' : 'Stok Habis' }}
                                    </button>
                                </form>
                                <form action="{{ route('shop.wishlist.toggle', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus dari Wishlist">
                                        <i class="bi bi-heart-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div class="col-12">
                <div class="card-hp p-5 text-center">
                    <p class="text-muted mb-3">Wishlist Anda masih kosong.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-hp-primary px-4">Jelajahi Produk Pet Shop</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
