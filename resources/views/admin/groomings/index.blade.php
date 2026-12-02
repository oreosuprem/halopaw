@extends('layouts.dashboard')

@section('title', 'Kelola Booking Grooming')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Kelola Booking Grooming</h3>

<div class="card-halopaw p-3">
    @include('admin.partials.booking-filter-bar', ['statuses' => ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled']])
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan &amp; Hewan</th>
                    <th>Paket</th>
                    <th>Jadwal</th>
                    <th>Biaya</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groomings as $g)
                    <tr>
                        <td class="fw-bold small">{{ $g->booking_code }}</td>
                        <td>{{ $g->user->name }}<br><small class="text-muted">{{ $g->pet->name }}</small></td>
                        <td>{{ $g->package_name }}</td>
                        <td>{{ $g->booking_date->format('d M Y') }} {{ $g->booking_time }}</td>
                        <td>Rp{{ number_format($g->total_fee, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('admin.groomings.status', $g->id) }}" method="POST" class="d-flex flex-wrap gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width: 125px;">
                                    @foreach(['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $g->status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                                    @endforeach
                                </select>
                                <select name="payment_status" class="form-select form-select-sm" style="width: 125px;">
                                    @foreach(['unpaid' => 'Belum Bayar', 'waiting_verification' => 'Verifikasi', 'paid' => 'Lunas'] as $pv => $pl)
                                        <option value="{{ $pv }}" {{ ($g->payment_status ?? 'unpaid') === $pv ? 'selected' : '' }}>{{ $pl }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-outline-success">Update</button>
                            </form>
                            @if($g->payment_proof)
                                <a href="{{ asset($g->payment_proof) }}" target="_blank" class="badge bg-info-subtle text-info text-decoration-none mt-1 d-inline-block">
                                    <i class="bi bi-image me-1"></i>Lihat Bukti ({{ $g->payment_method ?? 'Transfer' }})
                                </a>
                            @endif
                            <button type="button" class="btn btn-sm btn-outline-dark mt-1" data-bs-toggle="modal" data-bs-target="#groomReportModal{{ $g->id }}">
                                <i class="bi bi-clipboard2-check me-1"></i>Laporan &amp; Foto
                            </button>

                            <div class="modal fade" id="groomReportModal{{ $g->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('admin.groomings.report', $g->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                                        @csrf
                                        <div class="modal-header">
                                            <h6 class="modal-title fw-bold">Laporan Grooming {{ $g->booking_code }} ({{ $g->pet->name }})</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body small">
                                            <label class="form-label fw-semibold">Checklist Kondisi Hewan</label>
                                            @php
                                                $checked = $g->grooming_checklist ?? [];
                                                $items = ['Bebas Kutu', 'Kulit Sehat', 'Bulu Tidak Kusut', 'Telinga Bersih', 'Kuku Dipotong'];
                                            @endphp
                                            <div class="d-flex flex-wrap gap-2 mb-3">
                                                @foreach($items as $ci)
                                                    <label class="border rounded px-2 py-1 bg-light">
                                                        <input type="checkbox" name="checklist[]" value="{{ $ci }}" {{ in_array($ci, $checked, true) ? 'checked' : '' }}> {{ $ci }}
                                                    </label>
                                                @endforeach
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Catatan Groomer</label>
                                                <textarea name="groomer_notes" rows="2" class="form-control form-control-sm" placeholder="Kondisi bulu, kulit, atau rekomendasi perawatan...">{{ $g->groomer_notes }}</textarea>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold">Foto Before</label>
                                                    <input type="file" name="before_photo" class="form-control form-control-sm" accept="image/*">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold">Foto After</label>
                                                    <input type="file" name="after_photo" class="form-control form-control-sm" accept="image/*">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                                            <button type="submit" class="btn btn-sm btn-halopaw-primary">Simpan Laporan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada booking grooming.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
