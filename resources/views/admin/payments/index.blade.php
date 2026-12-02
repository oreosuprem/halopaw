@extends('layouts.dashboard')

@section('title', 'Pusat Verifikasi Pembayaran & Refund')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1" style="color: #0F4C3A;">Pusat Verifikasi Pembayaran &amp; Refund</h3>
        <p class="small text-muted mb-0">Kelola seluruh pembayaran Pet Shop dan layanan klinik dalam satu tempat.</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <a href="{{ route('admin.payments.csv', request()->query()) }}" class="btn btn-sm btn-outline-success">
            <i class="bi bi-download me-1"></i>Ekspor CSV
        </a>
        <span class="badge bg-warning text-dark px-3 py-2">
            {{ $summary['waiting_count'] ?? $transactions->where('payment_status', 'waiting_verification')->count() }} Menunggu Verifikasi
        </span>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card-halopaw p-3"><div class="small text-muted">Total Pembayaran Lunas</div><div class="fs-5 fw-bold text-success">Rp{{ number_format($summary['total_paid'] ?? 0, 0, ',', '.') }}</div></div>
    </div>
    <div class="col-md-4">
        <div class="card-halopaw p-3"><div class="small text-muted">Menunggu Verifikasi</div><div class="fs-5 fw-bold text-warning">{{ $summary['waiting_count'] ?? 0 }} Transaksi</div></div>
    </div>
    <div class="col-md-4">
        <div class="card-halopaw p-3"><div class="small text-muted">Total Dana Refund</div><div class="fs-5 fw-bold text-secondary">Rp{{ number_format($summary['total_refund'] ?? 0, 0, ',', '.') }}</div></div>
    </div>
</div>

<div class="card-halopaw p-3">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari kode transaksi atau nama pelanggan...">
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select form-select-sm">
                <option value="">-- Semua Jenis Transaksi --</option>
                @foreach(['order' => 'Pet Shop', 'appointment' => 'Janji Temu', 'grooming' => 'Grooming', 'hotel' => 'Pet Hotel', 'homecare' => 'Homecare', 'consultation' => 'Konsultasi Chat'] as $k => $v)
                    <option value="{{ $k }}" {{ request('type') === $k ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="payment_status" class="form-select form-select-sm">
                <option value="">-- Semua Status Pembayaran --</option>
                @foreach(['waiting_verification' => 'Menunggu Verifikasi', 'unpaid' => 'Belum Dibayar', 'paid' => 'Lunas', 'rejected' => 'Ditolak', 'refunded' => 'Refunded'] as $pk => $pv)
                    <option value="{{ $pk }}" {{ request('payment_status') === $pk ? 'selected' : '' }}>{{ $pv }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-halopaw-primary flex-grow-1">Filter</button>
            @if(request()->hasAny(['q', 'type', 'payment_status']))
                <a href="{{ route('admin.payments') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Jenis &amp; Pelanggan</th>
                    <th>Tagihan &amp; Terbayar</th>
                    <th>Kanal / Bukti</th>
                    <th>Status Bayar</th>
                    <th>Aksi Verifikasi / Refund</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $tx)
                    @php
                        $badge = match($tx->payment_status) {
                            'paid' => ['bg-success text-white', 'Lunas'],
                            'dp_paid' => ['bg-info text-dark', 'DP Lunas'],
                            'waiting_verification' => ['bg-warning text-dark', 'Verifikasi'],
                            'rejected' => ['bg-danger text-white', 'Ditolak'],
                            'refunded' => ['bg-secondary text-white', 'Refunded'],
                            default => ['bg-danger-subtle text-danger', 'Belum Bayar'],
                        };
                    @endphp
                    <tr>
                        <td class="fw-bold small">{{ $tx->code }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $tx->label }}</span>
                            <div class="small fw-semibold mt-1">{{ $tx->user_name }}</div>
                        </td>
                        <td class="small">
                            <div class="fw-bold">Rp{{ number_format($tx->total, 0, ',', '.') }}</div>
                            @if($tx->paid_amount > 0)
                                <div class="text-success">Dibayar: Rp{{ number_format($tx->paid_amount, 0, ',', '.') }}</div>
                            @endif
                            @if($tx->refund_amount > 0)
                                <div class="text-secondary">Refund: Rp{{ number_format($tx->refund_amount, 0, ',', '.') }}</div>
                            @endif
                        </td>
                        <td class="small">
                            <div>{{ $tx->payment_method ?? '-' }}</div>
                            @if($tx->payment_proof)
                                <a href="{{ asset($tx->payment_proof) }}" target="_blank" class="badge bg-info-subtle text-info text-decoration-none mt-1">
                                    <i class="bi bi-image me-1"></i>Lihat Bukti
                                </a>
                            @endif
                        </td>
                        <td><span class="badge {{ $badge[0] }}">{{ $badge[1] }}</span></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @if(!in_array($tx->payment_status, ['paid', 'refunded']) && $tx->status !== 'cancelled')
                                    <form action="{{ route('admin.payments.approve', [$tx->type, $tx->id]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                                    </form>
                                @endif

                                @if($tx->payment_status === 'waiting_verification')
                                    <form action="{{ route('admin.payments.reject', [$tx->type, $tx->id]) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        <input type="text" name="reason" class="form-control form-control-sm" style="width: 130px;" placeholder="Alasan tolak" required>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Tolak</button>
                                    </form>
                                @endif

                                @if($tx->payment_status === 'paid' && $tx->refund_status !== 'refunded')
                                    <form action="{{ route('admin.payments.refund', [$tx->type, $tx->id]) }}" method="POST" onsubmit="return confirm('Catat refund dan batalkan transaksi ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Refund</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data transaksi pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
