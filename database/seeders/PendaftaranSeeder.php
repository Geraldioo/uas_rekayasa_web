<?php

namespace Database\Seeders;

use App\Exceptions\PendaftaranException;
use App\Models\Event;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use App\Services\PendaftaranService;
use Illuminate\Database\Seeder;

class PendaftaranSeeder extends Seeder
{
    public function run(): void
    {
        $service = app(PendaftaranService::class);
        $semuaPeserta = Peserta::all();
        $events = Event::where('tanggal_event', '>', now())->get();

        foreach ($events as $event) {
            foreach ($semuaPeserta->random(4) as $peserta) {
                try {
                    $service->daftar($event, $peserta);
                } catch (PendaftaranException) {
                }
            }
        }

        Pendaftaran::whereHas('event', fn ($q) => $q->where('harga', 0))
            ->get()
            ->each(fn ($pendaftaran) => $pendaftaran->update(['status' => 'terkonfirmasi']));
    }
}
