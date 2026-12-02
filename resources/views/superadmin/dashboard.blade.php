@extends('layouts.dashboard')

@section('title', 'Pusat Kendali Owner')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1" style="color: #0F4C3A;">Pusat Kendali Owner</h3>
    <p class="text-muted small mb-0">Ringkasan keseluruhan pengguna, pendapatan seluruh unit layanan, dan kontrol sistem HALOPAW.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="card-halopaw p-3"><div class="small text-muted">Total Pengguna</div><div class="fs-4 fw-bold">{{ $stats['total_users'] }}</div></div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-halopaw p-3"><div class="small text-muted">Pelanggan</div><div class="fs-4 fw-bold text-success">{{ $stats['total_customers'] }}</div></div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-halopaw p-3"><div class="small text-muted">Dokter Hewan</div><div class="fs-4 fw-bold">{{ $stats['total_doctors'] }}</div></div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-halopaw p-3"><div class="small text-muted">Hewan Terdaftar</div><div class="fs-4 fw-bold">{{ $stats['total_pets'] }}</div></div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-halopaw p-3"><div class="small text-muted">Sesi Chat</div><div class="fs-4 fw-bold">{{ $stats['total_consultations'] }}</div></div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-halopaw p-3"><div class="small text-muted">Total Omset</div><div class="fs-5 fw-bold text-success">Rp{{ number_format($stats['total_revenue'], 0, ',', '.') }}</div></div>
    </div>
</div>

<div class="card-halopaw p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0" style="color: #0F4C3A;">Grafik Pendapatan per Unit Layanan</h5>
        <a href="{{ route('superadmin.reports') }}" class="btn btn-sm btn-outline-success">Detail Laporan</a>
    </div>
    <div style="height: 240px;">
        <canvas id="ownerRevenueChart"></canvas>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-halopaw p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Pengguna Terbaru</h5>
                <a href="{{ route('superadmin.users') }}" class="btn btn-sm btn-halopaw-primary">Kelola Pengguna</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentUsers as $u)
                            <tr>
                                <td class="fw-bold">{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td><span class="badge bg-light text-dark border text-uppercase">{{ $u->role === 'super_admin' ? 'OWNER' : strtoupper(str_replace('_', ' ', $u->role)) }}</span></td>
                                <td><span class="badge {{ $u->is_active ? 'bg-success' : 'bg-danger' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-halopaw p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 text-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>Stok Menipis (&le; 5)</h5>
                <a href="{{ route('superadmin.reports') }}" class="small text-success fw-semibold">Lihat Laporan</a>
            </div>
            @forelse($lowStockProducts as $prod)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                    <div>
                        <div class="fw-semibold">{{ $prod->name }}</div>
                        <div class="text-muted">SKU: {{ $prod->sku }}</div>
                    </div>
                    <span class="badge bg-danger">Sisa {{ $prod->stock }}</span>
                </div>
            @empty
                <div class="text-muted small py-2">Semua stok produk Pet Shop di atas ambang batas aman.</div>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('ownerRevenueChart');
    if (!ctx || typeof Chart === 'undefined') return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartData['labels'] ?? []),
            datasets: [{
                label: 'Omset (Rp)',
                data: @json($chartData['values'] ?? []),
                backgroundColor: ['#0F4C3A', '#10B981', '#34D399', '#6EE7B7', '#059669'],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: (v) => 'Rp' + Number(v).toLocaleString('id-ID')
                    }
                }
            }
        }
    });
});
</script>
@endsection
