@extends('layouts.dashboard')

@section('title', 'Buat Reservasi Pet Hotel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Reservasi Penitipan Pet Hotel</h3>
    <a href="{{ route('customer.hotel') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>

<div class="row g-3 mb-4">
    @php
        $roomImages = [
            'Standard' => 'images/facilities/hotel-standard.jpg',
            'Deluxe AC' => 'images/facilities/hotel-deluxe.jpg',
            'VIP Suite' => 'images/facilities/hotel-vip.jpg',
        ];
    @endphp
    @foreach($rooms as $r)
        @php($info = $availability[$r['type']] ?? ['capacity' => $r['capacity'], 'available' => $r['capacity'], 'is_full' => false])
        <div class="col-md-4">
            <div class="card-halopaw p-3 h-100">
                <div class="rounded-3 overflow-hidden mb-2 position-relative" style="aspect-ratio: 4 / 3;">
                    <img src="{{ asset($roomImages[$r['type']] ?? 'images/facilities/hotel-standard.jpg') }}" alt="{{ $r['type'] }}" class="w-100 h-100 d-block" style="object-fit: cover; object-position: center center;">
                    <span id="badge-{{ Str::slug($r['type']) }}" class="badge position-absolute top-0 end-0 m-2 {{ $info['is_full'] ? 'bg-danger' : 'bg-success' }}">
                        {{ $info['is_full'] ? 'FULL' : 'Tersedia ' . $info['available'] . ' / ' . $info['capacity'] . ' Kamar' }}
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h6 class="fw-bold mb-0">{{ $r['type'] }}</h6>
                    <span class="badge bg-success-subtle text-success">Rp{{ number_format($r['price'], 0, ',', '.') }}/mlm</span>
                </div>
                <p class="small text-muted mb-0">{{ $r['desc'] }}</p>
            </div>
        </div>
    @endforeach
</div>

<div class="card-halopaw p-4" style="max-width: 760px;">
    @if($pets->isEmpty())
        <div class="alert alert-warning mb-0">Tambahkan data hewan terlebih dahulu di menu <a href="{{ route('customer.pets.create') }}">Hewan Peliharaan</a>.</div>
    @else
        <form action="{{ route('customer.hotel.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Pilih Hewan</label>
                    <select name="pet_id" class="form-select" required>
                        @foreach($pets as $pet)
                            <option value="{{ $pet->id }}">{{ $pet->name }} ({{ $pet->species }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tipe Kamar</label>
                    <select name="room_type" id="roomTypeSelect" class="form-select" required>
                        @foreach($rooms as $r)
                            @php($info = $availability[$r['type']] ?? ['available' => $r['capacity'], 'is_full' => false])
                            <option value="{{ $r['type'] }}"
                                    data-price="{{ $r['price'] }}"
                                    data-type="{{ $r['type'] }}"
                                    data-slug="{{ Str::slug($r['type']) }}"
                                    {{ $info['is_full'] ? 'disabled' : '' }}>
                                {{ $r['type'] }} – Rp{{ number_format($r['price'], 0, ',', '.') }}/malam ({{ $info['is_full'] ? 'FULL' : 'Tersedia ' . $info['available'] . ' kamar' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Check-In</label>
                    <input type="date" name="check_in_date" id="checkIn" value="{{ old('check_in_date', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Check-Out</label>
                    <input type="date" name="check_out_date" id="checkOut" value="{{ old('check_out_date', now()->addDays(3)->toDateString()) }}" min="{{ now()->addDay()->toDateString() }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold">Estimasi Biaya (<span id="nightsCount">2</span> malam):</span>
                        <span class="fw-bold text-success fs-5" id="estimatedTotal">Rp150.000</span>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Instruksi Makan</label>
                    <textarea name="feeding_instructions" rows="2" class="form-control" placeholder="Jadwal dan takaran pakan harian...">{{ old('feeding_instructions') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Permintaan Khusus</label>
                    <textarea name="special_requests" rows="2" class="form-control" placeholder="Contoh: Kirim foto harian, bawa mainan favorit...">{{ old('special_requests') }}</textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-halopaw-primary px-4">Konfirmasi Reservasi Pet Hotel</button>
                </div>
            </div>
        </form>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function updateHotelEstimate() {
        const select = document.getElementById('roomTypeSelect');
        const checkIn = new Date(document.getElementById('checkIn').value);
        const checkOut = new Date(document.getElementById('checkOut').value);
        if (!select || isNaN(checkIn) || isNaN(checkOut)) return;

        const price = parseInt(select.options[select.selectedIndex].dataset.price || '75000', 10);
        const diffDays = Math.max(1, Math.round((checkOut - checkIn) / (1000 * 60 * 60 * 24)));
        document.getElementById('nightsCount').textContent = diffDays;
        document.getElementById('estimatedTotal').textContent = 'Rp' + (diffDays * price).toLocaleString('id-ID');
    }

    async function refreshRoomAvailability() {
        const checkInEl = document.getElementById('checkIn');
        const checkOutEl = document.getElementById('checkOut');
        const select = document.getElementById('roomTypeSelect');
        if (!checkInEl || !checkOutEl || !select) return;

        try {
            const url = `{{ route('customer.hotel.availability') }}?check_in=${encodeURIComponent(checkInEl.value)}&check_out=${encodeURIComponent(checkOutEl.value)}`;
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            const rooms = data.rooms || {};

            let firstAvailable = null;
            Array.from(select.options).forEach(opt => {
                const type = opt.dataset.type;
                const slug = opt.dataset.slug;
                const price = parseInt(opt.dataset.price || '75000', 10);
                const info = rooms[type];
                if (!info) return;

                opt.disabled = info.is_full;
                opt.textContent = `${type} – Rp${price.toLocaleString('id-ID')}/malam (${info.is_full ? 'FULL' : 'Tersedia ' + info.available + ' kamar'})`;
                if (!info.is_full && firstAvailable === null) {
                    firstAvailable = opt.value;
                }

                const badge = document.getElementById('badge-' + slug);
                if (badge) {
                    badge.className = `badge position-absolute top-0 end-0 m-2 ${info.is_full ? 'bg-danger' : 'bg-success'}`;
                    badge.textContent = info.is_full ? 'FULL' : `Tersedia ${info.available} / ${info.capacity} Kamar`;
                }
            });

            if (select.selectedOptions[0]?.disabled && firstAvailable !== null) {
                select.value = firstAvailable;
            }
            updateHotelEstimate();
        } catch (e) {}
    }

    document.getElementById('roomTypeSelect')?.addEventListener('change', updateHotelEstimate);
    document.getElementById('checkIn')?.addEventListener('change', () => { updateHotelEstimate(); refreshRoomAvailability(); });
    document.getElementById('checkOut')?.addEventListener('change', () => { updateHotelEstimate(); refreshRoomAvailability(); });
    document.addEventListener('DOMContentLoaded', () => { updateHotelEstimate(); refreshRoomAvailability(); });
</script>
@endsection
