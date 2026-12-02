@extends('layouts.dashboard')

@section('title', 'Kelola Janji Temu & Medis')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Kelola Janji Temu, Vaksin, Steril &amp; Scaling</h3>

<div class="card-halopaw p-3">
    @include('admin.partials.booking-filter-bar', ['statuses' => ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled']])
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan &amp; Hewan</th>
                    <th>Layanan</th>
                    <th>Dokter</th>
                    <th>Jadwal</th>
                    <th>Biaya</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $apt)
                    <tr>
                        <td class="fw-bold small">{{ $apt->booking_code }}</td>
                        <td>{{ $apt->user->name }}<br><small class="text-muted">{{ $apt->pet->name }}</small></td>
                        <td>{{ $apt->service_type }}</td>
                        <td>{{ $apt->doctor->name }}</td>
                        <td>{{ $apt->appointment_date->format('d M Y') }} {{ $apt->appointment_time }}</td>
                        <td>Rp{{ number_format($apt->total_fee, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('admin.appointments.status', $apt->id) }}" method="POST" class="d-flex flex-wrap gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width: 125px;">
                                    @foreach(['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $apt->status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                                    @endforeach
                                </select>
                                <select name="payment_status" class="form-select form-select-sm" style="width: 125px;">
                                    @foreach(['unpaid' => 'Belum Bayar', 'waiting_verification' => 'Verifikasi', 'paid' => 'Lunas'] as $pv => $pl)
                                        <option value="{{ $pv }}" {{ ($apt->payment_status ?? 'unpaid') === $pv ? 'selected' : '' }}>{{ $pl }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-outline-success">Simpan</button>
                            </form>
                            @if($apt->payment_proof)
                                <a href="{{ asset($apt->payment_proof) }}" target="_blank" class="badge bg-info-subtle text-info text-decoration-none mt-1 d-inline-block">
                                    <i class="bi bi-image me-1"></i>Lihat Bukti ({{ $apt->payment_method ?? 'Transfer' }})
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data janji temu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
