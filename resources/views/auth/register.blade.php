@extends('layouts.app')

@section('title', 'Daftar Akun Pelanggan – HALOPAW')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card-hp p-4 p-md-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-1" style="color: #0F4C3A;">Daftar Pelanggan HALOPAW</h3>
                    <p class="small text-muted">Buat akun untuk mengelola data hewan, booking layanan, dan belanja di Pet Shop.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor WhatsApp / HP</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kota</label>
                        <input type="text" name="city" value="{{ old('city') }}" class="form-control" placeholder="Contoh: Jakarta Selatan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea name="address" rows="2" class="form-control" required>{{ old('address') }}</textarea>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kata Sandi</label>
                            @include('auth.partials.password-input', ['name' => 'password'])
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
                            @include('auth.partials.password-input', ['name' => 'password_confirmation'])
                        </div>
                    </div>
                    <button type="submit" class="btn btn-hp-mint w-100 py-2">Daftar Sekarang</button>
                </form>

                <p class="text-center small mt-4 mb-0">
                    Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-success text-decoration-none">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
