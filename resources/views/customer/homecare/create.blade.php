@extends('layouts.dashboard')

@section('title', 'Pesan Homecare ke Rumah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Pesan Layanan Homecare</h3>
    <a href="{{ route('customer.homecares') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>

<div class="card-halopaw p-4" style="max-width: 720px;">
    @if($pets->isEmpty())
        <div class="alert alert-warning mb-0">Tambahkan data hewan terlebih dahulu di menu <a href="{{ route('customer.pets.create') }}">Hewan Peliharaan</a>.</div>
    @else
        <form action="{{ route('customer.homecares.store') }}" method="POST">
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
                    <label class="form-label fw-semibold">Jenis Layanan Homecare</label>
                    <select name="service_id" class="form-select" required>
                        @foreach($services as $svc)
                            <option value="{{ $svc->id }}">{{ $svc->name }} – Rp{{ number_format($svc->price, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Pilih Dokter</label>
                    <select name="doctor_id" id="homecareDoctorId" class="form-select" required>
                        @forelse($doctors as $doc)
                            <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                        @empty
                            <option value="" disabled selected>Tidak ada dokter tersedia pada tanggal ini</option>
                        @endforelse
                    </select>
                    <div id="homecareDoctorNote" class="form-text text-muted">Menampilkan dokter yang tersedia pada tanggal kunjungan.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nomor HP / WhatsApp</label>
                    <input type="tel" name="phone" value="{{ old('phone', Auth::user()->phone) }}" class="form-control" inputmode="numeric" minlength="10" maxlength="14" pattern="08[1-9][0-9]{7,11}" title="Harus diawali 08, hanya angka, panjang 10–14 digit" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal</label>
                    <input type="date" name="visit_date" id="homecareVisitDate" value="{{ old('visit_date', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jam</label>
                    <input type="time" name="visit_time" value="{{ old('visit_time', '09:00') }}" min="08:00" max="20:00" class="form-control" required>
                </div>
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                        <label class="form-label fw-semibold mb-0">Alamat Kunjungan Lengkap</label>
                        <button type="button" id="useMyLocationBtn" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-geo-alt-fill me-1"></i>Set Location (Gunakan Lokasi Saya)
                        </button>
                    </div>
                    <textarea name="address" id="homecareAddress" rows="2" class="form-control mb-2" required>{{ old('address', Auth::user()->address) }}</textarea>
                    <input type="hidden" name="latitude" id="homecareLat" value="{{ old('latitude') }}">
                    <input type="hidden" name="longitude" id="homecareLng" value="{{ old('longitude') }}">
                    <div id="homecareMap" class="rounded-3 border mb-1" style="height: 230px;"></div>
                    <div class="small text-muted" id="locationCoordsText">Klik pada peta atau tekan "Set Location" untuk menandai titik lokasi kunjungan dokter.</div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Keluhan / Catatan</label>
                    <textarea name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-halopaw-primary px-4">Kirim Permintaan Homecare</button>
                </div>
            </div>
        </form>
    @endif
</div>
@endsection

@section('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const hcDate = document.getElementById('homecareVisitDate');
    const hcDoc = document.getElementById('homecareDoctorId');
    const hcDocNote = document.getElementById('homecareDoctorNote');

    async function refreshHomecareDoctors() {
        if (!hcDate || !hcDoc || !hcDate.value) return;
        try {
            const res = await fetch(`{{ route('customer.doctors.available') }}?date=${encodeURIComponent(hcDate.value)}`, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            const currentVal = hcDoc.value;
            const docs = data.doctors || [];

            hcDoc.innerHTML = '';
            if (docs.length === 0) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.disabled = true;
                opt.selected = true;
                opt.textContent = `Tidak ada dokter tersedia pada hari ${data.day_name}`;
                hcDoc.appendChild(opt);
            } else {
                docs.forEach(doc => {
                    const opt = document.createElement('option');
                    opt.value = doc.id;
                    opt.textContent = doc.name;
                    if (String(doc.id) === String(currentVal)) opt.selected = true;
                    hcDoc.appendChild(opt);
                });
            }
            if (hcDocNote) {
                hcDocNote.textContent = `${docs.length} dokter tersedia`;
            }
        } catch (e) {}
    }

    hcDate?.addEventListener('change', refreshHomecareDoctors);
    refreshHomecareDoctors();

    const mapEl = document.getElementById('homecareMap');
    if (!mapEl || typeof L === 'undefined') return;

    const latInput = document.getElementById('homecareLat');
    const lngInput = document.getElementById('homecareLng');
    const addrInput = document.getElementById('homecareAddress');
    const coordsText = document.getElementById('locationCoordsText');
    const gpsBtn = document.getElementById('useMyLocationBtn');

    const defaultLat = parseFloat(latInput.value) || -6.4025;
    const defaultLng = parseFloat(lngInput.value) || 106.7942;

    const map = L.map('homecareMap').setView([defaultLat, defaultLng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let marker = null;

    async function setPin(lat, lng, fetchAddress = true) {
        const roundedLat = Number(lat).toFixed(6);
        const roundedLng = Number(lng).toFixed(6);
        latInput.value = roundedLat;
        lngInput.value = roundedLng;

        if (!marker) {
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            marker.on('dragend', () => {
                const pos = marker.getLatLng();
                setPin(pos.lat, pos.lng, true);
            });
        } else {
            marker.setLatLng([lat, lng]);
        }

        map.setView([lat, lng], 16);
        coordsText.textContent = `Titik lokasi diset: ${roundedLat}, ${roundedLng}`;

        if (fetchAddress) {
            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${roundedLat}&lon=${roundedLng}`);
                if (res.ok) {
                    const data = await res.json();
                    if (data.display_name) {
                        addrInput.value = data.display_name;
                    }
                }
            } catch (e) {}
        }
    }

    map.on('click', (e) => setPin(e.latlng.lat, e.latlng.lng, true));

    if (latInput.value && lngInput.value) {
        setPin(defaultLat, defaultLng, false);
    }

    gpsBtn?.addEventListener('click', () => {
        if (!navigator.geolocation) {
            coordsText.textContent = 'Browser Anda tidak mendukung GPS. Silakan klik titik pada peta.';
            return;
        }
        coordsText.textContent = 'Mengambil lokasi GPS Anda...';
        navigator.geolocation.getCurrentPosition(
            (pos) => setPin(pos.coords.latitude, pos.coords.longitude, true),
            () => {
                coordsText.textContent = 'Gagal mengakses GPS. Silakan klik titik lokasi langsung pada peta.';
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });
});
</script>
@endsection
