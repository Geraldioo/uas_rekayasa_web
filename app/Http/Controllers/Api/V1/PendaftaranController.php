<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\PendaftaranResource;
use App\Models\Pendaftaran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = min(max($request->integer('per_page', 10), 1), 50);

        $query = Pendaftaran::with(['event', 'peserta', 'pembayaran'])->latest();

        if ($user->isPeserta()) {
            $query->where('peserta_id', $user->pesertaAtauGagal()->id);
        }

        $paginator = $query->paginate($perPage)->withQueryString();

        $data = $paginator->getCollection()
            ->map(fn ($item) => (new PendaftaranResource($item))->resolve())
            ->all();

        return $this->sukses($data, 'Daftar pendaftaran berhasil diambil.', 200, [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ]);
    }
}
