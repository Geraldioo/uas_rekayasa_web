@extends('layouts.app')
@section('title', 'Akses ditolak')
@section('content')
    <div class="empty enter" style="--i: 0; padding-top: 5rem;">
        <div class="empty-mark" style="color: var(--coral);"><i class="bi bi-shield-lock-fill"></i></div>
        <h3 class="display-5 fw-bold">403</h3>
        <p class="mb-4">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
        <a href="{{ url('/') }}" class="btn btn-primary"><i class="bi bi-arrow-left me-2"></i>Kembali ke beranda</a>
    </div>
@endsection
