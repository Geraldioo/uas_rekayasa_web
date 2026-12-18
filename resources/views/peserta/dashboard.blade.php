@extends('layouts.app')
@section('title', 'Dashboard peserta')
@section('content')
    @include('partials.api-client')

    <section class="poster enter" style="--i: 0">
        <span class="shape s1"></span>
        <span class="shape s2"></span>
        <span class="shape s3"></span>
        <x-festive />
        <span class="sticker"><i class="bi bi-ticket-perforated-fill"></i>Peserta</span>
        <h1>Halo, {{ strtok(auth()->user()->name, ' ') }}.</h1>
        <p>{{ now()->translatedFormat('l, d F Y') }}. Temukan seminar berikutnya dan cek status tiketmu di sini.</p>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('peserta.events.index') }}" class="btn btn-sun"><i class="bi bi-search me-2"></i>Cari event</a>
            <a href="{{ route('peserta.pendaftaran.index') }}" class="btn btn-ghost text-white" style="border-color: rgba(255,255,255,.5);">Lihat tiket saya</a>
        </div>
    </section>

    <div class="row g-3 mb-4">
        <div class="col-6 enter" style="--i: 1">
            <div class="card stat" style="--c: var(--sun)">
                <div class="stat-icon"><i class="bi bi-rocket-takeoff-fill"></i></div>
                <div class="stat-num" data-stat="events">0</div>
                <div class="stat-label">Event mendatang</div>
            </div>
        </div>
        <div class="col-6 enter" style="--i: 2">
            <div class="card stat" style="--c: #ffb3c1">
                <div class="stat-icon"><i class="bi bi-ticket-perforated-fill"></i></div>
                <div class="stat-num" data-stat="tiket">0</div>
                <div class="stat-label">Tiket saya</div>
            </div>
        </div>
    </div>

    <x-ribbon />

    @include('partials.api-events')

    <div class="card enter mt-4" style="--i: 4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Pendaftaran terbaru</span>
            <span class="spinner-border spinner-border-sm text-primary d-none" id="pendaftaran-loading" role="status"></span>
        </div>
        <div class="table-card">
            <div class="sk-errors d-none m-2" id="pendaftaran-error" role="alert">
                <i class="bi bi-wifi-off"></i>
                <div class="fw-semibold" id="pendaftaran-error-text"></div>
            </div>
            <table class="table align-middle table-stack">
                <thead>
                    <tr><th>Kode tiket</th><th>Event</th><th>Status</th></tr>
                </thead>
                <tbody id="pendaftaran-body"></tbody>
            </table>
        </div>
    </div>
@endsection
@push('scripts')
<script>
    (function () {
        const loading = document.getElementById('pendaftaran-loading');
        const error = document.getElementById('pendaftaran-error');
        const errorText = document.getElementById('pendaftaran-error-text');
        const body = document.getElementById('pendaftaran-body');

        skeletonBaris(3, 3).forEach(function (tr) { body.appendChild(tr); });
        loading.classList.remove('d-none');

        apiGet('/pendaftaran?per_page=5').then(function (res) {
            hitungNaik(document.querySelector('[data-stat=tiket]'), res.meta.total);
            body.innerHTML = '';
            if (res.data.length === 0) {
                const td = document.createElement('td');
                td.colSpan = 3;
                td.appendChild(el('div', 'empty', 'Belum ada pendaftaran. Pilih event pertamamu.'));
                const tr = document.createElement('tr');
                tr.appendChild(td);
                body.appendChild(tr);
                return;
            }
            res.data.forEach(function (p) {
                body.appendChild(buatBaris([el('strong', null, p.kode_tiket), p.event ? p.event.judul : '-', pill(p.status)], ['Kode tiket', 'Event', 'Status']));
            });
        }).catch(function (err) {
            body.innerHTML = '';
            errorText.textContent = err.message;
            error.classList.remove('d-none');
        }).finally(function () {
            loading.classList.add('d-none');
        });

        apiGet('/events?mendatang=1&per_page=1').then(function (res) {
            hitungNaik(document.querySelector('[data-stat=events]'), res.meta.total);
        }).catch(function () {
            document.querySelector('[data-stat=events]').textContent = '-';
        });
    })();
</script>
@endpush
