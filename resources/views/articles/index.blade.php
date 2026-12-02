@extends('layouts.app')

@section('title', 'Artikel & Edukasi Kesehatan Hewan – HALOPAW')

@section('content')
<div class="hp-page-header">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-md-6">
                <div class="hp-eyebrow mb-2"><i class="bi bi-journal-medical text-success"></i><span>Pet Health Library</span></div>
                <h1 class="fw-bold mb-1" style="color: #0F4C3A;">Artikel Kesehatan &amp; Perawatan Hewan</h1>
                <p class="text-muted small mb-0">Panduan tepercaya dari tim dokter hewan HALOPAW untuk kucing, anjing, dan kelinci.</p>
            </div>
            <div class="col-md-6">
                <form action="{{ route('articles.index') }}" method="GET" class="hp-search-box d-flex align-items-center gap-2">
                    @if(request('hewan'))
                        <input type="hidden" name="hewan" value="{{ request('hewan') }}">
                    @endif
                    <i class="bi bi-search text-success ms-2"></i>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control border-0 shadow-none bg-transparent" placeholder="Cari topik: ear mites, kutu, steril, vaksin...">
                    <button type="submit" class="btn btn-hp-primary px-4">Cari</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="d-flex flex-wrap align-items-center gap-2 mb-4 small">
        <span class="text-muted fw-semibold"><i class="bi bi-funnel me-1"></i>Topik Hewan:</span>
        @foreach(['' => 'Semua', 'Kucing' => 'Kucing', 'Anjing' => 'Anjing', 'Kelinci' => 'Kelinci'] as $spVal => $spLabel)
            <a href="{{ route('articles.index', array_filter(['hewan' => $spVal ?: null, 'q' => request('q')])) }}"
               class="btn btn-sm rounded-pill py-1 px-3 {{ request('hewan', '') === $spVal ? 'btn-hp-mint' : 'btn-outline-secondary' }}">
                {{ $spLabel }}
            </a>
        @endforeach
    </div>

    <div class="row g-2 g-md-4">
        @forelse($articles as $article)
            <div class="col-6 col-md-6 col-lg-4">
                <div class="card-hp p-2 p-sm-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex flex-wrap gap-1 mb-2">
                            <span class="badge bg-success-subtle text-success" style="font-size: 0.64rem;">{{ $article->category }}</span>
                            @if($article->target_species)
                                <span class="badge bg-info-subtle text-info">{{ $article->target_species }}</span>
                            @endif
                        </div>
                        <h5 class="fw-bold mb-2">
                            <a href="{{ route('articles.show', $article->slug) }}" class="text-decoration-none text-dark">{{ $article->title }}</a>
                        </h5>
                        <p class="small text-muted mb-3">{{ $article->summary }}</p>
                    </div>
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center small">
                        <span class="text-muted">{{ $article->author?->name ?? 'Tim Medis HALOPAW' }}</span>
                        <a href="{{ route('articles.show', $article->slug) }}" class="fw-bold text-success text-decoration-none">Baca <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-journal-x fs-1 d-block mb-2"></i>
                Belum ada artikel yang cocok dengan pencarian Anda.
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $articles->links() }}</div>
</div>
@endsection
