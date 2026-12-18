@extends('layouts.app')
@section('title', 'Kategori event')
@section('content')
    <x-page-header title="Kategori event" subtitle="Kelola pengelompokan seminar.">
        <x-slot:actions>
            <a href="{{ route('admin.kategori-event.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Tambah kategori</a>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" class="toolbar enter" style="--i: 1">
        <div class="field-wrap">
            <i class="bi bi-search field-icon"></i>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control has-icon" placeholder="Cari nama kategori">
        </div>
        <button class="btn btn-ghost" data-no-load="1">Cari</button>
    </form>

    <div class="row g-3 enter" style="--i: 2">
        @forelse ($kategori as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card cat-card" style="--h: {{ ($item->id * 67) % 360 }}">
                    <div class="card-body p-4 d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="cat-badge"><i class="bi bi-tag-fill"></i></div>
                            <div class="min-w-0">
                                <h2 class="h5 mb-0">{{ $item->nama }}</h2>
                                <small class="text-secondary fw-semibold">{{ $item->events_count }} event</small>
                            </div>
                        </div>
                        <p class="text-secondary mb-0">{{ $item->deskripsi ?: 'Belum ada deskripsi.' }}</p>
                        <div class="d-flex gap-2 mt-auto">
                            <a href="{{ route('admin.kategori-event.show', $item) }}" class="btn btn-soft btn-sm"><i class="bi bi-eye me-1"></i>Lihat</a>
                            <a href="{{ route('admin.kategori-event.edit', $item) }}" class="btn btn-soft s-warn btn-sm"><i class="bi bi-pencil-square me-1"></i>Ubah</a>
                            <form method="POST" action="{{ route('admin.kategori-event.destroy', $item) }}" data-confirm="Kategori {{ $item->nama }} akan dihapus permanen." data-confirm-title="Hapus kategori?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-soft s-danger btn-sm"><i class="bi bi-trash3 me-1"></i>Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <x-empty icon="bi-tags" title="Belum ada kategori" text="Buat kategori pertama untuk mengelompokkan event.">
                        <a href="{{ route('admin.kategori-event.create') }}" class="btn btn-primary mt-3">Tambah kategori</a>
                    </x-empty>
                </div>
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $kategori->links() }}</div>
@endsection
