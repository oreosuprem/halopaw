@extends('layouts.dashboard')

@section('title', 'Pasien & Rekam Medis')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Daftar Pasien &amp; Input Rekam Medis</h3>
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width: 240px;" placeholder="Cari nama hewan, jenis, atau pemilik...">
        <button type="submit" class="btn btn-sm btn-halopaw-primary">Cari</button>
        @if(request()->filled('q'))
            <a href="{{ route('doctor.patients') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </form>
</div>

<div class="card-halopaw p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Hewan</th>
                    <th>Jenis / Ras</th>
                    <th>Pemilik</th>
                    <th>Steril</th>
                    <th>Jumlah Catatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pets as $pet)
                    <tr>
                        <td class="fw-bold">{{ $pet->name }}</td>
                        <td>{{ $pet->species }} ({{ $pet->breed ?: '-' }})</td>
                        <td>{{ $pet->owner->name }}</td>
                        <td><span class="badge {{ $pet->is_sterilized ? 'bg-success' : 'bg-light text-dark border' }}">{{ $pet->is_sterilized ? 'Ya' : 'Belum' }}</span></td>
                        <td>{{ $pet->medicalRecords->count() }} catatan</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <button type="button" class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#petHistoryModal{{ $pet->id }}">
                                    Lihat Riwayat
                                </button>
                                <a href="{{ route('doctor.patients.record.create', $pet->id) }}" class="btn btn-sm btn-halopaw-mint">+ Tambah Rekam Medis</a>
                            </div>

                            <div class="modal fade" id="petHistoryModal{{ $pet->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow rounded-4">
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="modal-title fw-bold" style="color: #0F4C3A;">Riwayat Medis: {{ $pet->name }} ({{ $pet->owner->name }})</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body small">
                                            <div class="p-2 rounded bg-light border mb-3">
                                                <strong>Alergi:</strong> {{ $pet->allergy_notes ?: 'Tidak ada catatan alergi' }} &bull;
                                                <strong>Berat:</strong> {{ $pet->weight_kg ?? '-' }} kg &bull;
                                                <strong>Steril:</strong> {{ $pet->is_sterilized ? 'Sudah' : 'Belum' }}
                                            </div>
                                            @forelse($pet->medicalRecords->sortByDesc('visit_date') as $rec)
                                                <div class="p-3 border rounded-3 mb-2">
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="badge bg-success">{{ $rec->record_type }}</span>
                                                        <span class="text-muted">{{ $rec->visit_date?->format('d M Y') }}</span>
                                                    </div>
                                                    <div class="fw-bold">{{ $rec->title }}</div>
                                                    @if($rec->diagnosis)<div><strong>Diagnosis:</strong> {{ $rec->diagnosis }}</div>@endif
                                                    @if($rec->treatment)<div><strong>Tindakan:</strong> {{ $rec->treatment }}</div>@endif
                                                    @if($rec->prescription)<div><strong>Resep:</strong> {{ $rec->prescription }}</div>@endif
                                                    @if($rec->prescribedProduct)<div class="text-success"><strong>Produk Resep:</strong> {{ $rec->prescribedProduct->name }}</div>@endif
                                                    <div class="text-muted mt-1">Dokter: {{ $rec->doctor?->name ?? '-' }}</div>
                                                </div>
                                            @empty
                                                <p class="text-muted mb-0">Belum ada catatan rekam medis untuk pasien ini.</p>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Pasien tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
