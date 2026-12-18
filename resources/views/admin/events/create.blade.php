@extends('layouts.app')
@section('title', 'Tambah event')
@section('content')
    <x-page-header title="Buat event baru" subtitle="Lengkapi detail seminar, harga, dan jumlah kursi." />
    <div class="card enter" style="--i: 1">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.events.store') }}">
                @include('admin.events._form')
            </form>
        </div>
    </div>
@endsection
