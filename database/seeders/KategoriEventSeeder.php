<?php

namespace Database\Seeders;

use App\Models\KategoriEvent;
use Illuminate\Database\Seeder;

class KategoriEventSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Teknologi' => 'Seminar seputar pemrograman, data, dan teknologi informasi.',
            'Bisnis' => 'Seminar kewirausahaan, manajemen, dan pemasaran.',
            'Pendidikan' => 'Seminar pengembangan akademik dan karier.',
            'Kesehatan' => 'Seminar kesehatan dan gaya hidup.',
            'Seni dan Budaya' => 'Seminar kreativitas, desain, dan budaya.',
        ];

        foreach ($data as $nama => $deskripsi) {
            KategoriEvent::create(['nama' => $nama, 'deskripsi' => $deskripsi]);
        }
    }
}
