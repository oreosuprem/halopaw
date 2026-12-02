@extends('layouts.dashboard')

@section('title', 'Reservasi Pet Hotel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Reservasi Pet Hotel (Penitipan Hewan)</h3>
    <a href="{{ route('customer.hotel.create') }}" class="btn btn-halopaw-mint">+ Reservasi Kamar</a>
</div>

<div class="card-halopaw p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Hewan</th>
                    <th>Tipe Kamar</th>
                    <th>Check-In / Out</th>
                    <th>Durasi</th>
                    <th>Total Biaya</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $res)
                    <tr>
                        <td class="fw-bold small">{{ $res->booking_code }}</td>
                        <td>{{ $res->pet->name }}</td>
                        <td>{{ $res->room_type }}</td>
                        <td>{{ $res->check_in_date->format('d M Y') }} – {{ $res->check_out_date->format('d M Y') }}</td>
                        <td>{{ $res->nights }} malam</td>
                        <td class="fw-semibold text-success">Rp{{ number_format($res->total_fee, 0, ',', '.') }}</td>
                        <td>
                            @include('customer.partials.booking-payment-actions', ['type' => 'hotel', 'booking' => $res])
                        </td>
                        <td><span class="badge bg-success-subtle text-success">{{ strtoupper(str_replace('_', ' ', $res->status)) }}</span></td>
                        <td>
                            @if(in_array($res->status, ['pending', 'confirmed']))
                                <form action="{{ route('customer.hotel.cancel', $res->id) }}" method="POST" onsubmit="return confirm('Batalkan reservasi Pet Hotel?')">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger">Batal</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @if($res->updates->isNotEmpty())
                        <tr class="table-light">
                            <td colspan="9" class="p-3">
                                <div class="small fw-bold text-success mb-2"><i class="bi bi-journal-check me-1"></i>Laporan Harian Pet Hotel ({{ $res->pet->name }}):</div>
                                @foreach($res->updates as $upd)
                                    <div class="p-2 bg-white border rounded-3 mb-2 small d-flex justify-content-between align-items-start gap-3">
                                        <div>
                                            <span class="badge bg-success-subtle text-success">{{ $upd->mood }}</span>
                                            <span class="badge bg-light text-dark border">Makan: {{ $upd->appetite }}</span>
                                            <div class="mt-1">{{ $upd->notes }}</div>
                                            <small class="text-muted">{{ $upd->created_at->format('d M Y H:i') }} oleh {{ $upd->staff?->name ?? 'Staf Klinik' }}</small>
                                        </div>
                                        @if($upd->photo)
                                            <a href="{{ asset($upd->photo) }}" target="_blank">
                                                <img src="{{ asset($upd->photo) }}" alt="Update" class="rounded" style="height: 54px; width: 72px; object-fit: cover;">
                                            </a>
                                        @endif
                                    </div>
                                @endforeach
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada reservasi Pet Hotel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
