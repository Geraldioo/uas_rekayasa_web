@push('scripts')
<script>
    const API_TOKEN = @json($apiToken);

    async function apiGet(path) {
        const res = await fetch('/api/v1' + path, {
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + API_TOKEN
            }
        });
        const body = await res.json().catch(function () { return {}; });
        if (!res.ok) {
            throw new Error(body.message || 'Permintaan gagal dengan kode ' + res.status + '.');
        }
        return body;
    }

    function el(tag, cls, text) {
        const node = document.createElement(tag);
        if (cls) { node.className = cls; }
        if (text !== undefined) { node.textContent = text; }
        return node;
    }

    function pill(status) {
        const peta = { menunggu: 'warning', terkonfirmasi: 'success', terverifikasi: 'success', batal: 'danger', ditolak: 'danger', buka: 'success', tutup: 'secondary' };
        const node = el('span', 'pill pill-' + (peta[status] || 'secondary'));
        node.appendChild(el('span', 'pill-dot'));
        node.appendChild(document.createTextNode(status.charAt(0).toUpperCase() + status.slice(1)));
        return node;
    }

    function meter(terisi, kuota) {
        const persen = Math.min(100, Math.round((terisi / Math.max(1, kuota)) * 100));
        const wrap = el('div');
        const bar = el('div', 'meter' + (persen >= 100 ? ' full' : (persen >= 80 ? ' warn' : '')));
        const fill = document.createElement('span');
        fill.style.setProperty('--w', persen + '%');
        bar.appendChild(fill);
        wrap.appendChild(bar);
        wrap.appendChild(el('small', 'text-secondary fw-semibold', terisi + ' dari ' + kuota + ' kursi'));
        return wrap;
    }

    function buatBaris(items, labels, blok) {
        const tr = document.createElement('tr');
        items.forEach(function (item, i) {
            const td = document.createElement('td');
            if (labels && labels[i]) { td.setAttribute('data-label', labels[i]); }
            if (blok === i) { td.className = 'cell-block'; }
            if (item instanceof Node) {
                td.appendChild(item);
            } else {
                td.textContent = item;
            }
            tr.appendChild(td);
        });
        return tr;
    }

    function hitungNaik(node, target) {
        const akhir = Number(target) || 0;
        const mulai = performance.now();
        const durasi = 1100;
        function langkah(now) {
            const t = Math.min(1, (now - mulai) / durasi);
            const eased = 1 - Math.pow(1 - t, 4);
            node.textContent = Math.round(akhir * eased);
            if (t < 1) { requestAnimationFrame(langkah); }
        }
        requestAnimationFrame(langkah);
    }

    function skeletonBaris(kolom, jumlah) {
        const out = [];
        for (let i = 0; i < jumlah; i++) {
            const tr = document.createElement('tr');
            for (let k = 0; k < kolom; k++) {
                const td = document.createElement('td');
                td.appendChild(el('span', 'skel'));
                tr.appendChild(td);
            }
            out.push(tr);
        }
        return out;
    }
</script>
@endpush
