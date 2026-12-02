@extends('layouts.dashboard')

@section('title', 'Kunjungan Homecare Dokter')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Daftar Kunjungan Homecare</h3>

<div class="card-halopaw p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pasien &amp; Pemilik</th>
                    <th>Layanan</th>
                    <th>Jadwal</th>
                    <th>Alamat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($homecares as $hc)
                    <tr>
                        <td class="fw-bold small">{{ $hc->booking_code }}</td>
                        <td><strong>{{ $hc->pet->name }}</strong><br><small class="text-muted">{{ $hc->user->name }} ({{ $hc->phone }})</small></td>
                        <td>{{ $hc->service_name }}</td>
                        <td>{{ $hc->visit_date->format('d M Y') }} {{ $hc->visit_time }}</td>
                        <td class="small">
                            {{ $hc->address }}
                            @if($hc->latitude && $hc->longitude)
                                <br><a href="https://www.google.com/maps?q={{ $hc->latitude }},{{ $hc->longitude }}" target="_blank" class="badge bg-info-subtle text-info text-decoration-none mt-1">
                                    <i class="bi bi-geo-alt-fill me-1"></i>Buka Google Maps
                                </a>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('doctor.homecares.status', $hc->id) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width: 140px;">
                                    @foreach(['pending', 'confirmed', 'on_the_way', 'completed', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $hc->status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-outline-success">Update</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada tugas homecare.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
