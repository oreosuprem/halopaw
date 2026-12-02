@if(in_array($booking->status, ['pending', 'confirmed'], true))
    @php($resModalId = 'rescheduleModal-' . $type . '-' . $booking->id)
    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#{{ $resModalId }}">
        Ubah Jadwal
    </button>

    <div class="modal fade" id="{{ $resModalId }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('customer.booking.reschedule', [$type, $booking->id]) }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h6 class="modal-title fw-bold" style="color: #0F4C3A;">Ubah Jadwal {{ $booking->booking_code }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body text-start">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tanggal Baru</label>
                            <input type="date" name="new_date" min="{{ now()->toDateString() }}" value="{{ $currentDate }}" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Jam Baru (WIB)</label>
                            <input type="time" name="new_time" value="{{ $currentTime }}" min="08:00" max="20:00" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-halopaw-primary px-3">Simpan Jadwal Baru</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
