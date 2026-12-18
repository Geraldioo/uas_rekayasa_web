@extends('layouts.app')
@section('title', 'Registrasi')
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
                <h1 class="enter" style="--i: 1">Satu akun, semua seminar.</h1>
                <p class="enter" style="--i: 2">Buat akun peserta gratis. Cari event yang kamu minati dan simpan semua tiketmu di satu tempat.</p>
            </div>
            <div class="demo-ticket enter" style="--i: 3">
                <div class="ticket-wrap">
                    <div class="ticket-v">
                        <div class="tv-cover">
                            <div class="tv-date"><strong>12</strong><span>Jan</span></div>
                            <span class="cat-chip">Contoh tiket</span>
                        </div>
                        <div class="tv-body">
                            <h3 class="tv-title">Seminar Transformasi Digital</h3>
                            <p class="tv-meta"><i class="bi bi-qr-code"></i>SMK-2027-Z9Y8X7</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="auth-form">
            <button type="button" class="icon-btn auth-top" id="theme-toggle" aria-label="Ganti tema"><i class="bi bi-moon-stars-fill"></i></button>
            <div class="auth-card enter" style="--i: 2">
                <h2>Buat akun peserta</h2>
                <p>Isi data berikut untuk mulai mendaftar event.</p>
                <form method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <x-field name="name" label="Nama lengkap" icon="bi-person" placeholder="Nama sesuai identitas" required autofocus />
                    <x-field name="email" label="Email" type="email" icon="bi-envelope" placeholder="nama@email.com" required />
                    <div class="row">
                        <div class="col-md-6"><x-field name="no_hp" label="Nomor HP" icon="bi-phone" placeholder="08xxxxxxxxxx" required /></div>
                        <div class="col-md-6"><x-field name="instansi" label="Instansi (opsional)" icon="bi-building" placeholder="Kampus atau kantor" /></div>
                    </div>
                    <x-field name="password" label="Kata sandi" type="password" icon="bi-lock" placeholder="Minimal 8 karakter" required />
                    <x-field name="password_confirmation" label="Ulangi kata sandi" type="password" icon="bi-lock-fill" placeholder="Ketik ulang kata sandi" required />
                    <button type="submit" class="btn btn-primary w-100 py-2 mt-2">Buat akun</button>
                </form>
                <p class="text-center mt-4 mb-0 text-secondary">Sudah punya akun? <a class="fw-bold" href="{{ route('login') }}">Masuk</a></p>
            </div>
        </section>
    </div>
@endsection
