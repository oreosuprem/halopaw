@extends('layouts.dashboard')

@section('title', 'Checkout Pesanan')

@section('content')
<h3 class="fw-bold mb-4" style="color: #0F4C3A;">Checkout &amp; Pengiriman</h3>

<form action="{{ route('shop.checkout.process') }}" method="POST">
    @csrf
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-halopaw p-4">
                <h5 class="fw-bold mb-3">Alamat &amp; Metode Pembayaran</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Penerima</label>
                        <input type="text" name="shipping_name" value="{{ old('shipping_name', $user->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor HP / WA</label>
                        <input type="tel" name="shipping_phone" value="{{ old('shipping_phone', $user->phone) }}" class="form-control" inputmode="numeric" minlength="10" maxlength="14" pattern="08[1-9][0-9]{7,11}" title="Harus diawali 08, hanya angka, panjang 10–14 digit" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Kota / Kabupaten</label>
                        <input type="text" name="shipping_city" id="shippingCityInput" value="{{ old('shipping_city', $user->city) }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        @include('partials.location-picker', [
                            'pickerId' => 'checkoutLoc',
                            'label' => 'Alamat Lengkap',
                            'addressName' => 'shipping_address',
                            'addressValue' => old('shipping_address', $user->address),
                            'latName' => 'shipping_latitude',
                            'lngName' => 'shipping_longitude',
                            'cityInputId' => 'shippingCityInput',
                        ])
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Metode Pembayaran</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="QRIS">QRIS</option>
                            <option value="BCA VA">BCA VA (Virtual Account)</option>
                            <option value="Mandiri VA">Mandiri VA (Virtual Account)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kode Promo (Opsional)</label>
                        <div class="input-group">
                            <input type="text" name="promo_code" id="promoInput" value="{{ old('promo_code') }}" class="form-control" placeholder="Contoh: PAWSEHAT10">
                            <button type="button" id="applyPromoBtn" class="btn btn-outline-success">Terapkan</button>
                        </div>
                        <div id="promoFeedback" class="small mt-1"></div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Catatan Pesanan</label>
                        <input type="text" name="notes" value="{{ old('notes') }}" class="form-control" placeholder="Opsional">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-halopaw p-4">
                <h5 class="fw-bold mb-3">Item Pesanan</h5>
                @foreach($items as $item)
                    <div class="d-flex justify-content-between small mb-2">
                        <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                        <strong>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between small mb-2">
                    <span>Subtotal</span>
                    <strong>Rp{{ number_format($subtotal, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span>Ongkos Kirim <small class="text-muted" id="shippingDistanceLabel"></small></span>
                    <strong id="shippingFeeVal">Rp{{ number_format($shippingFee, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex justify-content-between small mb-3 text-success d-none" id="discountRow">
                    <span>Diskon Promo</span>
                    <strong id="discountVal">-Rp0</strong>
                </div>
                <div class="d-flex justify-content-between mb-4 pt-2 border-top">
                    <span class="fw-bold">Total Tagihan</span>
                    <span class="fw-bold fs-5 text-success" id="checkoutTotalVal">Rp{{ number_format($subtotal + $shippingFee, 0, ',', '.') }}</span>
                </div>

                @if($promos->isNotEmpty())
                    <div class="p-3 rounded-3 bg-light small mb-3">
                        <div class="fw-bold mb-1">Promo Tersedia:</div>
                        @foreach($promos as $pr)
                            <div><code>{{ $pr->code }}</code> – {{ $pr->title }}</div>
                        @endforeach
                    </div>
                @endif

                <button type="submit" class="btn btn-halopaw-primary w-100 py-2">Buat Pesanan Sekarang</button>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    let currentShipping = {{ (int) $shippingFee }};
    let currentDiscount = 0;
    const subtotalVal = {{ (int) $subtotal }};

    function refreshCheckoutSummary() {
        const totalEl = document.getElementById('checkoutTotalVal');
        if (totalEl) {
            totalEl.textContent = 'Rp' + Math.max(0, subtotalVal + currentShipping - currentDiscount).toLocaleString('id-ID');
        }
    }

    document.addEventListener('halopaw:location-changed', async function (ev) {
        if (ev.detail?.pickerId !== 'checkoutLoc') return;
        try {
            const res = await fetch(`{{ route('pricing.distance') }}?mode=shop&lat=${ev.detail.lat}&lng=${ev.detail.lng}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            currentShipping = Number(data.fee || currentShipping);
            const feeEl = document.getElementById('shippingFeeVal');
            const distEl = document.getElementById('shippingDistanceLabel');
            if (feeEl) feeEl.textContent = 'Rp' + currentShipping.toLocaleString('id-ID');
            if (distEl && data.distance_km !== null) distEl.textContent = `(${data.distance_km} km dari klinik)`;
            refreshCheckoutSummary();
        } catch (e) {}
    });

    document.getElementById('applyPromoBtn')?.addEventListener('click', async function () {
        const code = document.getElementById('promoInput').value.trim();
        const subtotal = subtotalVal;
        const feedback = document.getElementById('promoFeedback');
        const discountRow = document.getElementById('discountRow');
        const discountVal = document.getElementById('discountVal');

        const res = await fetch("{{ route('shop.promo.check') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ code, subtotal })
        });
        const data = await res.json();
        feedback.textContent = data.message;
        feedback.className = 'small mt-1 ' + (data.valid ? 'text-success fw-semibold' : 'text-danger');

        if (data.valid) {
            currentDiscount = Number(data.discount_amount || 0);
            discountRow.classList.remove('d-none');
            discountVal.textContent = '-Rp' + currentDiscount.toLocaleString('id-ID');
        } else {
            currentDiscount = 0;
            discountRow.classList.add('d-none');
        }
        refreshCheckoutSummary();
    });
</script>
@endsection
