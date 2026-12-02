@extends('layouts.dashboard')

@section('title', 'Riwayat Lengkap')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Riwayat Booking, Konsultasi &amp; Transaksi</h3>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-halopaw p-4 h-100">
            <h5 class="fw-bold mb-3">Riwayat Klinik &amp; Tindakan ({{ $appointments->count() }})</h5>
            @forelse($appointments as $a)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom py-2 small">
                    <div>
                        <strong>{{ $a->service_type }}</strong> ({{ $a->pet->name }})
                        <div class="text-muted">{{ $a->appointment_date->format('d M Y') }} &bull; {{ $a->booking_code }}</div>
                    </div>
                    <div class="d-flex flex-wrap gap-1 align-items-center">
                        <span class="badge bg-success-subtle text-success">{{ strtoupper($a->status) }}</span>
                        @if(($a->payment_status ?? 'unpaid') !== 'paid' && $a->status !== 'cancelled')
                            <a href="{{ route('payment.show', ['appointment', $a->id]) }}" class="btn btn-sm btn-outline-success py-0 px-2">Bayar</a>
                        @endif
                        <a href="{{ route('customer.booking.receipt', ['appointment', $a->id]) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2">Bukti</a>
                    </div>
                </div>
            @empty
                <p class="small text-muted mb-0">Tidak ada data.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-halopaw p-4 h-100">
            <h5 class="fw-bold mb-3">Riwayat Grooming &amp; Pet Hotel ({{ $groomings->count() + $hotels->count() }})</h5>
            @foreach($groomings as $g)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom py-2 small">
                    <div>
                        <strong>Grooming: {{ $g->package_name }}</strong> ({{ $g->pet->name }})
                        <div class="text-muted">{{ $g->booking_date->format('d M Y') }} &bull; {{ $g->booking_code }}</div>
                    </div>
                    <div class="d-flex flex-wrap gap-1 align-items-center">
                        <span class="badge bg-success-subtle text-success">{{ strtoupper($g->status) }}</span>
                        @if(($g->payment_status ?? 'unpaid') !== 'paid' && $g->status !== 'cancelled')
                            <a href="{{ route('payment.show', ['grooming', $g->id]) }}" class="btn btn-sm btn-outline-success py-0 px-2">Bayar</a>
                        @endif
                        <a href="{{ route('customer.booking.receipt', ['grooming', $g->id]) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2">Bukti</a>
                    </div>
                </div>
            @endforeach
            @foreach($hotels as $h)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom py-2 small">
                    <div>
                        <strong>Pet Hotel: {{ $h->room_type }}</strong> ({{ $h->pet->name }})
                        <div class="text-muted">{{ $h->nights }} malam &bull; {{ $h->booking_code }}</div>
                    </div>
                    <div class="d-flex flex-wrap gap-1 align-items-center">
                        <span class="badge bg-success-subtle text-success">{{ strtoupper($h->status) }}</span>
                        @if(($h->payment_status ?? 'unpaid') !== 'paid' && $h->status !== 'cancelled')
                            <a href="{{ route('payment.show', ['hotel', $h->id]) }}" class="btn btn-sm btn-outline-success py-0 px-2">Bayar</a>
                        @endif
                        <a href="{{ route('customer.booking.receipt', ['hotel', $h->id]) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2">Bukti</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-halopaw p-4 h-100">
            <h5 class="fw-bold mb-3">Riwayat Homecare &amp; Konsultasi ({{ $homecares->count() + $consultations->count() }})</h5>
            @foreach($homecares as $hc)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom py-2 small">
                    <div>
                        <strong>Homecare: {{ $hc->service_name }}</strong>
                        <div class="text-muted">{{ $hc->visit_date->format('d M Y') }} &bull; {{ $hc->booking_code }}</div>
                    </div>
                    <div class="d-flex flex-wrap gap-1 align-items-center">
                        <span class="badge bg-success-subtle text-success">{{ strtoupper($hc->status) }}</span>
                        @if(($hc->payment_status ?? 'unpaid') !== 'paid' && $hc->status !== 'cancelled')
                            <a href="{{ route('payment.show', ['homecare', $hc->id]) }}" class="btn btn-sm btn-outline-success py-0 px-2">Bayar</a>
                        @endif
                        <a href="{{ route('customer.booking.receipt', ['homecare', $hc->id]) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2">Bukti</a>
                    </div>
                </div>
            @endforeach
            @foreach($consultations as $c)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom py-2 small">
                    <div>
                        <strong>Chat: {{ $c->topic }}</strong>
                        <div class="text-muted">{{ $c->doctor->name }} &bull; {{ $c->consultation_code }}</div>
                    </div>
                    <div class="d-flex flex-wrap gap-1 align-items-center">
                        <span class="badge bg-secondary">{{ strtoupper($c->status) }}</span>
                        @if(($c->payment_status ?? 'unpaid') !== 'paid' && ($c->fee ?? 0) > 0)
                            <a href="{{ route('payment.show', ['consultation', $c->id]) }}" class="btn btn-sm btn-outline-success py-0 px-2">Bayar</a>
                        @else
                            <a href="{{ route('customer.consultations.chat', $c->id) }}" class="btn btn-sm btn-outline-dark py-0 px-2">Chat</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-halopaw p-4 h-100">
            <h5 class="fw-bold mb-3">Riwayat Transaksi Pet Shop ({{ $orders->count() }})</h5>
            @forelse($orders as $o)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom py-2 small">
                    <div>
                        <strong>{{ $o->order_number }}</strong>
                        <div class="text-muted">Rp{{ number_format($o->total_amount, 0, ',', '.') }} &bull; {{ strtoupper($o->status) }}</div>
                    </div>
                    <div class="d-flex flex-wrap gap-1 align-items-center">
                        @if(($o->payment_status ?? 'unpaid') !== 'paid' && $o->status !== 'cancelled')
                            <a href="{{ route('payment.show', ['order', $o->id]) }}" class="btn btn-sm btn-outline-success py-0 px-2">Bayar</a>
                        @endif
                        <a href="{{ route('shop.orders.show', $o->id) }}" class="btn btn-sm btn-outline-dark py-0 px-2">Detail</a>
                    </div>
                </div>
            @empty
                <p class="small text-muted mb-0">Tidak ada pesanan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
