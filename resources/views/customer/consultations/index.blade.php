@extends('layouts.dashboard')

@section('title', 'Konsultasi Chat Dokter')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Konsultasi Online dengan Dokter</h3>
    <a href="{{ route('customer.consultations.create') }}" class="btn btn-halopaw-mint">+ Mulai Konsultasi</a>
</div>

<div class="row g-3">
    @forelse($consultations as $con)
        <div class="col-md-6">
            <div class="card-halopaw p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-muted">{{ $con->consultation_code }}</span>
                        <div class="d-flex gap-1">
                            @php($isPaid = ($con->payment_status ?? 'unpaid') === 'paid' || ($con->fee ?? 0) <= 0)
                            <span class="badge {{ $isPaid ? 'bg-success-subtle text-success' : 'bg-warning text-dark' }}">
                                {{ $isPaid ? 'Lunas' : 'Belum Dibayar' }}
                            </span>
                            <span class="badge {{ $con->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $con->status === 'active' ? 'AKTIF' : 'SELESAI' }}
                            </span>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $con->topic }}</h5>
                    <p class="small text-muted mb-2">Pasien: <strong>{{ $con->pet->name }}</strong> &bull; Dokter: <strong>{{ $con->doctor->name }}</strong> &bull; Tarif: <strong>Rp{{ number_format($con->fee ?? 0, 0, ',', '.') }}</strong></p>
                    @if($con->diagnosis_summary)
                        <div class="p-2 rounded bg-light small mb-2">
                            @if(str_starts_with($con->diagnosis_summary, 'Terima kasih telah berkonsultasi'))
                                {{ $con->diagnosis_summary }}
                            @else
                                <strong>Ringkasan Diagnosis:</strong> {{ $con->diagnosis_summary }}
                            @endif
                        </div>
                    @endif
                </div>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @if($isPaid)
                        <a href="{{ route('customer.consultations.chat', $con->id) }}" class="btn btn-sm btn-halopaw-primary">Buka Ruang Chat</a>
                    @else
                        <a href="{{ route('payment.show', ['consultation', $con->id]) }}" class="btn btn-sm btn-success">
                            <i class="bi bi-credit-card me-1"></i>Bayar untuk Mulai Chat
                        </a>
                    @endif
                    @include('customer.partials.doctor-review-modal', ['item' => $con, 'prefix' => 'con'])
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card-halopaw p-5 text-center text-muted">Belum ada riwayat konsultasi online.</div>
        </div>
    @endforelse
</div>
@endsection
