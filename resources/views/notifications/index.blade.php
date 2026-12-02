@extends('layouts.dashboard')

@section('title', 'Notifikasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1" style="color: #0F4C3A;">Notifikasi Akun</h3>
        <p class="text-muted small mb-0">Pembaruan status booking, konsultasi chat, rekam medis, dan pesanan.</p>
    </div>
    <form action="{{ route('notifications.read.all') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-success">
            <i class="bi bi-check2-all me-1"></i>Tandai Semua Dibaca
        </button>
    </form>
</div>

<div class="card-halopaw p-3">
    @forelse($notifications as $notif)
        <div class="d-flex justify-content-between align-items-start gap-3 p-3 rounded-3 mb-2 {{ $notif->is_read ? 'bg-white' : 'bg-success-subtle bg-opacity-25 border border-success-subtle' }}">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge {{ $notif->is_read ? 'bg-secondary' : 'bg-success' }} text-uppercase">{{ $notif->type }}</span>
                    <span class="fw-bold">{{ $notif->title }}</span>
                    @if(! $notif->is_read)
                        <span class="badge bg-danger">Baru</span>
                    @endif
                </div>
                <p class="small text-muted mb-1">{{ $notif->message }}</p>
                <small class="text-secondary">{{ $notif->created_at->diffForHumans() }}</small>
            </div>
            <form action="{{ route('notifications.read', $notif->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-dark">
                    {{ $notif->link ? 'Buka' : 'Tandai Dibaca' }}
                </button>
            </form>
        </div>
    @empty
        <div class="text-center py-5 text-muted">
            <i class="bi bi-bell-slash fs-1 d-block mb-2"></i>
            Belum ada notifikasi.
        </div>
    @endforelse

    <div class="mt-3">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
