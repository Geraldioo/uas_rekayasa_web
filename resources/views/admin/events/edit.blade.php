@extends('layouts.app')
@section('title', 'Ubah event')
@section('content')
    <x-page-header title="Ubah event" :subtitle="$event->judul" />
    <div class="card enter" style="--i: 1">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.events.update', $event) }}">
                @method('PUT')
                @include('admin.events._form')
            </form>
        </div>
    </div>
@endsection
