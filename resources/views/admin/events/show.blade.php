@extends('layouts.app')
@section('title', $event->judul)
@section('content')
    @php
        $persen = min(100, (int) round($event->terisi / max(1, $event->kuota) * 100));
    @endphp
    <x-page-header :title="$event->judul" :subtitle="$event->kategori->nama">
        <x-slot:actions>
            <a href="{{ route('admin.events.index') }}" class="btn btn-ghost"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-primary"><i class="bi bi-pencil-square me-2"></i>Ubah event</a>
        </x-slot:actions>
    </x-page-header>

    <div class="card enter mb-4" style="--i: 1">
        <div class="card-body p-4">
            <div class="info-grid mb-4">
                <div class="info-tile"><i class="bi bi-calendar-event"></i><div><small>Jadwal</small><strong>{{ $event->tanggal_event->translatedFormat('d M Y, H:i') }}</strong></div></div>
                <div class="info-tile"><i class="bi bi-geo-alt"></i><div><small>Lokasi</small><strong>{{ $event->lokasi }}</strong></div></div>
                <div class="info-tile"><i class="bi bi-cash-coin"></i><div><small>Harga</small><strong>{{ $event->harga > 0 ? 'Rp'.number_format($event->harga, 0, ',', '.') : 'Gratis' }}</strong></div></div>
                <div class="info-tile"><i class="bi bi-door-open"></i><div><small>Pendaftaran</small><strong>{{ $event->pendaftaranDibuka() ? 'Dibuka' : $event->alasanTutup() }}</strong></div></div>
            </div>
            <p class="detail-text">{{ $event->deskripsi }}</p>
            <div class="meter {{ $persen >= 100 ? 'full' : ($persen >= 80 ? 'warn' : '') }}" style="max-width: 420px;"><span style="--w: {{ $persen }}%"></span></div>
            <small class="text-secondary fw-semibold">{{ $event->terisi }} dari {{ $event->kuota }} kursi terisi</small>
        </div>
    </div>

    <div class="card enter" style="--i: 2">
        <div class="card-header">Daftar pendaftar</div>
        <div class="table-card">
            <table class="table table-hover align-middle table-stack">
                <thead><tr><th>Peserta</th><th>Kode tiket</th><th>Status</th><th>Pembayaran</th></tr></thead>
                <tbody>
                    @forelse ($event->pendaftaran as $p)
                        <tr>
                            <td data-label="Peserta">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar">{{ mb_strtoupper(mb_substr($p->peserta->nama, 0, 1)) }}</span>
                                    <span class="fw-bold">{{ $p->peserta->nama }}</span>
                                </div>
                            </td>
                            <td data-label="Kode tiket" class="fw-semibold">{{ $p->kode_tiket }}</td>
                            <td data-label="Status"><x-status :value="$p->status" /></td>
                            <td data-label="Pembayaran">
                                @if ($p->pembayaran)
                                    <x-status :value="$p->pembayaran->status" />
                                @else
                                    <span class="text-secondary">Belum ada</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><x-empty icon="bi-people" title="Belum ada pendaftar" text="Peserta yang mendaftar akan muncul di sini." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
