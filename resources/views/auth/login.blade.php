@extends('layouts.app')

@section('title', 'Masuk – HALOPAW')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="bg-white border rounded-4 shadow-sm p-4 p-md-5">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/halopaw-logo.svg') }}" alt="HALOPAW" class="mb-3" style="height: 56px; width: auto; object-fit: contain;">
                    <h3 class="fw-bold mb-1" style="color: #0F4C3A;">Masuk ke HALOPAW</h3>
                    <p class="small text-muted mb-0">Akses riwayat kesehatan hewan, booking layanan, dan pesanan Anda.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger small py-2">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" id="loginForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" autocomplete="username" readonly style="background-color: #fff;" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kata Sandi</label>
                        @include('auth.partials.password-input', ['name' => 'password', 'placeholder' => '', 'autocomplete' => 'current-password', 'noAutofill' => true])
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Ingat saya</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="small text-success fw-semibold text-decoration-none">Lupa kata sandi?</a>
                    </div>
                    <button type="submit" class="btn btn-hp-primary w-100 py-2">Masuk Sekarang</button>
                </form>

                <p class="text-center small mt-4 mb-0">
                    Belum punya akun? <a href="{{ route('register') }}" class="fw-bold text-success text-decoration-none">Daftar di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
<script>
    (function () {
        const form = document.getElementById('loginForm');
        if (!form) return;
        const unlock = () => {
            form.querySelectorAll('input[readonly]').forEach((el) => el.removeAttribute('readonly'));
        };
        form.querySelectorAll('input[name="email"], input[name="password"]').forEach((el) => {
            el.addEventListener('pointerdown', unlock, { once: true });
            el.addEventListener('focus', unlock, { once: true });
        });
    })();
</script>
@endsection
