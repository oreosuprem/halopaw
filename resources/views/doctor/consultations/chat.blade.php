@extends('layouts.dashboard')

@section('title', 'Ruang Chat Dokter – ' . $consultation->consultation_code)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0" style="color: #0F4C3A;">{{ $consultation->topic }}</h4>
        <div class="small text-muted">Pasien: <strong>{{ $consultation->pet->name }}</strong> ({{ $consultation->pet->species }}) &bull; Pemilik: <strong>{{ $consultation->user->name }}</strong></div>
    </div>
    <a href="{{ route('doctor.consultations') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-halopaw p-4 mb-3" style="max-height: 430px; overflow-y: auto;" id="docChatBox">
            @foreach($consultation->messages as $msg)
                @php $isMe = $msg->sender_id === Auth::id(); @endphp
                <div class="d-flex flex-column {{ $isMe ? 'align-items-end' : 'align-items-start' }} mb-3">
                    <div class="small text-muted mb-1">{{ $msg->sender->name }} &bull; {{ $msg->created_at->format('H:i') }}</div>
                    <div class="p-3 rounded-3 {{ $isMe ? 'text-white' : 'bg-light border' }}" style="max-width: 78%; {{ $isMe ? 'background-color: #0F4C3A;' : '' }}">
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
                <form action="{{ route('doctor.consultations.send', $consultation->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-7">
                            <input type="text" name="message" class="form-control" placeholder="Tulis balasan untuk pemilik hewan...">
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
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card-halopaw p-4">
            <h5 class="fw-bold mb-3">Ringkasan Pasien</h5>
            <ul class="list-unstyled small mb-3">
                <li>Nama: <strong>{{ $consultation->pet->name }}</strong></li>
                <li>Jenis/Ras: <strong>{{ $consultation->pet->species }} / {{ $consultation->pet->breed ?: '-' }}</strong></li>
                <li>Umur: <strong>{{ $consultation->pet->age_text }}</strong></li>
                <li>Alergi: <strong>{{ $consultation->pet->allergy_notes ?: 'Tidak ada' }}</strong></li>
            </ul>

            @if($consultation->status === 'active')
                <hr>
                <h6 class="fw-bold mb-2">Selesaikan Sesi &amp; Simpan Rekam Medis</h6>
                <form action="{{ route('doctor.consultations.finish', $consultation->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Diagnosis / Kesimpulan</label>
                        <textarea name="diagnosis_summary" rows="3" class="form-control form-control-sm" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Resep / Saran Perawatan</label>
                        <textarea name="prescription_notes" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <button type="submit" class="btn btn-sm btn-halopaw-primary w-100">Selesaikan Konsultasi</button>
                </form>
            @else
                <div class="alert alert-secondary small mb-0">
                    <strong>Selesai:</strong> {{ $consultation->diagnosis_summary }}
                </div>
            @endif
        </div>
    </div>
</div>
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
    const docBox = document.getElementById('docChatBox');
    if (docBox) docBox.scrollTop = docBox.scrollHeight;

    @if($consultation->status === 'active')
    let lastCount = {{ $consultation->messages->count() }};
    const msgUrl = "{{ route('doctor.consultations.messages', $consultation->id) }}";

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
                docBox.innerHTML = data.messages.map(m => `
                    <div class="d-flex flex-column ${m.is_me ? 'align-items-end' : 'align-items-start'} mb-3">
                        <div class="small text-muted mb-1">${escapeHtml(m.sender_name)} &bull; ${escapeHtml(m.time)}</div>
                        <div class="p-3 rounded-3 ${m.is_me ? 'text-white' : 'bg-light border'}" style="max-width: 78%; ${m.is_me ? 'background-color: #0F4C3A;' : ''}">
                            ${m.message ? `<div>${escapeHtml(m.message)}</div>` : ''}
                            ${m.attachment ? `<a href="${m.attachment}" target="_blank"><img src="${m.attachment}" alt="Lampiran" class="img-fluid rounded mt-2" style="max-height: 220px;"></a>` : ''}
                        </div>
                    </div>
                `).join('');
                docBox.scrollTop = docBox.scrollHeight;
            }
        } catch (e) {}
    }, 4000);
    @endif
</script>
@endsection
