@props(['value'])
@php
    $peta = [
        'menunggu' => 'warning',
        'terkonfirmasi' => 'success',
        'terverifikasi' => 'success',
        'batal' => 'danger',
        'ditolak' => 'danger',
        'buka' => 'success',
        'tutup' => 'secondary',
    ];
    $nada = $peta[$value] ?? 'secondary';
@endphp
<span class="pill pill-{{ $nada }}"><span class="pill-dot"></span>{{ ucfirst($value) }}</span>
