<?php

namespace App\Services;

use App\Exceptions\PendaftaranException;
use App\Models\Event;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PendaftaranService
{
    public function daftar(Event $event, Peserta $peserta): Pendaftaran
    {
        return DB::transaction(function () use ($event, $peserta) {
            $event = Event::query()->lockForUpdate()->findOrFail($event->getKey());

            $sudahTerdaftar = Pendaftaran::where('event_id', $event->id)
                ->where('peserta_id', $peserta->id)
                ->exists();

            if ($sudahTerdaftar) {
                throw new PendaftaranException('Anda sudah terdaftar pada event ini.');
            }

            $alasan = $event->alasanTutup();

            if ($alasan !== null) {
                throw new PendaftaranException('Pendaftaran ditolak. '.$alasan);
            }

            return $peserta->pendaftaran()->create([
                'event_id' => $event->id,
                'kode_tiket' => $this->buatKodeTiket(),
                'status' => 'menunggu',
            ]);
        });
    }

    private function buatKodeTiket(): string
    {
        do {
            $kode = 'SMK-'.now()->format('Y').'-'.strtoupper(Str::random(6));
        } while (Pendaftaran::where('kode_tiket', $kode)->exists());

        return $kode;
    }
}
