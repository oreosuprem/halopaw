@extends('layouts.dashboard')

@section('title', 'Rekam Medis & Vaksinasi')

@section('styles')
<style>
    .medical-timeline {
        position: relative;
        padding-left: 1.75rem;
        border-left: 2px solid #A7F3D0;
    }
    .timeline-item {
        position: relative;
        margin-bottom: 1.25rem;
    }
    .timeline-dot {
        position: absolute;
        left: -2.25rem;
        top: 1.15rem;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background-color: #10B981;
        border: 3px solid #FFFFFF;
        box-shadow: 0 0 0 2px #10B981;
    }
</style>
@endsection

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1" style="color: #0F4C3A;">Timeline Rekam Medis, Vaksinasi &amp; Tindakan</h3>
        <p class="text-muted small mb-0">Riwayat pemeriksaan dokter, vaksinasi, sterilisasi, dan scaling gigi hewan Anda.</p>
    </div>
    <a href="{{ route('customer.appointments.create') }}" class="btn btn-sm btn-halopaw-mint">+ Jadwalkan Pemeriksaan</a>
</div>

@php
    $upcomingVisit = $records->first(fn ($r) => $r->next_visit_date && $r->next_visit_date->isFuture());
@endphp

@if($upcomingVisit)
    <div class="alert alert-success d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4" style="border-radius: 14px;">
        <div>
            <i class="bi bi-calendar2-heart-fill me-2"></i>
            <strong>Pengingat Jadwal Berikutnya:</strong> {{ $upcomingVisit->pet->name }} ({{ $upcomingVisit->title }}) pada
            <strong>{{ $upcomingVisit->next_visit_date->format('d M Y') }}</strong>.
        </div>
        <a href="{{ route('customer.appointments.create') }}" class="btn btn-sm btn-success">Booking Sekarang</a>
    </div>
@endif

<div class="card-halopaw p-4">
    @if($records->isNotEmpty())
        <div class="medical-timeline">
            @foreach($records as $rec)
                <div class="timeline-item">
                    <span class="timeline-dot"></span>
                    <div class="p-3 border rounded-3 bg-white">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                            <div>
                                <span class="badge bg-success">{{ $rec->record_type }}</span>
                                <span class="fw-bold ms-1">{{ $rec->title }}</span>
                                <span class="text-muted small ms-1">&bull; {{ $rec->pet->name }}</span>
                            </div>
                            <small class="text-muted fw-semibold"><i class="bi bi-calendar3 me-1"></i>{{ $rec->visit_date->format('d M Y') }}</small>
                        </div>
                        <div class="small text-muted mb-2">Dokter: <strong>{{ $rec->doctor?->name ?? '-' }}</strong></div>
                        @if($rec->vaccine_name)<div class="small"><strong>Vaksin:</strong> {{ $rec->vaccine_name }}</div>@endif
                        @if($rec->diagnosis)<div class="small"><strong>Diagnosis:</strong> {{ $rec->diagnosis }}</div>@endif
                        @if($rec->treatment)<div class="small"><strong>Tindakan:</strong> {{ $rec->treatment }}</div>@endif
                        @if($rec->prescription)<div class="small"><strong>Resep:</strong> {{ $rec->prescription }}</div>@endif
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <a href="{{ route('customer.medical.prescription', $rec->id) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-printer me-1"></i>Cetak Resep Digital
                            </a>
                            @if($rec->prescribedProduct)
                                <form action="{{ route('shop.cart.add', $rec->prescribedProduct->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-cart-plus me-1"></i>Beli Obat Resep: {{ $rec->prescribedProduct->name }} (Rp{{ number_format($rec->prescribedProduct->price, 0, ',', '.') }})
                                    </button>
                                </form>
                            @endif
                        </div>
                        @if($rec->next_visit_date)<div class="small text-success mt-2 fw-semibold"><i class="bi bi-bell me-1"></i>Jadwal Kontrol/Vaksin Berikutnya: {{ $rec->next_visit_date->format('d M Y') }}</div>@endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5 text-muted">Belum ada catatan rekam medis.</div>
    @endif

    <div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
