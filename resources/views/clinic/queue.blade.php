@extends('layouts.dashboard')

@section('title', 'Antrean Klinik Hari Ini')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1" style="color: #0F4C3A;">Papan Antrean Klinik Hari Ini</h3>
        <p class="small text-muted mb-0">Tanggal: {{ now()->format('d M Y') }} &bull; Total {{ $appointments->count() }} pasien terjadwal.</p>
    </div>
    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
        {{ $isAdmin ? 'Mode Admin Klinik' : 'Mode Dokter Hewan' }}
    </span>
</div>

<div class="card-halopaw p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Antrean</th>
                    <th>Jam</th>
                    <th>Kode Booking</th>
                    <th>Hewan &amp; Pemilik</th>
                    <th>Layanan</th>
                    @if($isAdmin)
                        <th>Dokter</th>
                    @endif
                    <th>Status</th>
                    <th>Ubah Status Cepat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $idx => $apt)
                    @php
                        $queueNo = 'A-' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                        $badgeClass = match($apt->status) {
                            'completed' => 'bg-success text-white',
                            'in_progress' => 'bg-primary text-white',
                            'confirmed' => 'bg-info text-dark',
                            default => 'bg-warning text-dark',
                        };
                    @endphp
                    <tr>
                        <td><span class="badge bg-dark fs-6">{{ $queueNo }}</span></td>
                        <td class="fw-semibold">{{ $apt->appointment_time }} WIB</td>
                        <td class="small fw-bold">{{ $apt->booking_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $apt->pet->name }} ({{ $apt->pet->species }})</div>
                            <div class="small text-muted">{{ $apt->user->name }}</div>
                        </td>
                        <td>{{ $apt->service_type }}</td>
                        @if($isAdmin)
                            <td class="small">{{ $apt->doctor->name }}</td>
                        @endif
                        <td><span class="badge {{ $badgeClass }}">{{ strtoupper($apt->status) }}</span></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                <form action="{{ route($isAdmin ? 'admin.appointments.status' : 'doctor.appointments.status', $apt->id) }}" method="POST" class="d-flex gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" style="width: 140px;">
                                        @foreach(['pending' => 'Menunggu', 'confirmed' => 'Siap / Terkonfirmasi', 'in_progress' => 'Sedang Diperiksa', 'completed' => 'Selesai'] as $val => $lbl)
                                            <option value="{{ $val }}" {{ $apt->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-sm btn-outline-success">Simpan</button>
                                </form>
                                @if(!$isAdmin)
                                    <a href="{{ route('doctor.patients.record.create', $apt->pet_id) }}" class="btn btn-sm btn-halopaw-mint">+ Rekam Medis</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 8 : 7 }}" class="text-center py-4 text-muted">Belum ada antrean janji temu untuk hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
