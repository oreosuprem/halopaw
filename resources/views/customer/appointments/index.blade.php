@extends('layouts.dashboard')

@section('title', 'Janji Temu Klinik, Vaksin, Steril & Scaling')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Janji Temu Klinik &amp; Tindakan Medis</h3>
        <p class="small text-muted mb-0">Pemeriksaan dokter hewan, vaksinasi, sterilisasi, dan scaling gigi.</p>
    </div>
    <a href="{{ route('customer.appointments.create') }}" class="btn btn-halopaw-mint">+ Buat Janji Temu</a>
</div>

<div class="card-halopaw p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Hewan</th>
                    <th>Layanan</th>
                    <th>Dokter</th>
                    <th>Jadwal</th>
                    <th>Biaya</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $apt)
                    <tr>
                        <td class="fw-bold small">{{ $apt->booking_code }}</td>
                        <td>{{ $apt->pet->name }}</td>
                        <td>{{ $apt->service_type }}</td>
                        <td>{{ $apt->doctor->name }}</td>
                        <td>{{ $apt->appointment_date->format('d M Y') }} <span class="text-muted">{{ $apt->appointment_time }}</span></td>
                        <td class="fw-semibold">Rp{{ number_format($apt->total_fee, 0, ',', '.') }}</td>
                        <td>
                            @include('customer.partials.booking-payment-actions', ['type' => 'appointment', 'booking' => $apt])
                        </td>
                        <td><span class="badge bg-success-subtle text-success">{{ strtoupper($apt->status) }}</span></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @include('customer.partials.reschedule-modal', ['type' => 'appointment', 'booking' => $apt, 'currentDate' => $apt->appointment_date->format('Y-m-d'), 'currentTime' => $apt->appointment_time])
                                @include('customer.partials.doctor-review-modal', ['item' => $apt, 'prefix' => 'apt'])
                                @if(in_array($apt->status, ['pending', 'confirmed']))
                                    <form action="{{ route('customer.appointments.cancel', $apt->id) }}" method="POST" onsubmit="return confirm('Batalkan janji temu ini?')">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger">Batal</button>
                                    </form>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada janji temu klinik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
