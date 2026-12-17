<?php

namespace Database\Seeders;

use App\Models\Peserta;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Panitia SeminarKu',
            'email' => 'admin@seminarku.test',
        ]);

        $daftarNama = [
            'Budi Santoso', 'Siti Aminah', 'Andi Pratama', 'Dewi Lestari',
            'Rizky Ramadhan', 'Putri Wulandari', 'Agus Setiawan', 'Nur Hidayah',
            'Fajar Nugroho', 'Maya Anggraini', 'Dimas Prasetyo', 'Rina Kartika',
        ];

        foreach ($daftarNama as $index => $nama) {
            $user = User::factory()->create([
                'name' => $nama,
                'email' => $index === 0
                    ? 'peserta@seminarku.test'
                    : 'peserta'.($index + 1).'@seminarku.test',
            ]);

            Peserta::factory()->create([
                'user_id' => $user->id,
                'nama' => $nama,
            ]);
        }
    }
}
