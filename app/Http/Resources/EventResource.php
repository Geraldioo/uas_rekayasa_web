<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'deskripsi' => $this->deskripsi,
            'lokasi' => $this->lokasi,
            'tanggal_event' => $this->tanggal_event->toIso8601String(),
            'harga' => $this->harga,
            'kuota' => $this->kuota,
            'terisi' => $this->terisi,
            'sisa_kuota' => $this->sisaKuota(),
            'status' => $this->status,
            'pendaftaran_dibuka' => $this->pendaftaranDibuka(),
            'alasan_tutup' => $this->alasanTutup(),
            'kategori' => $this->whenLoaded('kategori', fn () => [
                'id' => $this->kategori->id,
                'nama' => $this->kategori->nama,
            ]),
        ];
    }
}
