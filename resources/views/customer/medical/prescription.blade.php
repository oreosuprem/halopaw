<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Digital – {{ $medicalRecord->pet->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #FFFFFF !important; }
        }
    </style>
</head>
<body class="bg-light py-4">
<div class="container" style="max-width: 720px;">
    <div class="no-print d-flex justify-content-between mb-3">
        <a href="{{ route('customer.medical.history') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
        <button onclick="window.print()" class="btn btn-sm btn-success">Cetak / Simpan PDF Resep</button>
    </div>

    <div class="bg-white border rounded-4 p-4 p-md-5 shadow-sm">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1" style="color: #0F4C3A;">HALOPAW Veterinary Clinic</h3>
                <div class="small text-muted">Jl. Margonda No. 262, Kec. Beji, Kota Depok &bull; Telp: 085693957894</div>
            </div>
            <div class="text-end">
                <span class="badge bg-success fs-6">RESEP DIGITAL</span>
                <div class="small text-muted mt-1">Tanggal: {{ $medicalRecord->visit_date->format('d M Y') }}</div>
            </div>
        </div>

        <div class="row g-3 small mb-4">
            <div class="col-6">
                <div class="text-muted">Dokter Pemeriksa</div>
                <div class="fw-bold">{{ $medicalRecord->doctor?->name ?? 'Dokter Klinik' }}</div>
                <div class="text-muted">{{ $medicalRecord->doctor?->doctorProfile?->sip_number ?? 'SIP Dokter Hewan' }}</div>
            </div>
            <div class="col-6">
                <div class="text-muted">Pasien Hewan &amp; Pemilik</div>
                <div class="fw-bold">{{ $medicalRecord->pet->name }} ({{ $medicalRecord->pet->species }} / {{ $medicalRecord->pet->weight_kg ?? '-' }} kg)</div>
                <div class="text-muted">Pemilik: {{ $medicalRecord->pet->owner?->name }}</div>
            </div>
        </div>

        <div class="p-3 rounded-3 bg-light border mb-3 small">
            <div class="fw-bold text-dark mb-1">Diagnosis &amp; Tindakan ({{ $medicalRecord->record_type }} – {{ $medicalRecord->title }})</div>
            <div class="text-muted"><strong>Diagnosis:</strong> {{ $medicalRecord->diagnosis ?: '-' }}</div>
            <div class="text-muted"><strong>Tindakan:</strong> {{ $medicalRecord->treatment ?: '-' }}</div>
        </div>

        <div class="p-4 rounded-3 border border-success-subtle mb-4" style="background: #F4FBF8;">
            <div class="fw-bold fs-5 mb-2" style="color: #0F4C3A;">R/ Resep &amp; Aturan Pakai</div>
            <p class="mb-2">{{ $medicalRecord->prescription ?: 'Sesuai instruksi dokter pemeriksa.' }}</p>
            @if($medicalRecord->prescribedProduct)
                <div class="pt-2 border-top small">
                    <strong>Produk Pet Shop Tertaut:</strong> {{ $medicalRecord->prescribedProduct->name }}
                    (Rp{{ number_format($medicalRecord->prescribedProduct->price, 0, ',', '.') }})
                </div>
            @endif
        </div>

        <div class="d-flex justify-content-between align-items-end small text-muted pt-3 border-top">
            <span>Resep digital sah diterbitkan oleh sistem rekam medis HALOPAW.</span>
            <div class="text-end">
                <div class="fw-bold text-dark">{{ $medicalRecord->doctor?->name ?? 'Dokter Klinik' }}</div>
                <div>Dokter Hewan Penanggung Jawab</div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
