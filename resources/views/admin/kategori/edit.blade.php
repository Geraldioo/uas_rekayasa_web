@extends('layouts.app')
@section('title', 'Ubah kategori')
@section('content')
    <x-page-header title="Ubah kategori" :subtitle="$kategori->nama" />
    <div class="card enter" style="--i: 1; max-width: 640px;">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.kategori-event.update', $kategori) }}">
                @method('PUT')
                @include('admin.kategori._form')
            </form>
        </div>
    </div>
@endsection
