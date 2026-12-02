@php
    $payStatus = $booking->payment_status ?? 'unpaid';
    $payBadge = match($payStatus) {
        'paid' => ['bg-success text-white', 'Lunas'],
        'waiting_verification', 'pending' => ['bg-warning text-dark', 'Menunggu Verifikasi'],
        'rejected' => ['bg-danger text-white', 'Ditolak'],
        'refunded' => ['bg-secondary text-white', 'Refunded'],
        default => ['bg-danger-subtle text-danger', 'Belum Dibayar'],
    };
@endphp

<div class="d-flex flex-wrap align-items-center gap-1">
    <span class="badge {{ $payBadge[0] }}">{{ $payBadge[1] }}</span>

    @if($booking->status !== 'cancelled' && !in_array($payStatus, ['paid', 'refunded'], true))
        <a href="{{ route('payment.show', [$type, $booking->id]) }}" class="btn btn-sm btn-outline-success">
            Bayar
        </a>
    @endif

    <a href="{{ route('customer.booking.receipt', [$type, $booking->id]) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
        Cetak Bukti
    </a>
</div>
