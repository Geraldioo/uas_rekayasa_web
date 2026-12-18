@extends('layouts.app')
@section('title', $kategori->nama)
@section('content')
    <x-page-header :title="$kategori->nama" :subtitle="$kategori->deskripsi ?: 'Tidak ada deskripsi.'">
        <x-slot:actions>
            <a href="{{ route('admin.kategori-event.index') }}" class="btn btn-ghost"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
            <a href="{{ route('admin.kategori-event.edit', $kategori) }}" class="btn btn-primary"><i class="bi bi-pencil-square me-2"></i>Ubah</a>
        </x-slot:actions>
    </x-page-header>
    <div class="card enter" style="--i: 1">
        <div class="card-header">Event pada kategori ini</div>
        <div class="table-card">
            <table class="table table-hover align-middle table-stack">
                <thead><tr><th>Judul</th><th>Tanggal</th><th>Pendaftaran</th></tr></thead>
                <tbody>
                    @forelse ($kategori->events as $event)
                        <tr>
                            <td data-label="Judul"><a class="fw-bold" href="{{ route('admin.events.show', $event) }}">{{ $event->judul }}</a></td>
                            <td data-label="Tanggal">{{ $event->tanggal_event->translatedFormat('d M Y, H:i') }}</td>
                            <td data-label="Pendaftaran"><x-status :value="$event->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="3"><x-empty icon="bi-calendar-x" title="Belum ada event" text="Kategori ini belum dipakai oleh event mana pun." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
