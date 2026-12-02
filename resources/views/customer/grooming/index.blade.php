@extends('layouts.dashboard')

@section('title', 'Booking Grooming')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Layanan Grooming Hewan</h3>
    <a href="{{ route('customer.grooming.create') }}" class="btn btn-halopaw-mint">+ Booking Grooming</a>
</div>

<div class="card-halopaw p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Hewan</th>
                    <th>Paket Grooming</th>
                    <th>Jadwal</th>
                    <th>Biaya</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $item)
                    <tr>
                        <td class="fw-bold small">{{ $item->booking_code }}</td>
                        <td>{{ $item->pet->name }}</td>
                        <td>{{ $item->package_name }}</td>
                        <td>{{ $item->booking_date->format('d M Y') }} {{ $item->booking_time }}</td>
                        <td class="fw-semibold">Rp{{ number_format($item->total_fee, 0, ',', '.') }}</td>
                        <td>
                            @include('customer.partials.booking-payment-actions', ['type' => 'grooming', 'booking' => $item])
                        </td>
                        <td><span class="badge bg-success-subtle text-success">{{ strtoupper($item->status) }}</span></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @include('customer.partials.reschedule-modal', ['type' => 'grooming', 'booking' => $item, 'currentDate' => $item->booking_date->format('Y-m-d'), 'currentTime' => $item->booking_time])
                                @if(in_array($item->status, ['pending', 'confirmed']))
                                    <form action="{{ route('customer.grooming.cancel', $item->id) }}" method="POST" onsubmit="return confirm('Batalkan booking grooming?')">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger">Batal</button>
                                    </form>
                                @else
                                    -
                                @endif
                            </div>
                        </td>
                    </tr>
                    @if(!empty($item->grooming_checklist) || $item->groomer_notes || $item->before_photo || $item->after_photo)
                        <tr class="table-light">
                            <td colspan="8" class="p-3 small">
                                <div class="fw-bold text-success mb-1"><i class="bi bi-clipboard2-check me-1"></i>Laporan Kondisi &amp; Foto Grooming ({{ $item->pet->name }})</div>
                                @if(!empty($item->grooming_checklist))
                                    <div class="d-flex flex-wrap gap-1 mb-2">
                                        @foreach($item->grooming_checklist as $chk)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check2 me-1"></i>{{ $chk }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                @if($item->groomer_notes)
                                    <div class="text-muted mb-2">{{ $item->groomer_notes }}</div>
                                @endif
                                @if($item->before_photo || $item->after_photo)
                                    <div class="d-flex gap-3">
                                        @if($item->before_photo)
                                            <div>
                                                <div class="text-muted fw-semibold">Before</div>
                                                <a href="{{ asset($item->before_photo) }}" target="_blank"><img src="{{ asset($item->before_photo) }}" alt="Before" class="rounded border" style="height: 64px; width: 84px; object-fit: cover;"></a>
                                            </div>
                                        @endif
                                        @if($item->after_photo)
                                            <div>
                                                <div class="text-muted fw-semibold">After</div>
                                                <a href="{{ asset($item->after_photo) }}" target="_blank"><img src="{{ asset($item->after_photo) }}" alt="After" class="rounded border" style="height: 64px; width: 84px; object-fit: cover;"></a>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada booking grooming.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
