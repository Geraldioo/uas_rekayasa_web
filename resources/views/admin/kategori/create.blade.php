@extends('layouts.app')
@section('title', 'Tambah kategori')
@section('content')
    <x-page-header title="Tambah kategori" subtitle="Kelompokkan event agar mudah dicari peserta." />
    <div class="card enter" style="--i: 1; max-width: 640px;">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.kategori-event.store') }}">
                @include('admin.kategori._form')
            </form>
        </div>
    </div>
@endsection
