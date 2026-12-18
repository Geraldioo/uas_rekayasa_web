<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PendaftaranResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_tiket' => $this->kode_tiket,
            'status' => $this->status,
            'didaftarkan_pada' => $this->created_at->toIso8601String(),
            'event' => $this->whenLoaded('event', fn () => [
                'id' => $this->event->id,
                'judul' => $this->event->judul,
                'tanggal_event' => $this->event->tanggal_event->toIso8601String(),
                'harga' => $this->event->harga,
            ]),
            'peserta' => $this->whenLoaded('peserta', fn () => [
                'id' => $this->peserta->id,
                'nama' => $this->peserta->nama,
            ]),
            'pembayaran' => $this->whenLoaded('pembayaran', fn () => $this->pembayaran ? [
                'jumlah' => $this->pembayaran->jumlah,
                'status' => $this->pembayaran->status,
            ] : null),
        ];
    }
}
