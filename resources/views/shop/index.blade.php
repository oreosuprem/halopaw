@extends('layouts.app')

@section('title', 'Pet Shop – HALOPAW')

@section('content')
<div class="hp-page-header">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-md-5">
                <div class="hp-eyebrow mb-2"><i class="bi bi-bag-heart-fill text-success"></i><span>Apotek &amp; Pet Shop</span></div>
                <h1 class="fw-bold mb-1" style="color: #0F4C3A;">HALOPAW Pet Shop</h1>
                <p class="text-muted small mb-0">Makanan, snack, obat, vitamin, dan perlengkapan pilihan untuk hewan kesayangan Anda.</p>
            </div>
            <div class="col-md-7">
                <form action="{{ route('shop.index') }}" method="GET" class="hp-search-box row g-2 align-items-center m-0">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    @if(request('hewan'))
                        <input type="hidden" name="hewan" value="{{ request('hewan') }}">
                    @endif
                    <div class="col-12 col-sm-7">
                        <input type="text" name="cari" value="{{ request('cari') }}" class="form-control border-0 shadow-none bg-transparent" placeholder="Cari obat, vitamin, pakan, pasir...">
                    </div>
                    <div class="col-8 col-sm-3">
                        <select name="urutkan" class="form-select border-0 bg-light" onchange="this.form.submit()">
                            <option value="" {{ !request('urutkan') ? 'selected' : '' }}>Urutkan: Pilihan</option>
                            <option value="termurah" {{ request('urutkan') === 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                            <option value="termahal" {{ request('urutkan') === 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
                            <option value="terbaru" {{ request('urutkan') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        </select>
                    </div>
                    <div class="col-4 col-sm-2 d-grid">
                        <button class="btn btn-hp-primary" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="container py-4">

    <div class="hp-pill-scroll mb-2">
        <a href="{{ route('shop.index', ['hewan' => request('hewan'), 'cari' => request('cari'), 'urutkan' => request('urutkan')]) }}" class="btn btn-sm rounded-pill px-3 {{ !request('kategori') ? 'btn-hp-primary' : 'btn-outline-secondary' }}">Semua Produk</a>
        @foreach($categories as $cat)
            <a href="{{ route('shop.index', ['kategori' => $cat->slug, 'hewan' => request('hewan'), 'cari' => request('cari'), 'urutkan' => request('urutkan')]) }}"
               class="btn btn-sm rounded-pill px-3 {{ request('kategori') === $cat->slug ? 'btn-hp-primary' : 'btn-outline-secondary' }}">
                <i class="bi {{ $cat->icon }} me-1"></i>{{ $cat->name }} ({{ $cat->products_count }})
            </a>
        @endforeach
    </div>
    <div class="hp-pill-scroll align-items-center mb-4 small">
        <span class="text-muted fw-semibold"><i class="bi bi-funnel me-1"></i>Target Hewan:</span>
        @foreach(['' => 'Semua', 'Kucing' => 'Kucing', 'Anjing' => 'Anjing', 'Kelinci' => 'Kelinci'] as $spVal => $spLabel)
            <a href="{{ route('shop.index', array_filter(['kategori' => request('kategori'), 'hewan' => $spVal ?: null, 'cari' => request('cari'), 'urutkan' => request('urutkan')])) }}"
               class="btn btn-sm rounded-pill py-1 px-3 {{ request('hewan', '') === $spVal ? 'btn-hp-mint' : 'btn-outline-secondary' }}">
                {{ $spLabel }}
            </a>
        @endforeach
    </div>

    @php
        $svgMap = [
            'makanan-hewan' => 'images/prod-food.svg',
            'snack-treats' => 'images/prod-snack.svg',
            'obat-vitamin' => 'images/prod-med.svg',
            'perlengkapan-hewan' => 'images/prod-gear.svg',
        ];
    @endphp

    <div class="row g-2 g-md-4">
        @forelse($products as $product)
            @php $fallbackSvg = $svgMap[$product->category?->slug] ?? 'images/prod-food.svg'; @endphp
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card-hp hp-no-shadow p-2 p-md-3 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="rounded-4 d-flex align-items-center justify-content-center mb-2 mb-md-3 position-relative overflow-hidden p-2" style="aspect-ratio: 1 / 1; background-color: #FFFFFF; border: 1px solid #EEF2F0;">
                            <img src="{{ asset($product->image ?: $fallbackSvg) }}?v=20261222" alt="{{ $product->name }}" loading="lazy" decoding="async" class="w-100 h-100 d-block" style="object-fit: contain;">
                            @if($product->is_featured)
                                <span class="badge bg-success position-absolute top-0 start-0 m-1 m-md-2" style="font-size: 0.62rem;">Unggulan</span>
                            @endif
                            @if($product->stock > 0 && $product->stock <= 5)
                                <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-1 m-md-2" style="font-size: 0.62rem;">Stok Menipis</span>
                            @endif
                        </div>
                        <div class="d-flex flex-wrap gap-1 mb-1">
                            <span class="badge bg-light text-dark border" style="font-size: 0.62rem;">{{ $product->category?->name }}</span>
                            @if($product->target_species)
                                <span class="badge bg-info-subtle text-info border border-info-subtle d-none d-sm-inline-block" style="font-size: 0.62rem;">{{ $product->target_species }}</span>
                            @endif
                            @if($product->requires_prescription)
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 0.62rem;"><i class="bi bi-file-medical me-1"></i>Resep</span>
                            @endif
                        </div>
                        <h6 class="fw-bold mb-1" style="font-size: 0.82rem; line-height: 1.3;">
                            <a href="{{ route('shop.show', $product->slug) }}" class="text-decoration-none text-dark">{{ $product->name }}</a>
                        </h6>
                        <p class="small text-muted mb-2 d-none d-md-block">{{ Str::limit($product->description, 60) }}</p>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2 gap-1">
                            <span class="fw-bold text-success" style="font-size: 0.88rem;">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                            <span class="text-muted text-nowrap" style="font-size: 0.72rem;">Stok: {{ $product->stock }}</span>
                        </div>
                        @auth
                            <div class="d-flex gap-1 gap-sm-2">
                                <form action="{{ route('shop.cart.add', $product->id) }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-hp-mint w-100 py-1 px-2 text-nowrap" style="font-size: 0.75rem;" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                        <i class="bi bi-cart-plus me-1"></i>@if($product->stock < 1)Habis@else<span class="d-none d-sm-inline">Tambah ke Keranjang</span><span class="d-sm-none">Keranjang</span>@endif
                                    </button>
                                </form>
                                <form action="{{ route('shop.wishlist.toggle', $product->id) }}" method="POST">
                                    @csrf
                                    @php($liked = in_array($product->id, $wishlistedIds ?? [], true))
                                    <button type="submit" class="btn btn-sm py-1 px-2 {{ $liked ? 'btn-danger' : 'btn-outline-danger' }}" style="font-size: 0.75rem;" title="Wishlist">
                                        <i class="bi {{ $liked ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                    </button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-sm btn-hp-outline w-100 py-1" style="font-size: 0.75rem;">Masuk untuk Beli</a>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
                Produk tidak ditemukan.
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
