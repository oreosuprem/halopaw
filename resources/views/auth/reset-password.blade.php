@extends('layouts.app')

@section('title', 'Atur Ulang Kata Sandi – HALOPAW')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card-hp p-4 p-md-5">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/halopaw-logo.svg') }}" alt="HALOPAW" class="mb-3" style="height: 52px; width: auto;">
                    <h4 class="fw-bold mb-1" style="color: #0F4C3A;">Atur Ulang Kata Sandi</h4>
                    <p class="small text-muted">Buat kata sandi baru minimal 6 karakter untuk akun Anda.</p>
                </div>

                <form action="{{ route('password.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email', $email) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kata Sandi Baru</label>
                        @include('auth.partials.password-input', ['name' => 'password', 'minlength' => 6])
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        @include('auth.partials.password-input', ['name' => 'password_confirmation', 'minlength' => 6])
                    </div>
                    <button type="submit" class="btn btn-hp-primary w-100 py-2">Simpan Kata Sandi Baru</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
