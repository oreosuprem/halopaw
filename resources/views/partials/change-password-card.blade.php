<div class="card-halopaw p-4 mt-4" style="max-width: 650px;">
    <h5 class="fw-bold mb-1" style="color: #0F4C3A;">Ubah Kata Sandi</h5>
    <p class="small text-muted mb-3">Pastikan menggunakan kata sandi minimal 8 karakter untuk menjaga keamanan akun Anda.</p>

    <form action="{{ route('profile.password.update') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Kata Sandi Saat Ini</label>
            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
            @error('current_password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Kata Sandi Baru</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="8" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
            <input type="password" name="password_confirmation" class="form-control" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-outline-success px-4">Perbarui Kata Sandi</button>
    </form>
</div>
