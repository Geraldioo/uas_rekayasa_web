<div class="card enter" style="--i: 3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Event mendatang</span>
        <span class="spinner-border spinner-border-sm text-primary d-none" id="event-loading" role="status"></span>
    </div>
    <div class="table-card">
        <div class="sk-errors d-none m-2" id="event-error" role="alert">
            <i class="bi bi-wifi-off"></i>
            <div class="fw-semibold" id="event-error-text"></div>
        </div>
        <table class="table table-hover align-middle table-stack">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Tanggal</th>
                    <th style="min-width: 190px;">Kursi terisi</th>
                    <th>Pendaftaran</th>
                </tr>
            </thead>
            <tbody id="event-body"></tbody>
        </table>
    </div>
</div>
@push('scripts')
<script>
    (function () {
        const loading = document.getElementById('event-loading');
        const error = document.getElementById('event-error');
        const errorText = document.getElementById('event-error-text');
        const body = document.getElementById('event-body');

        skeletonBaris(4, 4).forEach(function (tr) { body.appendChild(tr); });
        loading.classList.remove('d-none');

        apiGet('/events?mendatang=1&per_page=5').then(function (res) {
            body.innerHTML = '';
            if (res.data.length === 0) {
                const td = document.createElement('td');
                td.colSpan = 4;
                td.appendChild(el('div', 'empty', 'Belum ada event mendatang.'));
                const tr = document.createElement('tr');
                tr.appendChild(td);
                body.appendChild(tr);
                return;
            }
            res.data.forEach(function (e) {
                const judul = el('div');
                judul.appendChild(el('div', 'fw-bold', e.judul));
                judul.appendChild(el('small', 'text-secondary', e.kategori ? e.kategori.nama : '-'));
                const tanggal = new Date(e.tanggal_event).toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
                body.appendChild(buatBaris([judul, tanggal, meter(e.terisi, e.kuota), pill(e.pendaftaran_dibuka ? 'buka' : 'tutup')], ['Event', 'Tanggal', 'Kursi terisi', 'Pendaftaran'], 2));
            });
        }).catch(function (err) {
            body.innerHTML = '';
            errorText.textContent = err.message;
            error.classList.remove('d-none');
        }).finally(function () {
            loading.classList.add('d-none');
        });
    })();
</script>
@endpush
