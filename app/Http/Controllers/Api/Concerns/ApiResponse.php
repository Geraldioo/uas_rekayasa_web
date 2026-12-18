<?php

namespace App\Http\Controllers\Api\Concerns;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    protected function sukses(mixed $data = null, string $pesan = 'Berhasil.', int $kode = 200, array $meta = []): JsonResponse
    {
        $body = [
            'success' => true,
            'message' => $pesan,
            'data' => $data,
        ];

        if ($meta !== []) {
            $body['meta'] = $meta;
        }

        return response()->json($body, $kode);
    }

    protected function gagal(string $pesan, int $kode = 422, array $errors = []): JsonResponse
    {
        $body = [
            'success' => false,
            'message' => $pesan,
        ];

        if ($errors !== []) {
            $body['errors'] = $errors;
        }

        return response()->json($body, $kode);
    }
}
