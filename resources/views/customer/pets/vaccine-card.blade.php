<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Vaksin &amp; Rekam Medis – {{ $pet->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #F1F5F9; font-family: 'Segoe UI', Arial, sans-serif; }
        .card-print { max-width: 820px; margin: 2rem auto; background: #FFF; border-radius: 16px; border: 1px solid #CBD5E1; padding: 2.25rem; }
        @media print {
            body { background: #FFF; }
            .no-print { display: none !important; }
            .card-print { border: none; margin: 0; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="card-print">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <a href="{{ route('customer.pets.show', $pet->id) }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            <button onclick="window.print()" class="btn btn-sm btn-success">Cetak / Simpan PDF</button>
        </div>

        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <img src="{{ asset('images/halopaw-logo.svg') }}" alt="HALOPAW" style="height: 44px;">
                <div class="small text-muted mt-2">Jl. Margonda No. 262, Kemiri Muka, Beji, Depok &bull; help@halopaw.com</div>
            </div>
            <div class="text-end">
                <h5 class="fw-bold mb-1" style="color: #0F4C3A;">KARTU VAKSINASI &amp; MEDIS</h5>
                <div class="small text-muted">Dicetak: {{ now()->format('d M Y') }}</div>
            </div>
        </div>

        <div class="row g-3 mb-4 p-3 rounded-3" style="background: #F0FDF4; border: 1px solid #BBF7D0;">
            <div class="col-md-6 small">
                <div>Nama Hewan: <strong>{{ $pet->name }}</strong></div>
                <div>Jenis / Ras: <strong>{{ $pet->species }} ({{ $pet->breed ?: '-' }})</strong></div>
                <div>Kelamin / Umur: <strong>{{ $pet->gender }} / {{ $pet->age_text }}</strong></div>
            </div>
            <div class="col-md-6 small">
                <div>Pemilik: <strong>{{ $pet->owner->name }}</strong></div>
                <div>Telepon: <strong>{{ $pet->owner->phone ?: '-' }}</strong></div>
                <div>Status Steril: <strong>{{ $pet->is_sterilized ? 'Sudah Steril' : 'Belum Steril' }}</strong></div>
            </div>
        </div>

        <h6 class="fw-bold mb-2">Riwayat Vaksinasi &amp; Tindakan Medis</h6>
        <table class="table table-bordered table-sm small align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Judul / Vaksin</th>
                    <th>Dokter</th>
                    <th>Kontrol Berikutnya</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pet->medicalRecords as $rec)
                    <tr>
                        <td>{{ $rec->visit_date->format('d M Y') }}</td>
                        <td><span class="badge bg-success">{{ $rec->record_type }}</span></td>
                        <td>
                            <strong>{{ $rec->title }}</strong>
                            @if($rec->vaccine_name)<br><span class="text-muted">Vaksin: {{ $rec->vaccine_name }}</span>@endif
                        </td>
                        <td>{{ $rec->doctor?->name ?? '-' }}</td>
                        <td>{{ $rec->next_visit_date?->format('d M Y') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada riwayat medis tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
