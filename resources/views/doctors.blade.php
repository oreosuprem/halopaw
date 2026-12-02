@extends('layouts.app')

@section('title', 'Dokter Hewan – HALOPAW')

@section('content')
<div class="hp-page-header">
    <div class="container">
        <div class="hp-eyebrow mb-2"><i class="bi bi-shield-check text-success"></i><span>Dokter Hewan Ber-SIP</span></div>
        <h1 class="fw-bold mb-1" style="color: #0F4C3A;">Tim Dokter Hewan HALOPAW</h1>
        <p class="text-muted mb-0">Seluruh dokter hewan kami memiliki Surat Izin Praktik (SIP) resmi dan siap membantu kesehatan hewan kesayangan Anda.</p>
    </div>
</div>
<div class="container py-4">

    <div class="row g-4">
        @foreach($doctors as $doc)
            @php
                $docReviews = ($reviewsByDoctor ?? collect())->get($doc->id, collect());
                $docAvg = $docReviews->avg('rating');
            @endphp
            <div class="{{ $doctors->count() === 1 ? 'col-md-8 col-lg-5' : 'col-md-6 col-lg-4' }}">
                <div class="card-hp p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                            @if($doc->avatar)
                                <img src="{{ asset($doc->avatar) }}" alt="{{ $doc->name }}" loading="lazy" decoding="async" class="rounded-circle flex-shrink-0 border border-2 border-success-subtle bg-white" style="width: 80px; height: 80px; object-fit: contain; object-position: center center;">
                            @else
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0" style="width: 76px; height: 76px; background-color: #0F4C3A; font-size: 1.25rem;">
                                    {{ substr($doc->name, 0, 2) }}
                                </div>
                            @endif
                            <div>
                                <h5 class="fw-bold mb-0">{{ $doc->name }}</h5>
                                <div class="small text-success fw-semibold">{{ $doc->doctorProfile?->specialization }}</div>
                                <div class="small text-warning mt-1">
                                    <i class="bi bi-star-fill"></i> {{ $docAvg ? number_format($docAvg, 1) : 'Baru' }}
                                    <span class="text-muted">({{ $docReviews->count() }} ulasan)</span>
                                </div>
                            </div>
                        </div>
                        <p class="small text-muted">{{ $doc->doctorProfile?->bio }}</p>
                        <ul class="list-unstyled small text-secondary d-flex flex-column gap-1 mb-3">
                            <li><i class="bi bi-mortarboard me-2 text-success"></i>{{ $doc->doctorProfile?->education ?? 'Kedokteran Hewan' }}</li>
                            <li><i class="bi bi-card-text me-2 text-success"></i>{{ $doc->doctorProfile?->sip_number }}</li>
                            <li><i class="bi bi-calendar3 me-2 text-success"></i>{{ $doc->doctorProfile?->schedule_days }} ({{ $doc->doctorProfile?->schedule_hours }})</li>
                            <li><i class="bi bi-cash-coin me-2 text-success"></i>Konsultasi Online: Rp{{ number_format($doc->doctorProfile?->consultation_fee ?? 50000, 0, ',', '.') }}</li>
                        </ul>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex gap-2">
                            <a href="{{ route('customer.consultations.create') }}" class="btn btn-sm btn-hp-mint flex-fill">Chat Dokter</a>
                            <a href="{{ route('customer.appointments.create') }}" class="btn btn-sm btn-hp-primary flex-fill">Booking Klinik</a>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#docReviewModal{{ $doc->id }}">
                            <i class="bi bi-star me-1"></i>Ulasan ({{ $docReviews->count() }})
                        </button>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="docReviewModal{{ $doc->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Ulasan {{ $doc->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @forelse($docReviews as $rev)
                                <div class="border-bottom pb-2 mb-2 small">
                                    <div class="d-flex justify-content-between">
                                        <strong>{{ $rev->user->name }}</strong>
                                        <span class="text-warning">{{ $rev->rating }} <i class="bi bi-star-fill"></i></span>
                                    </div>
                                    <div class="text-muted">{{ $rev->comment }}</div>
                                </div>
                            @empty
                                <p class="small text-muted">Belum ada ulasan untuk dokter ini.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
