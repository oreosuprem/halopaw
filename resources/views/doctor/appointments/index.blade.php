@extends('layouts.dashboard')

@section('title', 'Jadwal Janji Temu Dokter')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Jadwal Pemeriksaan &amp; Tindakan Klinik</h3>

<div class="card-halopaw p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pasien</th>
                    <th>Pemilik</th>
                    <th>Layanan</th>
                    <th>Jadwal</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $apt)
                    <tr>
                        <td class="fw-bold small">{{ $apt->booking_code }}</td>
                        <td>{{ $apt->pet->name }} ({{ $apt->pet->species }})</td>
                        <td>{{ $apt->user->name }}</td>
                        <td>{{ $apt->service_type }}</td>
                        <td>{{ $apt->appointment_date->format('d M Y') }} {{ $apt->appointment_time }}</td>
                        <td class="small">{{ Str::limit($apt->complaint, 40) }}</td>
                        <td>
                            <form action="{{ route('doctor.appointments.status', $apt->id) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width: 135px;">
                                    @foreach(['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $apt->status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-outline-success">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada jadwal janji temu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
