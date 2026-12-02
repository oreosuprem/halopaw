@php($pickerId = $pickerId ?? 'locPicker')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
    <label class="form-label fw-semibold mb-0">{{ $label ?? 'Alamat Lengkap' }}</label>
    <button type="button" id="{{ $pickerId }}GpsBtn" class="btn btn-sm btn-outline-success">
        <i class="bi bi-geo-alt-fill me-1"></i>Set Location (Gunakan Lokasi Saya)
    </button>
</div>
<textarea name="{{ $addressName }}" id="{{ $pickerId }}Address" rows="2" class="form-control mb-2" required>{{ $addressValue }}</textarea>
<input type="hidden" name="{{ $latName }}" id="{{ $pickerId }}Lat" value="{{ old($latName) }}">
<input type="hidden" name="{{ $lngName }}" id="{{ $pickerId }}Lng" value="{{ old($lngName) }}">
<div id="{{ $pickerId }}Map" class="rounded-3 border mb-1" style="height: 220px; width: 100%; background-color: #f8fcfa;"></div>
<div class="small text-muted" id="{{ $pickerId }}CoordsText">Klik pada peta atau tekan "Set Location" untuk menandai titik lokasi pengiriman.</div>

<script>
(function () {
    function ensureLeaflet(callback) {
        if (!document.querySelector('link[href*="leaflet.css"]')) {
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            document.head.appendChild(link);
        }

        if (typeof L !== 'undefined') {
            callback();
            return;
        }

        let script = document.querySelector('script[src*="leaflet.js"]');
        if (!script) {
            script = document.createElement('script');
            script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
            document.body.appendChild(script);
        }
        script.addEventListener('load', callback);
    }

    function initLocationPicker() {
        const mapEl = document.getElementById('{{ $pickerId }}Map');
        if (!mapEl || typeof L === 'undefined' || mapEl.dataset.leafletInit) return;
        mapEl.dataset.leafletInit = '1';

        const latInput = document.getElementById('{{ $pickerId }}Lat');
        const lngInput = document.getElementById('{{ $pickerId }}Lng');
        const addrInput = document.getElementById('{{ $pickerId }}Address');
        const cityInput = @json($cityInputId ?? null) ? document.getElementById(@json($cityInputId ?? '')) : null;
        const coordsText = document.getElementById('{{ $pickerId }}CoordsText');
        const gpsBtn = document.getElementById('{{ $pickerId }}GpsBtn');

        const defaultLat = parseFloat(latInput.value) || -6.4025;
        const defaultLng = parseFloat(lngInput.value) || 106.7942;

        const map = L.map(mapEl).setView([defaultLat, defaultLng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        setTimeout(() => map.invalidateSize(), 250);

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
            document.dispatchEvent(new CustomEvent('halopaw:location-changed', {
                detail: { pickerId: '{{ $pickerId }}', lat: roundedLat, lng: roundedLng }
            }));

            if (fetchAddress) {
                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${roundedLat}&lon=${roundedLng}`);
                    if (res.ok) {
                        const data = await res.json();
                        if (data.display_name) {
                            addrInput.value = data.display_name;
                        }
                        if (cityInput && data.address) {
                            const detectedCity = data.address.city || data.address.town || data.address.county || data.address.state_district;
                            if (detectedCity) cityInput.value = detectedCity;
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
                    coordsText.textContent = 'Gagal mengakses GPS (pastikan izin lokasi aktif). Silakan klik titik lokasi langsung pada peta.';
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => ensureLeaflet(initLocationPicker));
    } else {
        ensureLeaflet(initLocationPicker);
    }
})();
</script>
