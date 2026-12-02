@extends('layouts.dashboard')

@section('title', 'Kelola Reservasi Pet Hotel')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Kelola Reservasi Pet Hotel</h3>

<div class="card-halopaw p-3">
    @include('admin.partials.booking-filter-bar', ['statuses' => ['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled']])
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan &amp; Hewan</th>
                    <th>Kamar</th>
                    <th>Check-In / Out</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hotels as $h)
                    <tr>
                        <td class="fw-bold small">{{ $h->booking_code }}</td>
                        <td>{{ $h->user->name }}<br><small class="text-muted">{{ $h->pet->name }}</small></td>
                        <td>{{ $h->room_type }} ({{ $h->nights }} mlm)</td>
                        <td>{{ $h->check_in_date->format('d M Y') }} – {{ $h->check_out_date->format('d M Y') }}</td>
                        <td class="fw-semibold">Rp{{ number_format($h->total_fee, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('admin.hotels.status', $h->id) }}" method="POST" class="d-flex flex-wrap gap-1 mb-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width: 130px;">
                                    @foreach(['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $h->status === $st ? 'selected' : '' }}>{{ strtoupper(str_replace('_', ' ', $st)) }}</option>
                                    @endforeach
                                </select>
                                <select name="payment_status" class="form-select form-select-sm" style="width: 125px;">
                                    @foreach(['unpaid' => 'Belum Bayar', 'waiting_verification' => 'Verifikasi', 'paid' => 'Lunas'] as $pv => $pl)
                                        <option value="{{ $pv }}" {{ ($h->payment_status ?? 'unpaid') === $pv ? 'selected' : '' }}>{{ $pl }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-outline-success">Update</button>
                            </form>
                            @if($h->payment_proof)
                                <a href="{{ asset($h->payment_proof) }}" target="_blank" class="badge bg-info-subtle text-info text-decoration-none mb-1 d-inline-block">
                                    <i class="bi bi-image me-1"></i>Lihat Bukti ({{ $h->payment_method ?? 'Transfer' }})
                                </a>
                            @endif
                            <button type="button" class="btn btn-sm btn-halopaw-mint" data-bs-toggle="modal" data-bs-target="#hotelUpdateModal{{ $h->id }}">
                                + Laporan Harian ({{ $h->updates->count() }})
                            </button>

                            <div class="modal fade" id="hotelUpdateModal{{ $h->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Laporan Harian: {{ $h->pet->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.hotels.update', $h->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="row g-2 mb-2">
                                                    <div class="col-6">
                                                        <label class="form-label small fw-semibold">Kondisi / Mood</label>
                                                        <select name="mood" class="form-select form-select-sm">
                                                            <option value="Aktif & Ceria">Aktif &amp; Ceria</option>
                                                            <option value="Tenang & Nyaman">Tenang &amp; Nyaman</option>
                                                            <option value="Sedang Adaptasi">Sedang Adaptasi</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label small fw-semibold">Nafsu Makan</label>
                                                        <select name="appetite" class="form-select form-select-sm">
                                                            <option value="Lahap">Lahap</option>
                                                            <option value="Normal">Normal</option>
                                                            <option value="Sedikit">Sedikit</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label small fw-semibold">Catatan Kegiatan</label>
                                                    <textarea name="notes" rows="2" class="form-control form-control-sm" required placeholder="Contoh: Sudah makan pagi habis dan bermain 30 menit."></textarea>
                                                </div>
                                                <div>
                                                    <label class="form-label small fw-semibold">Foto Kondisi (Opsional)</label>
                                                    <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-sm btn-halopaw-primary">Kirim ke Pemilik</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada reservasi Pet Hotel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
