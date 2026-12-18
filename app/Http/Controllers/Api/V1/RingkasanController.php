<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use Illuminate\Http\JsonResponse;

class RingkasanController extends Controller
{
    use ApiResponse;

    public function __invoke(): JsonResponse
    {
        return $this->sukses([
            'total_event' => Event::count(),
            'event_mendatang' => Event::where('tanggal_event', '>=', now())->count(),
            'total_peserta' => Peserta::count(),
            'pendaftaran_menunggu' => Pendaftaran::where('status', 'menunggu')->count(),
        ], 'Ringkasan data berhasil diambil.');
    }
}
