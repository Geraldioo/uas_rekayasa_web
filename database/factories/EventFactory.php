<?php

namespace Database\Factories;

use App\Models\KategoriEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori_event_id' => KategoriEvent::factory(),
            'judul' => fake()->sentence(4),
            'deskripsi' => fake()->paragraph(3),
            'lokasi' => fake()->city(),
            'tanggal_event' => fake()->dateTimeBetween('+1 week', '+3 months'),
            'harga' => fake()->randomElement([0, 50000, 75000, 100000, 150000]),
            'kuota' => fake()->numberBetween(20, 100),
            'status' => 'buka',
        ];
    }

    public function berbayar(int $harga = 100000): static
    {
        return $this->state(fn (array $attributes) => ['harga' => $harga]);
    }

    public function gratis(): static
    {
        return $this->state(fn (array $attributes) => ['harga' => 0]);
    }

    public function terlewat(): static
    {
        return $this->state(fn (array $attributes) => ['tanggal_event' => now()->subDays(7)]);
    }
}
