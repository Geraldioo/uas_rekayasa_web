@extends('layouts.app')
@section('title', 'Pendaftaran peserta')
@section('content')
    <x-page-header title="Pendaftaran peserta" subtitle="Verifikasi pembayaran lalu konfirmasi tiket peserta." />

    <form method="GET" class="toolbar enter" style="--i: 1">
        <div class="field-wrap">
            <i class="bi bi-search field-icon"></i>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control has-icon" placeholder="Cari kode tiket, peserta, atau event">
        </div>
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach (['menunggu' => 'Menunggu', 'terkonfirmasi' => 'Terkonfirmasi', 'batal' => 'Batal'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected(request('status') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn btn-ghost">Terapkan</button>
    </form>

    <div class="card enter" style="--i: 2">
        <div class="table-card">
            <table class="table table-hover align-middle table-stack">
                <thead>
                    <tr><th>Peserta</th><th>Event</th><th>Kode tiket</th><th>Status</th><th>Bukti bayar</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($pendaftaran as $p)
                        <tr>
                            <td data-label="Peserta">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar">{{ mb_strtoupper(mb_substr($p->peserta->nama, 0, 1)) }}</span>
                                    <span class="fw-bold">{{ $p->peserta->nama }}</span>
                                </div>
                            </td>
                            <td data-label="Event">{{ $p->event->judul }}</td>
                            <td data-label="Kode tiket" class="fw-semibold text-nowrap">{{ $p->kode_tiket }}</td>
                            <td data-label="Status"><x-status :value="$p->status" /></td>
                            <td data-label="Bukti bayar" class="text-nowrap">
                                @if ($p->pembayaran)
                                    <span class="d-inline-flex align-items-center gap-1">
                                    <x-status :value="$p->pembayaran->status" />
                                    <a href="{{ route('pembayaran.download', $p->pembayaran) }}" data-no-bar="1" class="btn btn-soft btn-icon ms-1" title="Unduh bukti" aria-label="Unduh bukti"><i class="bi bi-download"></i></a>
                                    </span>
                                @else
                                    <span class="text-secondary">{{ $p->event->harga > 0 ? 'Belum diunggah' : 'Gratis' }}</span>
                                @endif
                            </td>
                            <td data-label="Aksi" class="text-end text-nowrap">
                                @if ($p->status === 'menunggu')
                                    <form method="POST" action="{{ route('admin.pendaftaran.konfirmasi', $p) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-soft s-success btn-sm"><i class="bi bi-check2-circle me-1"></i>Konfirmasi</button>
                                    </form>
                                @endif
                                @if ($p->status !== 'batal')
                                    <form method="POST" action="{{ route('admin.pendaftaran.batal', $p) }}" class="d-inline" data-confirm="Pendaftaran {{ $p->peserta->nama }} pada {{ $p->event->judul }} akan dibatalkan." data-confirm-title="Batalkan pendaftaran?">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-soft s-danger btn-sm"><i class="bi bi-x-circle me-1"></i>Batalkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty icon="bi-person-check" title="Tidak ada pendaftaran" text="Coba ubah kata kunci atau filter status." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $pendaftaran->links() }}</div>
@endsection
