@extends('layouts.dashboard')

@section('title', 'Laporan Keuangan & Omset')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Laporan Keuangan &amp; Omset HALOPAW</h3>
    <div class="d-flex flex-wrap gap-2 no-print">
        @foreach(['semua' => 'Semua', 'hari_ini' => 'Hari Ini', '7_hari' => '7 Hari', 'bulan_ini' => 'Bulan Ini'] as $key => $label)
            <a href="{{ route('superadmin.reports', ['periode' => $key]) }}"
               class="btn btn-sm {{ ($periode ?? 'semua') === $key ? 'btn-halopaw-primary' : 'btn-outline-secondary' }}">
                {{ $label }}
            </a>
        @endforeach
        <a href="{{ route('superadmin.reports.csv', ['periode' => $periode ?? 'semua']) }}" class="btn btn-sm btn-halopaw-mint">
            <i class="bi bi-download me-1"></i>Export CSV
        </a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-printer me-1"></i>Cetak / PDF
        </button>
    </div>
</div>

<div class="card-halopaw p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Rincian Pendapatan per Unit Layanan</h5>
        <span class="fs-5 fw-bold text-success">Total: Rp{{ number_format($totalRevenue, 0, ',', '.') }}</span>
    </div>
    <div class="row g-3 mb-4">
        @foreach($revenues as $unit => $amount)
            <div class="col-md-4">
                <div class="p-3 rounded-3 bg-light border">
                    <div class="small text-muted">{{ $unit }}</div>
                    <div class="fs-5 fw-bold text-dark">Rp{{ number_format($amount, 0, ',', '.') }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4 pt-3 border-top">
        <div class="col-lg-6">
            <h6 class="fw-bold mb-3">Grafik Perbandingan Pendapatan Unit</h6>
            <div style="height: 260px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <h6 class="fw-bold mb-3">Tren Pendapatan 6 Bulan Terakhir</h6>
            <div style="height: 260px;">
                <canvas id="monthlyTrendChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card-halopaw p-4 h-100">
            <h5 class="fw-bold mb-3" style="color: #0F4C3A;">Performa Dokter Hewan</h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Dokter</th>
                            <th class="text-center">Klinik</th>
                            <th class="text-center">Homecare</th>
                            <th class="text-center">Chat</th>
                            <th class="text-end">Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($doctorPerformance as $doc)
                            <tr>
                                <td class="fw-semibold">{{ $doc->name }}</td>
                                <td class="text-center">{{ $doc->doctor_appointments_count }}</td>
                                <td class="text-center">{{ $doc->doctor_homecares_count }}</td>
                                <td class="text-center">{{ $doc->doctor_consultations_count }}</td>
                                <td class="text-end text-warning fw-bold">
                                    {{ $doc->avg_rating > 0 ? $doc->avg_rating . ' ★' : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-halopaw p-4 h-100">
            <h5 class="fw-bold mb-3" style="color: #0F4C3A;">Top 5 Produk Pet Shop Terlaris</h5>
            @forelse($topProducts as $tp)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                    <div>
                        <div class="fw-semibold">{{ $tp->product_name }}</div>
                        <div class="text-muted">{{ $tp->total_qty }} terjual</div>
                    </div>
                    <strong class="text-success">Rp{{ number_format($tp->total_sales, 0, ',', '.') }}</strong>
                </div>
            @empty
                <p class="small text-muted mb-0">Belum ada data penjualan produk.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="card-halopaw p-4">
    <h5 class="fw-bold mb-3">Transaksi Pet Shop Terbaru</h5>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $o)
                    <tr>
                        <td class="fw-bold">{{ $o->order_number }}</td>
                        <td>{{ $o->user->name }}</td>
                        <td class="text-success fw-bold">Rp{{ number_format($o->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-success-subtle text-success">{{ strtoupper($o->status) }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('revenueChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($revenues)) !!},
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: {!! json_encode(array_values($revenues)) !!},
                    backgroundColor: ['#0F4C3A', '#10B981', '#34D399', '#059669', '#6EE7B7', '#047857'],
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
                            callback: value => 'Rp' + Number(value).toLocaleString('id-ID')
                        }
                    }
                }
            }
        });
    }

    const trendCtx = document.getElementById('monthlyTrendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyTrend['labels'] ?? []) !!},
                datasets: [{
                    label: 'Omset Bulanan (Rp)',
                    data: {!! json_encode($monthlyTrend['values'] ?? []) !!},
                    borderColor: '#0F4C3A',
                    backgroundColor: 'rgba(16, 185, 129, 0.14)',
                    fill: true,
                    tension: 0.3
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
                            callback: value => 'Rp' + Number(value).toLocaleString('id-ID')
                        }
                    }
                }
            }
        });
    }
</script>
@endsection
