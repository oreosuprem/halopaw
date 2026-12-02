@extends('layouts.dashboard')

@section('title', 'Log Aktivitas Sistem - Owner HALOPAW')
@section('page-title', 'Log Aktivitas Sistem')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 pt-4 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="fw-bold mb-1" style="color: #0F4C3A;">Riwayat Audit Trail</h5>
            <p class="text-muted small mb-0">Catatan aktivitas penting pengguna, perubahan status layanan, dan keamanan akun.</p>
        </div>
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
            Total {{ $logs->total() }} Aktivitas
        </span>
    </div>
    <div class="card-body p-4">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari aksi, deskripsi, atau nama pengguna...">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-halopaw-primary">Cari</button>
                @if(request()->filled('q'))
                    <a href="{{ route('superadmin.logs') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-nowrap small text-muted">
                                {{ $log->created_at?->format('d M Y H:i:s') }}
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $log->user?->name ?? 'Sistem' }}</div>
                                @if($log->user)
                                    <div class="small text-muted">{{ $log->user->role === 'super_admin' ? 'OWNER' : strtoupper($log->user->role) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="small">{{ $log->description }}</td>
                            <td class="small text-muted text-nowrap">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada catatan aktivitas sistem.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
