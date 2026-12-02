@extends('layouts.dashboard')

@section('title', 'Chat Konsultasi – ' . $consultation->consultation_code)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h4 class="fw-bold mb-0" style="color: #0F4C3A;">{{ $consultation->topic }}</h4>
        <div class="small text-muted">Pasien: <strong>{{ $consultation->pet->name }}</strong> &bull; Dokter: <strong>{{ $consultation->doctor->name }}</strong></div>
    </div>
    <div class="d-flex gap-2">
        @if($consultation->status === 'active')
            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#endChatModal">
                <i class="bi bi-check2-circle me-1"></i>Akhiri Chat
            </button>
        @endif
        <a href="{{ route('customer.consultations') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
</div>

@if($consultation->status === 'active')
<div class="modal fade" id="endChatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold" style="color: #0F4C3A;">Konfirmasi Akhiri Chat</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-muted small">
                Apakah Anda sudah mendapatkan solusi untuk keluhan <strong>{{ $consultation->pet->name }}</strong> dan ingin mengakhiri sesi konsultasi ini?
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-sm btn-light px-3" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('customer.consultations.finish', $consultation->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger px-3">Akhiri Chat</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<div class="card-halopaw p-4 mb-3" style="max-height: 460px; overflow-y: auto;" id="chatScrollBox">
    @foreach($consultation->messages as $msg)
        @php $isMe = $msg->sender_id === Auth::id(); @endphp
        <div class="d-flex flex-column {{ $isMe ? 'align-items-end' : 'align-items-start' }} mb-3">
            <div class="small text-muted mb-1">{{ $msg->sender->name }} &bull; {{ $msg->created_at->format('H:i') }}</div>
            <div class="p-3 rounded-3 {{ $isMe ? 'text-white' : 'bg-light border' }}" style="max-width: 75%; {{ $isMe ? 'background-color: #0F4C3A;' : '' }}">
                @if($msg->message)
                    <div>{{ $msg->message }}</div>
                @endif
                @if($msg->attachment)
                    <img src="{{ asset($msg->attachment) }}" alt="Lampiran" class="img-fluid rounded mt-2 chat-zoom-img" style="max-height: 220px; cursor: zoom-in;" onclick="openChatLightbox('{{ asset($msg->attachment) }}')">
                @endif
            </div>
        </div>
    @endforeach
</div>

@if($consultation->status === 'active')
    <div class="card-halopaw p-3">
        <form action="{{ route('customer.consultations.send', $consultation->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-2 align-items-center">
                <div class="col-md-7">
                    <input type="text" name="message" class="form-control" placeholder="Tulis pesan untuk dokter...">
                </div>
                <div class="col-md-3">
                    <input type="file" name="attachment" class="form-control form-control-sm" accept="image/*">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-halopaw-mint w-100">Kirim</button>
                </div>
            </div>
        </form>
    </div>
@else
    <div class="alert alert-secondary d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <strong>Sesi Selesai.</strong> {{ $consultation->diagnosis_summary }}
            @if($consultation->prescription_notes)
                <br><strong>Resep/Saran:</strong> {{ $consultation->prescription_notes }}
            @endif
        </div>
        @include('customer.partials.doctor-review-modal', ['item' => $consultation, 'prefix' => 'chat'])
    </div>
@endif
@endsection

@section('scripts')
<!-- Chat Image Lightbox Modal -->
<div class="modal fade" id="chatLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-transparent">
            <div class="modal-body text-center p-0 position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                <img id="chatLightboxImg" src="" alt="Lampiran Chat" class="img-fluid rounded-4 shadow-lg bg-white p-2">
            </div>
        </div>
    </div>
</div>
<script>
    function openChatLightbox(src) {
        document.getElementById('chatLightboxImg').src = src;
        new bootstrap.Modal(document.getElementById('chatLightboxModal')).show();
    }
    const chatBox = document.getElementById('chatScrollBox');
    if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;

    @if($consultation->status === 'active')
    let lastCount = {{ $consultation->messages->count() }};
    const msgUrl = "{{ route('customer.consultations.messages', $consultation->id) }}";

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    setInterval(async () => {
        try {
            const res = await fetch(msgUrl, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            if (data.messages && data.messages.length !== lastCount) {
                lastCount = data.messages.length;
                chatBox.innerHTML = data.messages.map(m => `
                    <div class="d-flex flex-column ${m.is_me ? 'align-items-end' : 'align-items-start'} mb-3">
                        <div class="small text-muted mb-1">${escapeHtml(m.sender_name)} &bull; ${escapeHtml(m.time)}</div>
                        <div class="p-3 rounded-3 ${m.is_me ? 'text-white' : 'bg-light border'}" style="max-width: 75%; ${m.is_me ? 'background-color: #0F4C3A;' : ''}">
                            ${m.message ? `<div>${escapeHtml(m.message)}</div>` : ''}
                            ${m.attachment ? `<a href="${m.attachment}" target="_blank"><img src="${m.attachment}" alt="Lampiran" class="img-fluid rounded mt-2" style="max-height: 220px;"></a>` : ''}
                        </div>
                    </div>
                `).join('');
                chatBox.scrollTop = chatBox.scrollHeight;
            }
            if (data.status === 'completed') {
                window.location.reload();
            }
        } catch (e) {}
    }, 4000);
    @endif
</script>
@endsection
