@extends('layouts.app')
@section('title', 'Kelola event')
@section('content')
    <x-page-header title="Kelola event" subtitle="Atur jadwal, harga, dan kuota seminar.">
        <x-slot:actions>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Buat event</a>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" class="toolbar enter" style="--i: 1">
        <div class="field-wrap">
            <i class="bi bi-search field-icon"></i>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control has-icon" placeholder="Cari judul atau lokasi">
        </div>
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            <option value="buka" @selected(request('status') === 'buka')>Dibuka</option>
            <option value="tutup" @selected(request('status') === 'tutup')>Ditutup</option>
        </select>
        <button class="btn btn-ghost">Terapkan</button>
    </form>

    <div class="card enter" style="--i: 2">
        <div class="table-card">
            <table class="table table-hover align-middle table-stack">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Tanggal</th>
                        <th>Harga</th>
                        <th style="min-width: 170px;">Kursi terisi</th>
                        <th>Pendaftaran</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        @php
                            $persen = min(100, (int) round($event->terisi / max(1, $event->kuota) * 100));
                        @endphp
                        <tr>
                            <td data-label="Event">
                                <div class="fw-bold">{{ $event->judul }}</div>
                                <span class="cat-chip mt-1" style="--h: {{ ($event->kategori_event_id * 67) % 360 }}">{{ $event->kategori->nama }}</span>
                            </td>
                            <td data-label="Tanggal" class="text-nowrap"><span>{{ $event->tanggal_event->translatedFormat('d M Y') }} <small class="text-secondary">{{ $event->tanggal_event->format('H:i') }}</small></span></td>
                            <td data-label="Harga" class="fw-bold text-nowrap">{{ $event->harga > 0 ? 'Rp'.number_format($event->harga, 0, ',', '.') : 'Gratis' }}</td>
                            <td data-label="Kursi terisi" class="cell-block">
                                <div class="meter {{ $persen >= 100 ? 'full' : ($persen >= 80 ? 'warn' : '') }}"><span style="--w: {{ $persen }}%"></span></div>
                                <small class="text-secondary fw-semibold">{{ $event->terisi }} dari {{ $event->kuota }} kursi</small>
                            </td>
                            <td data-label="Pendaftaran">
                                @if ($event->pendaftaranDibuka())
                                    <x-status value="buka" />
                                @else
                                    <x-status value="tutup" />
                                @endif
                            </td>
                            <td data-label="Aksi" class="text-end text-nowrap">
                                <a href="{{ route('admin.events.show', $event) }}" class="btn btn-soft btn-icon" title="Lihat detail" aria-label="Lihat detail"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-soft s-warn btn-icon" title="Ubah" aria-label="Ubah"><i class="bi bi-pencil-square"></i></a>
                                <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="d-inline" data-confirm="Event {{ $event->judul }} akan dihapus permanen." data-confirm-title="Hapus event?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-soft s-danger btn-icon" title="Hapus" aria-label="Hapus"><i class="bi bi-trash3"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <x-empty icon="bi-calendar-plus" title="Belum ada event" text="Buat event pertama agar peserta bisa mulai mendaftar.">
                                    <a href="{{ route('admin.events.create') }}" class="btn btn-primary mt-3">Buat event</a>
                                </x-empty>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $events->links() }}</div>
@endsection
