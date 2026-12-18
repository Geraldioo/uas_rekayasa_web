@extends('layouts.app')
@section('title', $event->judul)
@section('content')
    @php
        $persen = min(100, (int) round($event->terisi / max(1, $event->kuota) * 100));
    @endphp
    <section class="poster enter" style="--i: 0; background: hsl({{ ($event->kategori_event_id * 67) % 360 }} 70% 42%);">
        <span class="shape s1"></span>
        <span class="shape s2"></span>
        <span class="shape s3"></span>
        <x-festive />
        <span class="sticker"><i class="bi bi-tag-fill"></i>{{ $event->kategori->nama }}</span>
        <h1>{{ $event->judul }}</h1>
        <p>{{ $event->tanggal_event->translatedFormat('l, d F Y') }} pukul {{ $event->tanggal_event->format('H:i') }} WIB di {{ $event->lokasi }}.</p>
        <a href="{{ route('peserta.events.index') }}" class="btn btn-ghost text-white" style="border-color: rgba(255,255,255,.5);"><i class="bi bi-arrow-left me-2"></i>Semua event</a>
    </section>

    <div class="card enter" style="--i: 1">
        <div class="card-body p-4">
            <div class="info-grid mb-4">
                <div class="info-tile"><i class="bi bi-calendar-event"></i><div><small>Jadwal</small><strong>{{ $event->tanggal_event->translatedFormat('d M Y, H:i') }}</strong></div></div>
                <div class="info-tile"><i class="bi bi-geo-alt"></i><div><small>Lokasi</small><strong>{{ $event->lokasi }}</strong></div></div>
                <div class="info-tile"><i class="bi bi-cash-coin"></i><div><small>Harga tiket</small><strong>{{ $event->harga > 0 ? 'Rp'.number_format($event->harga, 0, ',', '.') : 'Gratis' }}</strong></div></div>
                <div class="info-tile"><i class="bi bi-people"></i><div><small>Sisa kursi</small><strong>{{ $event->sisaKuota() }} dari {{ $event->kuota }}</strong></div></div>
            </div>

            <p class="detail-text mb-4">{{ $event->deskripsi }}</p>

            <div class="meter {{ $persen >= 100 ? 'full' : ($persen >= 80 ? 'warn' : '') }} mb-4" style="max-width: 420px;"><span style="--w: {{ $persen }}%"></span></div>

            @if ($pendaftaran)
                <div class="p-3 rounded-4 d-flex align-items-center gap-3 flex-wrap" style="background: color-mix(in srgb, var(--mint) 14%, var(--surface));">
                    <i class="bi bi-patch-check-fill fs-3" style="color: var(--mint);"></i>
                    <div class="flex-grow-1">
                        <div class="fw-bold">Kamu sudah terdaftar</div>
                        <div class="text-secondary">Kode tiket <strong>{{ $pendaftaran->kode_tiket }}</strong>, status {{ $pendaftaran->status }}.</div>
                    </div>
                    <a href="{{ route('peserta.pendaftaran.index') }}" class="btn btn-primary btn-sm">Lihat tiket saya</a>
                </div>
            @elseif ($event->pendaftaranDibuka())
                <form method="POST" action="{{ route('peserta.events.daftar', $event) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-lg px-4"><i class="bi bi-ticket-perforated me-2"></i>Daftar sekarang</button>
                </form>
            @else
                <div class="p-3 rounded-4 d-flex align-items-center gap-3" style="background: var(--surface-2);">
                    <i class="bi bi-lock-fill fs-4 text-secondary"></i>
                    <div>
                        <div class="fw-bold">Pendaftaran ditutup</div>
                        <div class="text-secondary">{{ $event->alasanTutup() }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
