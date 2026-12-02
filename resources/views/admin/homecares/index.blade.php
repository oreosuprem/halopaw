@extends('layouts.dashboard')

@section('title', 'Kelola Layanan Homecare')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Kelola Permintaan Homecare</h3>

<div class="card-halopaw p-3">
    @include('admin.partials.booking-filter-bar', ['statuses' => ['pending', 'confirmed', 'on_the_way', 'completed', 'cancelled']])
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan &amp; Hewan</th>
                    <th>Layanan &amp; Jadwal</th>
                    <th>Alamat</th>
                    <th>Tugaskan Dokter &amp; Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($homecares as $hc)
                    <tr>
                        <td class="fw-bold small">{{ $hc->booking_code }}</td>
                        <td>{{ $hc->user->name }}<br><small class="text-muted">{{ $hc->pet->name }}</small></td>
                        <td>{{ $hc->service_name }}<br><small class="text-muted">{{ $hc->visit_date->format('d M Y') }} {{ $hc->visit_time }}</small></td>
                        <td class="small">
                            {{ Str::limit($hc->address, 40) }}
                            @if($hc->latitude && $hc->longitude)
                                <br><a href="https://www.google.com/maps?q={{ $hc->latitude }},{{ $hc->longitude }}" target="_blank" class="badge bg-info-subtle text-info text-decoration-none mt-1">
                                    <i class="bi bi-geo-alt-fill me-1"></i>Buka Maps
                                </a>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.homecares.status', $hc->id) }}" method="POST" class="d-flex flex-wrap gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="doctor_id" class="form-select form-select-sm" style="width: 150px;">
                                    <option value="">-- Pilih Dokter --</option>
                                    @foreach($doctors as $doc)
                                        <option value="{{ $doc->id }}" {{ $hc->doctor_id == $doc->id ? 'selected' : '' }}>{{ $doc->name }}</option>
                                    @endforeach
                                </select>
                                <select name="status" class="form-select form-select-sm" style="width: 125px;">
                                    @foreach(['pending', 'confirmed', 'on_the_way', 'completed', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $hc->status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                                    @endforeach
                                </select>
                                <select name="payment_status" class="form-select form-select-sm" style="width: 125px;">
                                    @foreach(['unpaid' => 'Belum Bayar', 'waiting_verification' => 'Verifikasi', 'paid' => 'Lunas'] as $pv => $pl)
                                        <option value="{{ $pv }}" {{ ($hc->payment_status ?? 'unpaid') === $pv ? 'selected' : '' }}>{{ $pl }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-outline-success">Simpan</button>
                            </form>
                            @if($hc->payment_proof)
                                <a href="{{ asset($hc->payment_proof) }}" target="_blank" class="badge bg-info-subtle text-info text-decoration-none mt-1 d-inline-block">
                                    <i class="bi bi-image me-1"></i>Lihat Bukti ({{ $hc->payment_method ?? 'Transfer' }})
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada permintaan homecare.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
