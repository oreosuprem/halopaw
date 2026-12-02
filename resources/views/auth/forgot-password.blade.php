@extends('layouts.app')

@section('title', 'Lupa Kata Sandi – HALOPAW')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card-hp p-4 p-md-5">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/halopaw-logo.svg') }}" alt="HALOPAW" class="mb-3" style="height: 52px; width: auto;">
                    <h4 class="fw-bold mb-1" style="color: #0F4C3A;">Lupa Kata Sandi</h4>
                    <p class="small text-muted">Masukkan email terdaftar Anda untuk membuat tautan reset kata sandi.</p>
                </div>

                @if(session('reset_link'))
                    <div class="alert alert-success small">
                        <div class="fw-bold mb-1">Tautan Reset Siap Digunakan:</div>
                        <a href="{{ session('reset_link') }}" class="btn btn-sm btn-success w-100 mt-1">Buka Halaman Reset Kata Sandi</a>
                    </div>
                @endif

                <form action="{{ route('password.email') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Terdaftar</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required>
                    </div>
                    <button type="submit" class="btn btn-hp-primary w-100 py-2">Kirim Tautan Reset</button>
                </form>

                <p class="text-center small mt-4 mb-0">
                    Ingat kata sandi Anda? <a href="{{ route('login') }}" class="fw-bold text-success text-decoration-none">Kembali ke Masuk</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
