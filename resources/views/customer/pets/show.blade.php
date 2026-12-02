@extends('layouts.dashboard')

@section('title', 'Detail Hewan – ' . $pet->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Profil &amp; Riwayat Medis: {{ $pet->name }}</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('customer.pets.vaccine-card', $pet->id) }}" target="_blank" class="btn btn-sm btn-halopaw-mint">
            <i class="bi bi-printer me-1"></i>Cetak Kartu Vaksin
        </a>
        <a href="{{ route('customer.pets') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-halopaw p-4">
            <h5 class="fw-bold mb-3">{{ $pet->name }}</h5>
            <ul class="list-unstyled small d-flex flex-column gap-2">
                <li>Jenis: <strong>{{ $pet->species }}</strong></li>
                <li>Ras: <strong>{{ $pet->breed ?: '-' }}</strong></li>
                <li>Kelamin: <strong>{{ $pet->gender }}</strong></li>
                <li>Umur: <strong>{{ $pet->age_text }}</strong></li>
                <li>Berat Badan: <strong>{{ $pet->weight_kg ?? '-' }} kg</strong></li>
                <li>Status Steril: <strong>{{ $pet->is_sterilized ? 'Sudah Steril' : 'Belum Steril' }}</strong></li>
                <li>Catatan Alergi: <strong>{{ $pet->allergy_notes ?: 'Tidak ada' }}</strong></li>
            </ul>
            <a href="{{ route('customer.pets.edit', $pet->id) }}" class="btn btn-sm btn-outline-dark w-100">Edit Data Hewan</a>
        </div>
        @if($pet->weightLogs->isNotEmpty())
            <div class="card-halopaw p-4 mt-4">
                <h6 class="fw-bold mb-2" style="color: #0F4C3A;"><i class="bi bi-graph-up-arrow me-1 text-success"></i>Grafik Berat Badan (kg)</h6>
                <div style="height: 170px;">
                    <canvas id="petWeightChart"></canvas>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-8">
        <div class="card-halopaw p-4">
            <h5 class="fw-bold mb-3">Rekam Medis, Vaksinasi &amp; Tindakan</h5>
            @forelse($pet->medicalRecords as $rec)
                <div class="p-3 border rounded-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-success">{{ $rec->record_type }}</span>
                        <small class="text-muted">{{ $rec->visit_date->format('d M Y') }}</small>
                    </div>
                    <h6 class="fw-bold mb-1">{{ $rec->title }}</h6>
                    <div class="small text-muted mb-2">Dokter: {{ $rec->doctor?->name ?? '-' }}</div>
                    @if($rec->diagnosis)<div class="small"><strong>Diagnosis:</strong> {{ $rec->diagnosis }}</div>@endif
                    @if($rec->treatment)<div class="small"><strong>Tindakan:</strong> {{ $rec->treatment }}</div>@endif
                    @if($rec->prescription)<div class="small"><strong>Resep:</strong> {{ $rec->prescription }}</div>@endif
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <a href="{{ route('customer.medical.prescription', $rec->id) }}" target="_blank" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-printer me-1"></i>Cetak Resep
                        </a>
                        @if($rec->prescribedProduct)
                            <form action="{{ route('shop.cart.add', $rec->prescribedProduct->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-cart-plus me-1"></i>Beli Obat Resep: {{ $rec->prescribedProduct->name }}
                                </button>
                            </form>
                        @endif
                    </div>
                    @if($rec->next_visit_date)<div class="small text-success mt-1"><strong>Jadwal Berikutnya:</strong> {{ $rec->next_visit_date->format('d M Y') }}</div>@endif
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada catatan rekam medis untuk {{ $pet->name }}.</p>
            @endforelse
        </div>
    </div>
</div>

@if($pet->weightLogs->isNotEmpty())
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    const weightCtx = document.getElementById('petWeightChart');
    if (weightCtx) {
        new Chart(weightCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($pet->weightLogs->map(fn ($w) => $w->recorded_at->format('d M y'))->values()) !!},
                datasets: [{
                    label: 'Berat (kg)',
                    data: {!! json_encode($pet->weightLogs->pluck('weight_kg')->values()) !!},
                    borderColor: '#0F4C3A',
                    backgroundColor: 'rgba(16, 185, 129, 0.15)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } }
            }
        });
    }
</script>
@endsection
@endif
@endsection
