@extends('layouts.app')
@section('title', 'Dashboard panitia')
@section('content')
    @include('partials.api-client')

    <section class="poster enter" style="--i: 0">
        <span class="shape s1"></span>
        <span class="shape s2"></span>
        <span class="shape s3"></span>
        <x-festive />
        <span class="sticker"><i class="bi bi-megaphone-fill"></i>Panitia</span>
        <h1>Halo, {{ strtok(auth()->user()->name, ' ') }}.</h1>
        <p>{{ now()->translatedFormat('l, d F Y') }}. Pantau event, peserta, dan pembayaran yang menunggu verifikasi.</p>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.events.create') }}" class="btn btn-sun"><i class="bi bi-plus-lg me-2"></i>Buat event</a>
            <a href="{{ route('admin.pendaftaran.index', ['status' => 'menunggu']) }}" class="btn btn-ghost text-white" style="border-color: rgba(255,255,255,.5);">Tinjau pendaftaran</a>
        </div>
    </section>

    <div class="sk-errors d-none" id="ringkasan-error" role="alert">
        <i class="bi bi-wifi-off"></i>
        <div class="fw-semibold" id="ringkasan-error-text"></div>
    </div>

    <div class="row g-3 mb-4">
        @php
            $statistik = [
                ['total_event', 'Total event', 'bi-calendar-event-fill', 'var(--sun)'],
                ['event_mendatang', 'Event mendatang', 'bi-rocket-takeoff-fill', '#9fe0cc'],
                ['total_peserta', 'Peserta terdaftar', 'bi-people-fill', '#ffb3c1'],
                ['pendaftaran_menunggu', 'Menunggu konfirmasi', 'bi-hourglass-split', '#c9c9ff'],
            ];
        @endphp
        @foreach ($statistik as $i => $stat)
            <div class="col-6 col-lg-3 enter" style="--i: {{ $i + 1 }}">
                <div class="card stat" style="--c: {{ $stat[3] }}">
                    <div class="stat-icon"><i class="bi {{ $stat[2] }}"></i></div>
                    <div class="stat-num" data-k="{{ $stat[0] }}">0</div>
                    <div class="stat-label">{{ $stat[1] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <x-ribbon />

    @include('partials.api-events')
@endsection
@push('scripts')
<script>
    apiGet('/ringkasan').then(function (res) {
        document.querySelectorAll('[data-k]').forEach(function (node) {
            hitungNaik(node, res.data[node.dataset.k]);
        });
    }).catch(function (err) {
        document.getElementById('ringkasan-error-text').textContent = err.message;
        document.getElementById('ringkasan-error').classList.remove('d-none');
        document.querySelectorAll('[data-k]').forEach(function (node) {
            node.textContent = '-';
        });
    });
</script>
@endpush
