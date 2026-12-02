@extends('layouts.dashboard')

@section('title', 'Layanan Homecare')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Layanan Homecare ke Rumah</h3>
    <a href="{{ route('customer.homecares.create') }}" class="btn btn-halopaw-mint">+ Pesan Homecare</a>
</div>

<div class="card-halopaw p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Hewan</th>
                    <th>Layanan</th>
                    <th>Jadwal Kunjungan</th>
                    <th>Alamat</th>
                    <th>Biaya</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($homecares as $hc)
                    <tr>
                        <td class="fw-bold small">{{ $hc->booking_code }}</td>
                        <td>{{ $hc->pet->name }}</td>
                        <td>{{ $hc->service_name }}</td>
                        <td>{{ $hc->visit_date->format('d M Y') }} {{ $hc->visit_time }}</td>
                        <td class="small">{{ Str::limit($hc->address, 35) }}</td>
                        <td class="fw-semibold">Rp{{ number_format($hc->total_fee, 0, ',', '.') }}</td>
                        <td>
                            @include('customer.partials.booking-payment-actions', ['type' => 'homecare', 'booking' => $hc])
                        </td>
                        <td><span class="badge bg-success-subtle text-success">{{ strtoupper(str_replace('_', ' ', $hc->status)) }}</span></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @include('customer.partials.reschedule-modal', ['type' => 'homecare', 'booking' => $hc, 'currentDate' => $hc->visit_date->format('Y-m-d'), 'currentTime' => $hc->visit_time])
                                @if(in_array($hc->status, ['pending', 'confirmed']))
                                    <form action="{{ route('customer.homecares.cancel', $hc->id) }}" method="POST" onsubmit="return confirm('Batalkan pesanan homecare?')">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger">Batal</button>
                                    </form>
                                @else
                                    -
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada pesanan homecare.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
