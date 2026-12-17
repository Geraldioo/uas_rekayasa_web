<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\KategoriEvent;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = KategoriEvent::all();

        Event::factory()->count(7)->create([
            'kategori_event_id' => fn () => $kategori->random()->id,
        ]);

        Event::factory()->create([
            'kategori_event_id' => $kategori->first()->id,
            'judul' => 'Workshop Laravel Intensif',
            'lokasi' => 'Laboratorium Komputer Unpam',
            'harga' => 100000,
            'kuota' => 3,
        ]);

        Event::factory()->terlewat()->gratis()->create([
            'kategori_event_id' => $kategori->first()->id,
            'judul' => 'Webinar Transformasi Digital (Selesai)',
        ]);
    }
}
