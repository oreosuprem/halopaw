@extends('layouts.dashboard')

@section('title', 'Buat Janji Temu Klinik')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Booking Pemeriksaan, Vaksin, Steril &amp; Scaling</h3>
    <a href="{{ route('customer.appointments') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
</div>

<div class="card-halopaw p-4" style="max-width: 720px;">
    @if($pets->isEmpty())
        <div class="alert alert-warning mb-0">
            Anda belum memiliki data hewan peliharaan. <a href="{{ route('customer.pets.create') }}" class="fw-bold">Tambahkan hewan terlebih dahulu</a>.
        </div>
    @else
        <form action="{{ route('customer.appointments.store') }}" method="POST">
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
                    <label class="form-label fw-semibold">Pilih Dokter Hewan</label>
                    <select name="doctor_id" id="doctor_id" class="form-select" required>
                        @foreach($doctors as $doc)
                            <option value="{{ $doc->id }}" {{ old('doctor_id') == $doc->id ? 'selected' : '' }}>{{ $doc->name }}</option>
                        @endforeach
                    </select>
                    <div id="doctor-day-note" class="form-text text-muted">Hanya menampilkan dokter yang praktik pada tanggal dipilih.</div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Pilih Layanan / Tindakan Medis</label>
                    <select name="service_id" id="service_id" class="form-select" required>
                        @foreach($services as $svc)
                            <option value="{{ $svc->id }}" data-category="{{ $svc->category }}" {{ $selectedCategory === $svc->category ? 'selected' : '' }}>
                                [{{ strtoupper($svc->category) }}] {{ $svc->name }} – Rp{{ number_format($svc->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Kunjungan</label>
                    <input type="date" name="appointment_date" id="appointment_date" value="{{ old('appointment_date', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jam Kunjungan (WIB)</label>
                    <input type="time" name="appointment_time" id="appointment_time" value="{{ old('appointment_time', '09:00') }}" min="08:00" max="20:00" class="form-control" required>
                    <div id="booked-slots-note" class="form-text text-danger d-none"></div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Keluhan / Catatan Tambahan</label>
                    <textarea name="complaint" rows="3" class="form-control" placeholder="Jelaskan kondisi atau permintaan khusus...">{{ old('complaint') }}</textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-halopaw-primary px-4">Kirim Booking Klinik</button>
                </div>
            </div>
        </form>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const doctorSelect = document.getElementById('doctor_id');
    const serviceSelect = document.getElementById('service_id');
    const dateInput = document.getElementById('appointment_date');
    const bookedNoteEl = document.getElementById('booked-slots-note');
    const doctorNoteEl = document.getElementById('doctor-day-note');

    if (!doctorSelect || !dateInput) return;

    async function refreshDoctorsAndSlots() {
        const date = dateInput.value;
        const category = serviceSelect?.selectedOptions[0]?.dataset.category || '';
        if (!date) return;

        try {
            const docUrl = `{{ route('customer.doctors.available') }}?date=${encodeURIComponent(date)}&category=${encodeURIComponent(category)}`;
            const res = await fetch(docUrl, { headers: { 'Accept': 'application/json' } });
            if (res.ok) {
                const data = await res.json();
                const currentVal = doctorSelect.value;
                const docs = data.doctors || [];
                doctorSelect.innerHTML = '';

                if (docs.length === 0) {
                    const opt = document.createElement('option');
                    opt.value = '';
                    opt.disabled = true;
                    opt.selected = true;
                    opt.textContent = `Tidak ada dokter tersedia pada hari ${data.day_name}`;
                    doctorSelect.appendChild(opt);
                } else {
                    docs.forEach(doc => {
                        const opt = document.createElement('option');
                        opt.value = doc.id;
                        opt.textContent = doc.name;
                        if (String(doc.id) === String(currentVal)) opt.selected = true;
                        doctorSelect.appendChild(opt);
                    });
                }

                if (doctorNoteEl) {
                    doctorNoteEl.textContent = `${docs.length} dokter tersedia`;
                }
            }
        } catch (e) {}

        await refreshSlots();
    }

    async function refreshSlots() {
        const doctorId = doctorSelect.value;
        const date = dateInput.value;
        if (!doctorId || !date || !bookedNoteEl) return;

        try {
            const url = `{{ route('customer.appointments.slots') }}?doctor_id=${encodeURIComponent(doctorId)}&date=${encodeURIComponent(date)}`;
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            const booked = data.booked_times || [];

            if (booked.length > 0) {
                bookedNoteEl.textContent = `Jam sudah terisi: ${booked.join(', ')} WIB`;
                bookedNoteEl.classList.remove('d-none');
            } else {
                bookedNoteEl.textContent = '';
                bookedNoteEl.classList.add('d-none');
            }
        } catch (e) {}
    }

    doctorSelect.addEventListener('change', refreshSlots);
    serviceSelect?.addEventListener('change', refreshDoctorsAndSlots);
    dateInput.addEventListener('change', refreshDoctorsAndSlots);
    refreshDoctorsAndSlots();
});
</script>
@endsection
