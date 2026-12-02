@extends('layouts.dashboard')

@section('title', 'Dashboard Admin Klinik')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1" style="color: #0F4C3A;">Pusat Operasional Klinik HALOPAW</h3>
    <p class="text-muted small mb-0">Kelola janji temu medis, grooming, pet hotel, homecare, pesanan pet shop, dan promo.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="card-halopaw p-3"><div class="small text-muted">Janji Temu Baru</div><div class="fs-4 fw-bold text-success">{{ $stats['pending_appointments'] }}</div></div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-halopaw p-3"><div class="small text-muted">Grooming Baru</div><div class="fs-4 fw-bold text-dark">{{ $stats['pending_groomings'] }}</div></div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-halopaw p-3"><div class="small text-muted">Pet Hotel Aktif</div><div class="fs-4 fw-bold text-dark">{{ $stats['pending_hotels'] }}</div></div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-halopaw p-3"><div class="small text-muted">Homecare Baru</div><div class="fs-4 fw-bold text-dark">{{ $stats['pending_homecares'] }}</div></div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-halopaw p-3"><div class="small text-muted">Order Diproses</div><div class="fs-4 fw-bold text-dark">{{ $stats['pending_orders'] }}</div></div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-halopaw p-3"><div class="small text-muted">Total Produk</div><div class="fs-4 fw-bold text-success">{{ $stats['total_products'] }}</div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-halopaw p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Pesanan Pet Shop Terbaru</h5>
                <a href="{{ route('admin.orders') }}" class="btn btn-sm btn-outline-success">Kelola</a>
            </div>
            @foreach($recentOrders as $o)
                <div class="d-flex justify-content-between py-2 border-bottom small">
                    <div><strong>{{ $o->order_number }}</strong> – {{ $o->user->name }}</div>
                    <span class="badge bg-success-subtle text-success">{{ strtoupper($o->status) }}</span>
                </div>
            @endforeach
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-halopaw p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Booking Klinik Terbaru</h5>
                <a href="{{ route('admin.appointments') }}" class="btn btn-sm btn-outline-success">Kelola</a>
            </div>
            @foreach($recentAppointments as $a)
                <div class="d-flex justify-content-between py-2 border-bottom small">
                    <div><strong>{{ $a->booking_code }}</strong> – {{ $a->service_type }} ({{ $a->pet->name }})</div>
                    <span class="badge bg-success-subtle text-success">{{ strtoupper($a->status) }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="card-halopaw p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 text-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>Peringatan Stok Menipis (&le; 20)</h6>
                <a href="{{ route('admin.products') }}" class="small text-success fw-semibold">Kelola Produk</a>
            </div>
            @forelse($lowStockProducts as $prod)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                    <div>
                        <div class="fw-semibold">{{ $prod->name }}</div>
                        <div class="text-muted">SKU: {{ $prod->sku }}</div>
                    </div>
                    <span class="badge {{ $prod->stock <= 5 ? 'bg-danger' : 'bg-warning text-dark' }}">
                        Sisa {{ $prod->stock }}
                    </span>
                </div>
            @empty
                <div class="text-muted small py-2">Semua stok produk Pet Shop dalam kondisi aman.</div>
            @endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-halopaw p-3">
            <h6 class="fw-bold mb-3" style="color: #0F4C3A;"><i class="bi bi-bar-chart-fill me-1"></i>Layanan Klinik Terpopuler</h6>
            @forelse($popularServices as $svc)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                    <span class="fw-semibold">{{ $svc->service_type }}</span>
                    <span class="badge bg-success-subtle text-success">{{ $svc->total }} Booking</span>
                </div>
            @empty
                <div class="text-muted small py-2">Belum ada data layanan klinik.</div>
            @endforelse
        </div>
    </div>
</div>

@if($upcomingReminders->isNotEmpty())
<div class="card-halopaw p-3 mt-3">
    <h6 class="fw-bold mb-3" style="color: #0F4C3A;"><i class="bi bi-bell-fill text-warning me-1"></i>Pengingat Jadwal Vaksin &amp; Kontrol Pasien (14 Hari Ke Depan)</h6>
    <div class="row g-2">
        @foreach($upcomingReminders as $rem)
            <div class="col-md-6">
                <div class="p-2 border rounded-3 d-flex justify-content-between align-items-center small">
                    <div>
                        <strong>{{ $rem->pet?->name }}</strong> ({{ $rem->pet?->owner?->name }}) &ndash; {{ $rem->record_type }}
                        <div class="text-muted">{{ $rem->title }}</div>
                    </div>
                    <span class="badge bg-warning text-dark">{{ \Carbon\Carbon::parse($rem->next_visit_date)->format('d M Y') }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection
