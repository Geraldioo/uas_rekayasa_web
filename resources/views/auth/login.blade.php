@extends('layouts.app')
@section('title', 'Masuk')
@section('guest-page', '1')
@section('main-class', 'p-0 flex-fill')
@section('content')
    <div class="auth">
        <section class="auth-art">
            <span class="shape s1"></span>
            <span class="shape s2"></span>
            <span class="shape s3"></span>
            <div class="enter" style="--i: 0">
                <a class="sk-brand text-white" href="{{ url('/') }}">
                    <span class="sk-brand-mark" style="background: #fff;"><i class="bi bi-ticket-perforated-fill" style="color: var(--btn);"></i></span>
                    SeminarKu
                </a>
            </div>
            <div>
                <h1 class="enter" style="--i: 1">Dapatkan tiket seminarmu.</h1>
                <p class="enter" style="--i: 2">Pilih event, daftar dalam hitungan detik, lalu unggah bukti pembayaran. Kode tiketmu langsung terbit.</p>
            </div>
            <div class="demo-ticket enter" style="--i: 3">
                <div class="ticket-wrap">
                    <div class="ticket-v">
                        <div class="tv-cover">
                            <div class="tv-date"><strong>25</strong><span>Des</span></div>
                            <span class="cat-chip">Contoh tiket</span>
                        </div>
                        <div class="tv-body">
                            <h3 class="tv-title">Workshop Laravel Intensif</h3>
                            <p class="tv-meta"><i class="bi bi-qr-code"></i>SMK-2026-A1B2C3</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="auth-form">
            <button type="button" class="icon-btn auth-top" id="theme-toggle" aria-label="Ganti tema"><i class="bi bi-moon-stars-fill"></i></button>
            <div class="auth-card enter" style="--i: 2">
                <h2>Selamat datang kembali</h2>
                <p>Masuk untuk mengelola tiket dan pendaftaranmu.</p>
                <form method="POST" action="{{ route('login.attempt') }}">
                    @csrf
                    <x-field name="email" label="Email" type="email" icon="bi-envelope" placeholder="nama@email.com" required autofocus />
                    <x-field name="password" label="Kata sandi" type="password" icon="bi-lock" placeholder="Masukkan kata sandi" required />
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                        <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
                </form>
                <p class="text-center mt-4 mb-0 text-secondary">Belum punya akun? <a class="fw-bold" href="{{ route('register') }}">Daftar sebagai peserta</a></p>
            </div>
        </section>
    </div>
@endsection
