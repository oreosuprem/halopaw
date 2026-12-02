<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Booking {{ $booking->booking_code }} - HALOPAW</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f3f7f5;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #1f2937;
        }
        .receipt-card {
            max-width: 720px;
            margin: 32px auto;
            background: #ffffff;
            border: 1px solid #d1e7dd;
            border-radius: 16px;
            padding: 36px;
            box-shadow: 0 10px 30px rgba(15, 76, 58, 0.08);
        }
        .receipt-header {
            border-bottom: 2px solid #e6f7f2;
            padding-bottom: 20px;
            margin-bottom: 24px;
        }
        .badge-paid {
            background-color: #d1fae5;
            color: #065f46;
            font-weight: 600;
        }
        .badge-pending {
            background-color: #fef3c7;
            color: #92400e;
            font-weight: 600;
        }
        .badge-unpaid {
            background-color: #fee2e2;
            color: #991b1b;
            font-weight: 600;
        }
        @media print {
            body {
                background: #ffffff;
            }
            .receipt-card {
                box-shadow: none;
                border: none;
                margin: 0;
                padding: 0;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-card">
        <div class="d-flex justify-content-between align-items-start receipt-header">
            <div>
                <img src="{{ asset('images/halopaw-logo.svg') }}" alt="HALOPAW" height="44" class="mb-2">
                <div class="text-muted small">Jl. Margonda No. 262, Kemiri Muka, Kec. Beji, Kota Depok, Jawa Barat 16432</div>
                <div class="text-muted small">Telp: 085693957894 | Email: help@halopaw.com</div>
            </div>
            <div class="text-end">
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 mb-2">BUKTI BOOKING LAYANAN</span>
                <div class="fw-bold fs-5 text-dark">{{ $booking->booking_code }}</div>
                <div class="text-muted small">{{ $booking->created_at?->format('d M Y, H:i') }} WIB</div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="p-3 rounded-3" style="background-color: #f8fcfa; border: 1px solid #e6f7f2;">
                    <div class="text-muted small mb-1">Data Pelanggan</div>
                    <div class="fw-semibold">{{ $booking->customer?->name ?? auth()->user()->name }}</div>
                    <div class="small text-muted">{{ $booking->customer?->email ?? auth()->user()->email }}</div>
                    <div class="small text-muted">{{ $booking->customer?->phone ?? '-' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-3" style="background-color: #f8fcfa; border: 1px solid #e6f7f2;">
                    <div class="text-muted small mb-1">Hewan Peliharaan</div>
                    <div class="fw-semibold">{{ $booking->pet?->name ?? '-' }}</div>
                    <div class="small text-muted">Jenis: {{ $booking->pet?->species ?? '-' }} {{ $booking->pet?->breed ? '('.$booking->pet->breed.')' : '' }}</div>
                </div>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Jenis Layanan</th>
                        <th>Detail & Jadwal</th>
                        <th class="text-end">Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-semibold">{{ $label }}</td>
                        <td>
                            @if($type === 'appointment')
                                <div>Layanan: {{ $booking->service_type }}</div>
                                <div class="small text-muted">Dokter: {{ $booking->doctor?->name ?? '-' }}</div>
                                <div class="small text-muted">Jadwal: {{ \Carbon\Carbon::parse($booking->appointment_date)->format('d M Y') }}, {{ $booking->appointment_time }} WIB</div>
                            @elseif($type === 'grooming')
                                <div>Paket: {{ $booking->package_name }}</div>
                                <div class="small text-muted">Jadwal: {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}, {{ $booking->booking_time }} WIB</div>
                            @elseif($type === 'hotel')
                                <div>Tipe Kamar: {{ $booking->room_type }} ({{ $booking->nights }} malam)</div>
                                <div class="small text-muted">Check-in: {{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }} | Check-out: {{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</div>
                            @elseif($type === 'homecare')
                                <div>Layanan: {{ $booking->service_name ?? $booking->service_type }}</div>
                                <div class="small text-muted">Dokter: {{ $booking->doctor?->name ?? 'Menunggu penugasan' }}</div>
                                <div class="small text-muted">Kunjungan: {{ \Carbon\Carbon::parse($booking->visit_date)->format('d M Y') }}, {{ $booking->visit_time }} WIB</div>
                                <div class="small text-muted">Alamat: {{ $booking->address }}</div>
                            @endif
                        </td>
                        <td class="text-end fw-bold">
                            Rp {{ number_format($booking->total_fee ?? $booking->fee ?? $booking->price ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center p-3 rounded-3 mb-4" style="background-color: #f8fcfa; border: 1px solid #e6f7f2;">
            <div>
                <div class="small text-muted">Status Layanan: <strong class="text-uppercase text-dark">{{ $booking->status }}</strong></div>
                <div class="small text-muted mt-1">
                    Metode Pembayaran: <strong class="text-dark">{{ $booking->payment_method ?? 'Belum dipilih' }}</strong>
                </div>
            </div>
            <div class="text-end">
                @php
                    $payStatus = $booking->payment_status ?? 'unpaid';
                    $payLabel = match($payStatus) {
                        'paid' => 'Lunas',
                        'waiting_verification', 'pending' => 'Menunggu Verifikasi',
                        'rejected' => 'Ditolak',
                        'refunded' => 'Refunded',
                        default => 'Belum Dibayar',
                    };
                    $payClass = match($payStatus) {
                        'paid' => 'badge-paid',
                        'waiting_verification', 'pending' => 'badge-pending',
                        default => 'badge-unpaid',
                    };
                @endphp
                <span class="badge rounded-pill px-3 py-2 {{ $payClass }}">{{ $payLabel }}</span>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center no-print">
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Kembali</a>
            <button onclick="window.print()" class="btn btn-success px-4">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>
</body>
</html>
