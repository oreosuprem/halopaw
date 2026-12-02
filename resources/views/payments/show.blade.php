@extends('layouts.dashboard')

@section('title', 'Pembayaran ' . $code)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1" style="color: #0F4C3A;">Instruksi Pembayaran {{ $label }}</h3>
        <p class="small text-muted mb-0">Kode Transaksi: <strong>{{ $code }}</strong></p>
    </div>
    <a href="{{ $type === 'order' ? route('shop.orders.show', $record->id) : route('customer.history') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>

@if($record->payment_rejection_reason)
    <div class="alert alert-danger small">
        <strong>Catatan Pembayaran:</strong> {{ $record->payment_rejection_reason }}
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-halopaw p-4">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                <div>
                    <div class="small text-muted">Total Tagihan</div>
                    <div class="fs-4 fw-bold text-success">Rp{{ number_format($total, 0, ',', '.') }}</div>
                    @if($record->paid_amount > 0)
                        <div class="small text-muted">Sudah Dibayar: <strong>Rp{{ number_format($record->paid_amount, 0, ',', '.') }}</strong> &bull; Sisa: <strong>Rp{{ number_format(max(0, $total - $record->paid_amount), 0, ',', '.') }}</strong></div>
                    @endif
                </div>
                <div class="text-end">
                    @php
                        $statusMeta = match($record->payment_status ?? 'unpaid') {
                            'paid' => ['bg-success text-white', 'Lunas'],
                            'waiting_verification' => ['bg-warning text-dark', 'Menunggu Verifikasi'],
                            'rejected' => ['bg-danger text-white', 'Ditolak'],
                            'refunded' => ['bg-secondary text-white', 'Refunded'],
                            default => ['bg-danger-subtle text-danger', 'Belum Dibayar'],
                        };
                    @endphp
                    <span class="badge {{ $statusMeta[0] }} px-3 py-2">{{ $statusMeta[1] }}</span>
                    @if($record->payment_due_at && !in_array($record->payment_status, ['paid', 'refunded']) && $record->status !== 'cancelled')
                        <div class="small text-danger mt-2 fw-semibold" id="countdown-timer" data-due="{{ $record->payment_due_at->toIso8601String() }}">
                            Batas bayar: {{ $record->payment_due_at->format('d M Y H:i') }} WIB
                        </div>
                    @endif
                </div>
            </div>

            @if($record->payment_status !== 'paid' && $record->status !== 'cancelled')
                <div class="mb-4">
                    <label class="form-label fw-semibold small">Pilih Metode Pembayaran</label>
                    <select id="payment_channel" class="form-select" required>
                        @foreach(['QRIS', 'BCA VA', 'Mandiri VA'] as $ch)
                            <option value="{{ $ch }}" {{ $selectedChannel === $ch ? 'selected' : '' }}>{{ $ch }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="p-3 rounded-3 border" style="background-color: #f8fcfa;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold small" style="color: #0F4C3A;">Pembayaran Selesai</span>
                        <span class="badge bg-success-subtle text-success">Verifikasi Otomatis</span>
                    </div>
                    <p class="small text-muted mb-3">
                        Setelah menyelesaikan pembayaran sebesar <strong>Rp{{ number_format($payableAmount, 0, ',', '.') }}</strong> melalui <strong id="sim-channel-label">{{ $selectedChannel }}</strong>, klik tombol di bawah ini.
                    </p>
                    <form action="{{ route('payment.simulate', [$type, $record->id]) }}" method="POST">
                        @csrf
                        <input type="hidden" name="payment_channel" id="sim-channel-input" value="{{ $selectedChannel }}">
                        <button type="submit" class="btn btn-halopaw-primary w-100">
                            <i class="bi bi-check-circle-fill me-1"></i>Pembayaran Selesai (Rp{{ number_format($payableAmount, 0, ',', '.') }})
                        </button>
                    </form>
                </div>
            @else
                <div class="alert alert-success mb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span>Pembayaran untuk transaksi ini sudah selesai atau tidak memerlukan tindakan tambahan.</span>
                    @if($type === 'consultation' && $record->payment_status === 'paid')
                        <a href="{{ route('customer.consultations.chat', $record->id) }}" class="btn btn-sm btn-success">Buka Ruang Chat Dokter</a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-halopaw p-4 text-center">
            <h6 class="fw-bold mb-1" style="color: #0F4C3A;" id="detail-channel-title">
                {{ $selectedChannel === 'QRIS' ? 'Pembayaran QRIS' : ($selectedChannel === 'BCA VA' ? 'Virtual Account Bank BCA' : 'Virtual Account Bank Mandiri') }}
            </h6>
            <div class="small text-muted mb-2" id="detail-ref-label">
                {{ $selectedChannel === 'QRIS' ? 'Kode Referensi QRIS:' : 'Nomor Virtual Account:' }}
            </div>

            <div class="p-2 rounded-3 bg-light border fw-bold fs-5 mb-3 d-flex justify-content-center align-items-center gap-2">
                <span id="detail-ref-value">{{ $channelRefs[$selectedChannel] }}</span>
                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" id="copy-ref-btn" title="Salin Kode">Salin</button>
            </div>

            <div id="qris-barcode-box" class="{{ $selectedChannel === 'QRIS' ? '' : 'd-none' }}">
                <div class="d-inline-block p-3 bg-white border rounded-3 mb-3">
                    @if(!empty($qrisImage))
                        <img src="{{ asset($qrisImage) }}" alt="QRIS HALOPAW" class="img-fluid" style="max-width: 210px; max-height: 210px; object-fit: contain;">
                    @else
                        <svg width="140" height="140" viewBox="0 0 100 100" aria-label="QRIS HALOPAW">
                            <rect width="100" height="100" fill="#ffffff"/>
                            <rect x="8" y="8" width="24" height="24" fill="#0F4C3A"/>
                            <rect x="13" y="13" width="14" height="14" fill="#ffffff"/>
                            <rect x="17" y="17" width="6" height="6" fill="#0F4C3A"/>
                            <rect x="68" y="8" width="24" height="24" fill="#0F4C3A"/>
                            <rect x="73" y="13" width="14" height="14" fill="#ffffff"/>
                            <rect x="77" y="17" width="6" height="6" fill="#0F4C3A"/>
                            <rect x="8" y="68" width="24" height="24" fill="#0F4C3A"/>
                            <rect x="13" y="73" width="14" height="14" fill="#ffffff"/>
                            <rect x="17" y="77" width="6" height="6" fill="#0F4C3A"/>
                            <rect x="40" y="14" width="8" height="8" fill="#10B981"/>
                            <rect x="52" y="20" width="8" height="8" fill="#0F4C3A"/>
                            <rect x="40" y="38" width="20" height="20" fill="#0F4C3A"/>
                            <rect x="45" y="43" width="10" height="10" fill="#10B981"/>
                            <rect x="66" y="42" width="12" height="12" fill="#0F4C3A"/>
                            <rect x="42" y="68" width="14" height="14" fill="#0F4C3A"/>
                            <rect x="64" y="68" width="22" height="10" fill="#10B981"/>
                            <rect x="70" y="82" width="16" height="10" fill="#0F4C3A"/>
                        </svg>
                    @endif
                </div>
                <div class="small text-muted">Scan barcode QRIS di atas menggunakan GoPay, OVO, DANA, ShopeePay, atau Mobile Banking.</div>
            </div>

            <div id="va-instruction-box" class="{{ $selectedChannel === 'QRIS' ? 'd-none' : '' }} text-start small bg-light border rounded-3 p-3">
                <div class="fw-bold mb-1" id="va-bank-guide-title">
                    {{ $selectedChannel === 'BCA VA' ? 'Cara Bayar via BCA Virtual Account:' : 'Cara Bayar via Mandiri Virtual Account:' }}
                </div>
                <ol class="mb-0 ps-3 text-muted" id="va-bank-guide-steps">
                    @if($selectedChannel === 'BCA VA')
                        <li>Buka aplikasi <strong>myBCA / BCA mobile</strong>, pilih menu <strong>m-Transfer &rarr; BCA Virtual Account</strong>.</li>
                        <li>Masukkan nomor VA <strong>{{ $channelRefs['BCA VA'] }}</strong>.</li>
                        <li>Periksa nominal tagihan lalu masukkan PIN BCA Anda.</li>
                    @else
                        <li>Buka aplikasi <strong>Livin' by Mandiri</strong>, pilih menu <strong>Bayar &rarr; Multipayment / Virtual Account</strong>.</li>
                        <li>Masukkan nomor VA <strong>{{ $channelRefs['Mandiri VA'] }}</strong>.</li>
                        <li>Periksa nominal tagihan lalu konfirmasi dengan PIN Livin' Anda.</li>
                    @endif
                </ol>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const channelSelect = document.getElementById('payment_channel');
    const optionSelect = document.getElementById('payment_option');
    const refs = @json($channelRefs);

    const detailTitle = document.getElementById('detail-channel-title');
    const detailRefLabel = document.getElementById('detail-ref-label');
    const detailRefValue = document.getElementById('detail-ref-value');
    const qrisBox = document.getElementById('qris-barcode-box');
    const vaBox = document.getElementById('va-instruction-box');
    const vaTitle = document.getElementById('va-bank-guide-title');
    const vaSteps = document.getElementById('va-bank-guide-steps');
    const simChannelLabel = document.getElementById('sim-channel-label');
    const simChannelInput = document.getElementById('sim-channel-input');
    const simOptionInput = document.getElementById('sim-option-input');
    const copyBtn = document.getElementById('copy-ref-btn');

    function updateChannelView() {
        if (!channelSelect) return;
        const ch = channelSelect.value;
        const code = refs[ch] || '';

        if (detailRefValue) detailRefValue.textContent = code;
        if (simChannelLabel) simChannelLabel.textContent = ch;
        if (simChannelInput) simChannelInput.value = ch;

        if (ch === 'QRIS') {
            if (detailTitle) detailTitle.textContent = 'Pembayaran QRIS';
            if (detailRefLabel) detailRefLabel.textContent = 'Kode Referensi QRIS:';
            qrisBox?.classList.remove('d-none');
            vaBox?.classList.add('d-none');
        } else if (ch === 'BCA VA') {
            if (detailTitle) detailTitle.textContent = 'Virtual Account Bank BCA';
            if (detailRefLabel) detailRefLabel.textContent = 'Nomor Virtual Account BCA:';
            qrisBox?.classList.add('d-none');
            vaBox?.classList.remove('d-none');
            if (vaTitle) vaTitle.textContent = 'Cara Bayar via BCA Virtual Account:';
            if (vaSteps) {
                vaSteps.innerHTML = `
                    <li>Buka aplikasi <strong>myBCA / BCA mobile</strong>, pilih menu <strong>m-Transfer &rarr; BCA Virtual Account</strong>.</li>
                    <li>Masukkan nomor VA <strong>${code}</strong>.</li>
                    <li>Periksa nominal tagihan lalu masukkan PIN BCA Anda.</li>`;
            }
        } else {
            if (detailTitle) detailTitle.textContent = 'Virtual Account Bank Mandiri';
            if (detailRefLabel) detailRefLabel.textContent = 'Nomor Virtual Account Mandiri:';
            qrisBox?.classList.add('d-none');
            vaBox?.classList.remove('d-none');
            if (vaTitle) vaTitle.textContent = 'Cara Bayar via Mandiri Virtual Account:';
            if (vaSteps) {
                vaSteps.innerHTML = `
                    <li>Buka aplikasi <strong>Livin' by Mandiri</strong>, pilih menu <strong>Bayar &rarr; Multipayment / Virtual Account</strong>.</li>
                    <li>Masukkan nomor VA <strong>${code}</strong>.</li>
                    <li>Periksa nominal tagihan lalu konfirmasi dengan PIN Livin' Anda.</li>`;
            }
        }
    }

    channelSelect?.addEventListener('change', updateChannelView);
    optionSelect?.addEventListener('change', () => {
        if (simOptionInput) simOptionInput.value = optionSelect.value;
    });

    copyBtn?.addEventListener('click', async () => {
        if (!detailRefValue) return;
        try {
            await navigator.clipboard.writeText(detailRefValue.textContent.trim());
            copyBtn.textContent = 'Tersalin!';
            setTimeout(() => { copyBtn.textContent = 'Salin'; }, 1500);
        } catch (e) {}
    });

    const el = document.getElementById('countdown-timer');
    if (el) {
        const due = new Date(el.dataset.due).getTime();
        function tick() {
            const diff = due - Date.now();
            if (diff <= 0) {
                el.textContent = 'Batas waktu pembayaran telah berakhir.';
                return;
            }
            const hrs = Math.floor(diff / 3600000);
            const mins = Math.floor((diff % 3600000) / 60000);
            const secs = Math.floor((diff % 60000) / 1000);
            el.textContent = `Sisa waktu bayar: ${hrs}j ${mins}m ${secs}d`;
        }
        tick();
        setInterval(tick, 1000);
    }
});
</script>
@endsection
