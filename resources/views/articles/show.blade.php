@extends('layouts.app')

@section('title', $article->title . ' – HALOPAW')

@section('content')
<div class="container py-5" style="max-width: 960px;">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('articles.index') }}">Artikel Kesehatan</a></li>
            <li class="breadcrumb-item active">{{ Str::limit($article->title, 45) }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <article class="bg-white border rounded-4 p-4 p-md-5 shadow-sm">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge bg-success-subtle text-success">{{ $article->category }}</span>
                    @if($article->target_species)
                        <span class="badge bg-info-subtle text-info">{{ $article->target_species }}</span>
                    @endif
                </div>
                <h1 class="fw-bold mb-3" style="color: #0F4C3A;">{{ $article->title }}</h1>
                <div class="small text-muted mb-4 pb-3 border-bottom d-flex flex-wrap gap-3">
                    <span><i class="bi bi-person-check text-success me-1"></i>Ditinjau oleh {{ $article->author?->name ?? 'Tim Dokter HALOPAW' }}</span>
                    <span><i class="bi bi-calendar3 text-success me-1"></i>{{ optional($article->published_at ?? $article->created_at)->format('d M Y') }}</span>
                </div>
                <p class="lead fs-6 fw-semibold text-dark mb-4">{{ $article->summary }}</p>
                <div class="text-secondary" style="line-height: 1.85;">
                    {!! nl2br(e($article->content)) !!}
                </div>
            </article>
        </div>

        <div class="col-lg-4">
            <div class="card-hp p-4 mb-4">
                <h6 class="fw-bold mb-2" style="color: #0F4C3A;">Butuh Bantuan Dokter Hewan?</h6>
                <p class="small text-muted mb-3">Jika anabul mengalami gejala serupa, konsultasikan langsung dengan dokter ber-SIP kami.</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('customer.consultations.create') }}" class="btn btn-hp-mint btn-sm">
                        <i class="bi bi-chat-dots me-1"></i>Chat Dokter Sekarang
                    </a>
                    <a href="{{ route('customer.appointments.create') }}" class="btn btn-hp-primary btn-sm">
                        <i class="bi bi-calendar-check me-1"></i>Booking Janji Klinik
                    </a>
                </div>
            </div>

            @if($article->relatedProduct)
                <div class="card-hp p-4 mb-4">
                    <div class="small fw-bold text-success mb-2"><i class="bi bi-bag-heart me-1"></i>Rekomendasi Pet Shop</div>
                    @if($article->relatedProduct->image)
                        <img src="{{ asset($article->relatedProduct->image) }}" alt="{{ $article->relatedProduct->name }}" class="img-fluid rounded border p-2 mb-2 bg-white" style="max-height: 130px; width: 100%; object-fit: contain;">
                    @endif
                    <div class="fw-bold small mb-1">{{ $article->relatedProduct->name }}</div>
                    <div class="fw-bold text-success mb-2">Rp{{ number_format($article->relatedProduct->price, 0, ',', '.') }}</div>
                    <a href="{{ route('shop.show', $article->relatedProduct->slug) }}" class="btn btn-sm btn-outline-success w-100">Lihat Produk</a>
                </div>
            @endif

            @if($relatedArticles->isNotEmpty())
                <div class="card-hp p-4">
                    <h6 class="fw-bold mb-3" style="color: #0F4C3A;">Artikel Lainnya</h6>
                    @foreach($relatedArticles as $rel)
                        <div class="pb-2 mb-2 border-bottom small">
                            <a href="{{ route('articles.show', $rel->slug) }}" class="fw-semibold text-decoration-none text-dark d-block">{{ $rel->title }}</a>
                            <span class="text-muted">{{ $rel->category }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
