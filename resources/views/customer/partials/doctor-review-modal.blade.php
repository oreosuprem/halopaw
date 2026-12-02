@if($item->status === 'completed' && $item->doctor)
    @php($revModalId = 'docReview-' . $prefix . '-' . $item->id)
    <button type="button" class="btn btn-sm btn-outline-warning text-dark" data-bs-toggle="modal" data-bs-target="#{{ $revModalId }}">
        <i class="bi bi-star-fill text-warning me-1"></i>Ulas Dokter
    </button>

    <div class="modal fade" id="{{ $revModalId }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('reviews.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="reviewable_type" value="doctor">
                    <input type="hidden" name="reviewable_id" value="{{ $item->doctor->id }}">
                    <div class="modal-header border-0 pb-0">
                        <h6 class="modal-title fw-bold" style="color: #0F4C3A;">Beri Ulasan untuk {{ $item->doctor->name }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body text-start">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Rating</label>
                            <select name="rating" class="form-select" required>
                                <option value="5">5 Bintang – Sangat Baik</option>
                                <option value="4">4 Bintang – Baik</option>
                                <option value="3">3 Bintang – Cukup</option>
                                <option value="2">2 Bintang – Kurang</option>
                                <option value="1">1 Bintang – Buruk</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Komentar</label>
                            <textarea name="comment" rows="3" class="form-control" placeholder="Bagikan pengalaman pemeriksaan atau konsultasi Anda..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-halopaw-primary px-3">Kirim Ulasan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
