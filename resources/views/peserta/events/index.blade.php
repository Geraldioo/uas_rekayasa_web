@extends('layouts.app')
@section('title', 'Cari event')
@section('content')
    <x-page-header title="Temukan seminar" subtitle="Pilih event yang cocok, lalu daftar dalam satu klik." />

    <x-ribbon />

    <form method="GET" class="toolbar enter" style="--i: 1">
        <div class="field-wrap">
            <i class="bi bi-search field-icon"></i>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control has-icon" placeholder="Cari judul atau lokasi">
        </div>
        <select name="kategori" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}" @selected(request('kategori') == $item->id)>{{ $item->nama }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Cari event</button>
    </form>

    <div class="row g-4 enter" style="--i: 2">
        @forelse ($events as $event)
            @php
                $persen = min(100, (int) round($event->terisi / max(1, $event->kuota) * 100));
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="tv-wrap">
                    <div class="ticket-wrap h-100">
                        <article class="ticket-v" style="--h: {{ ($event->kategori_event_id * 67) % 360 }}">
                            <div class="tv-cover">
                                <div class="tv-date">
                                    <strong>{{ $event->tanggal_event->format('d') }}</strong>
                                    <span>{{ $event->tanggal_event->translatedFormat('M Y') }}</span>
                                </div>
                                <span class="cat-chip">{{ $event->kategori->nama }}</span>
                            </div>
                            <div class="tv-body">
                                <h2 class="tv-title">{{ $event->judul }}</h2>
                                <p class="tv-meta"><i class="bi bi-clock"></i>{{ $event->tanggal_event->format('H:i') }} WIB</p>
                                <p class="tv-meta"><i class="bi bi-geo-alt"></i>{{ $event->lokasi }}</p>
                                <div class="mt-2">
                                    <div class="meter {{ $persen >= 100 ? 'full' : ($persen >= 80 ? 'warn' : '') }}"><span style="--w: {{ $persen }}%"></span></div>
                                    <small class="text-secondary fw-semibold">Sisa {{ $event->sisaKuota() }} dari {{ $event->kuota }} kursi</small>
                                </div>
                                <div class="tv-foot">
                                    <span class="price">{{ $event->harga > 0 ? 'Rp'.number_format($event->harga, 0, ',', '.') : 'Gratis' }}</span>
                                    <span class="d-flex gap-2">
                                        <a href="{{ route('peserta.events.show', $event) }}" class="btn btn-ghost btn-sm">Detail</a>
                                        @if ($event->pendaftaranDibuka())
                                            <form method="POST" action="{{ route('peserta.events.daftar', $event) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-sm">Daftar</button>
                                            </form>
                                        @else
                                            <span class="pill pill-secondary"><span class="pill-dot"></span>Ditutup</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <x-empty icon="bi-calendar-x" title="Belum ada event yang cocok" text="Coba kata kunci lain atau pilih semua kategori." />
                </div>
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $events->links() }}</div>
@endsection
