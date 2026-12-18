@extends('layouts.app')
@section('title', 'Tiket saya')
@section('content')
    <x-page-header title="Tiket saya" subtitle="Semua pendaftaran, kode tiket, dan status pembayaranmu.">
        <x-slot:actions>
            <a href="{{ route('peserta.events.index') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Cari event lain</a>
        </x-slot:actions>
    </x-page-header>

    <div class="d-grid gap-4 enter" style="--i: 1">
        @forelse ($pendaftaran as $p)
            <div class="th-wrap">
                <div class="ticket-wrap">
                    <article class="ticket-h" style="--h: {{ ($p->event->kategori_event_id * 67) % 360 }}">
                        <div class="th-stub">
                            <div class="th-code-wrap">
                                <small>Kode tiket</small>
                                <strong class="th-code">{{ $p->kode_tiket }}</strong>
                            </div>
                            <x-status :value="$p->status" />
                        </div>
                        <div class="th-main">
                            <h2>{{ $p->event->judul }}</h2>
                            <div class="th-row">
                                <span><i class="bi bi-calendar-event"></i>{{ $p->event->tanggal_event->translatedFormat('d M Y, H:i') }}</span>
                                <span><i class="bi bi-geo-alt"></i>{{ $p->event->lokasi }}</span>
                                <span><i class="bi bi-tag"></i>{{ $p->event->kategori->nama }}</span>
                            </div>
                            <div class="th-row">
                                @if ($p->event->harga <= 0)
                                    <span><i class="bi bi-gift"></i>Event gratis, tidak perlu pembayaran</span>
                                @elseif ($p->pembayaran)
                                    <span><i class="bi bi-receipt"></i>Pembayaran <x-status :value="$p->pembayaran->status" /></span>
                                    <a href="{{ route('pembayaran.download', $p->pembayaran) }}" data-no-bar="1" class="fw-bold"><i class="bi bi-download me-1"></i>Unduh bukti</a>
                                @else
                                    <span><i class="bi bi-cash-coin"></i>Belum dibayar, total Rp{{ number_format($p->event->harga, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            @if ($p->status === 'menunggu')
                                <div class="th-actions">
                                    @if ($p->event->harga > 0)
                                        <form method="POST" action="{{ route('peserta.pembayaran.store', $p) }}" enctype="multipart/form-data">
                                            @csrf
                                            <input type="file" name="bukti" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf" required>
                                            <button type="submit" class="btn btn-sun btn-sm"><i class="bi bi-upload me-1"></i>{{ $p->pembayaran ? 'Ganti bukti' : 'Unggah bukti' }}</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('peserta.pendaftaran.destroy', $p) }}" data-confirm="Tiket {{ $p->kode_tiket }} akan dibatalkan dan bukti pembayaran ikut dihapus." data-confirm-title="Batalkan pendaftaran?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-soft s-danger btn-sm"><i class="bi bi-x-circle me-1"></i>Batalkan</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </article>
                </div>
            </div>
        @empty
            <div class="card">
                <x-empty icon="bi-ticket-perforated" title="Kamu belum punya tiket" text="Daftar ke seminar pertamamu dan tiketnya akan muncul di sini.">
                    <a href="{{ route('peserta.events.index') }}" class="btn btn-primary mt-3">Cari event</a>
                </x-empty>
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $pendaftaran->links() }}</div>
@endsection
