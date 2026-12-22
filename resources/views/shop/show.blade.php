@extends('layouts.app')

@section('title', $product->name . ' – Pet Shop HALOPAW')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">Pet Shop</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-md-5">
            @php
                $svgMap = [
                    'makanan-hewan' => 'images/prod-food.svg',
                    'snack-treats' => 'images/prod-snack.svg',
                    'obat-vitamin' => 'images/prod-med.svg',
                    'perlengkapan-hewan' => 'images/prod-gear.svg',
                ];
                $productImg = asset($product->image ?: ($svgMap[$product->category?->slug] ?? 'images/prod-food.svg')) . '?v=20261222';
            @endphp
            <div class="card-hp hp-no-shadow p-4 d-flex align-items-center justify-content-center" style="min-height: 320px; background-color: #FFFFFF;">
                <img src="{{ $productImg }}" alt="{{ $product->name }}" fetchpriority="high" decoding="async" class="img-fluid rounded-3" style="cursor: zoom-in; max-height: 290px; object-fit: contain;" data-bs-toggle="modal" data-bs-target="#productLightbox">
            </div>
            <div class="text-center small text-muted mt-2"><i class="bi bi-zoom-in me-1"></i>Klik gambar untuk memperbesar</div>
        </div>
        <div class="col-md-7">
            <div class="d-flex flex-wrap gap-1 mb-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $product->category?->name }}</span>
                @if($product->target_species)
                    <span class="badge bg-info-subtle text-info border border-info-subtle">Target: {{ $product->target_species }}</span>
                @endif
                @if($product->requires_prescription)
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle"><i class="bi bi-file-medical me-1"></i>Perlu Resep Dokter</span>
                @endif
            </div>
            <h2 class="fw-bold mb-2" style="color: #0F4C3A;">{{ $product->name }}</h2>
            <div class="small text-muted mb-2">
                SKU: {{ $product->sku }} &bull; Berat: {{ $product->weight_grams }}g
                @if($product->expired_at)
                    &bull; Exp: {{ $product->expired_at->format('M Y') }}
                @endif
            </div>
            <div class="small mb-3">
                <span class="text-warning"><i class="bi bi-star-fill me-1"></i>{{ $avgRating ? number_format($avgRating, 1) : 'Belum ada rating' }}</span>
                <span class="text-muted ms-1">({{ $reviews->count() }} ulasan)</span>
            </div>
            <h3 class="fw-bold text-success mb-4">Rp{{ number_format($product->price, 0, ',', '.') }}</h3>
            <p class="text-secondary mb-3">{{ $product->description }}</p>
            @if($product->dosage_info)
                <div class="p-3 rounded-3 bg-light border small mb-3">
                    <strong style="color: #0F4C3A;"><i class="bi bi-capsule me-1"></i>Aturan Pakai:</strong> {{ $product->dosage_info }}
                </div>
            @endif

            <div class="mb-4">
                <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                    {{ $product->stock > 0 ? 'Tersedia: ' . $product->stock . ' pcs' : 'Stok Habis' }}
                </span>
            </div>

            @auth
                @if($product->requires_prescription && ! ($hasPrescription ?? false))
                    <div class="alert alert-warning py-2 px-3 small mb-3" style="max-width: 460px;">
                        <i class="bi bi-file-medical me-1"></i>Produk ini memerlukan <strong>resep dokter hewan</strong>. Konsultasikan kondisi hewan Anda terlebih dahulu untuk mendapatkan resep.
                    </div>
                @endif
                <div class="d-flex flex-wrap gap-2 align-items-center" style="max-width: 460px;">
                    @if($product->requires_prescription && ! ($hasPrescription ?? false))
                        <a href="{{ route('customer.consultations.create') }}" class="btn btn-hp-primary flex-fill">
                            <i class="bi bi-chat-dots me-1"></i>Konsultasi Dokter untuk Resep
                        </a>
                    @else
                        <form action="{{ route('shop.cart.add', $product->id) }}" method="POST" class="d-flex gap-2 align-items-center flex-fill">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}" class="form-control" style="width: 90px;">
                            <button type="submit" class="btn btn-hp-mint flex-fill" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                <i class="bi bi-cart-plus me-1"></i>Tambah ke Keranjang
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('shop.wishlist.toggle', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn {{ !empty($isWishlisted) ? 'btn-danger' : 'btn-outline-danger' }}">
                            <i class="bi {{ !empty($isWishlisted) ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-hp-primary">Masuk untuk Membeli</a>
            @endauth
        </div>
    </div>

    <hr class="my-5">
    <div class="row g-4 mb-5">
        <div class="col-lg-7">
            <h4 class="fw-bold mb-3" style="color: #0F4C3A;">Ulasan Pembeli ({{ $reviews->count() }})</h4>
            @forelse($reviews as $rev)
                <div class="card-hp p-3 mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="small">{{ $rev->user->name }}</strong>
                        <span class="text-warning small">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $rev->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </span>
                    </div>
                    <p class="small text-muted mb-1">{{ $rev->comment ?: 'Produk sangat memuaskan.' }}</p>
                    <small class="text-secondary">{{ $rev->created_at->diffForHumans() }}</small>
                </div>
            @empty
                <p class="small text-muted">Belum ada ulasan untuk produk ini.</p>
            @endforelse
        </div>
        <div class="col-lg-5">
            <div class="card-hp p-4">
                <h6 class="fw-bold mb-3">Tulis Ulasan Produk</h6>
                @auth
                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="reviewable_type" value="product">
                        <input type="hidden" name="reviewable_id" value="{{ $product->id }}">
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Rating</label>
                            <select name="rating" class="form-select form-select-sm" required>
                                <option value="5">5 Bintang – Sangat Bagus</option>
                                <option value="4">4 Bintang – Bagus</option>
                                <option value="3">3 Bintang – Cukup</option>
                                <option value="2">2 Bintang – Kurang</option>
                                <option value="1">1 Bintang – Buruk</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Komentar</label>
                            <textarea name="comment" rows="2" class="form-control form-control-sm" placeholder="Bagikan pengalaman Anda..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-sm btn-hp-mint w-100">Kirim Ulasan</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-hp-outline w-100">Masuk untuk Memberi Ulasan</a>
                @endauth
            </div>
        </div>
    </div>

    @if($related->isNotEmpty())
        <hr class="my-5">
        <h4 class="fw-bold mb-3" style="color: #0F4C3A;">Produk Terkait</h4>
        <div class="row g-4">
            @foreach($related as $item)
                <div class="col-md-3">
                    <div class="card-hp p-3 h-100">
                        <h6 class="fw-bold mb-1">{{ $item->name }}</h6>
                        <div class="text-success fw-bold small mb-2">Rp{{ number_format($item->price, 0, ',', '.') }}</div>
                        <a href="{{ route('shop.show', $item->slug) }}" class="btn btn-sm btn-hp-outline w-100">Detail</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Product Lightbox Modal -->
<div class="modal fade" id="productLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-transparent">
            <div class="modal-body text-center p-0 position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                <img src="{{ $productImg }}" alt="{{ $product->name }}" class="img-fluid rounded-4 shadow-lg bg-white p-2">
            </div>
        </div>
    </div>
</div>
@endsection
