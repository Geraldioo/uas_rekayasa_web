<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\KategoriEvent;
use App\Models\Peserta;
use App\Models\User;
use App\Services\PendaftaranService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    private function dataEvent(KategoriEvent $kategori, array $ganti = []): array
    {
        return array_merge([
            'kategori_event_id' => $kategori->id,
            'judul' => 'Seminar Laravel',
            'deskripsi' => 'Belajar Laravel dari dasar.',
            'lokasi' => 'Aula Kampus',
            'tanggal_event' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'harga' => 50000,
            'kuota' => 30,
            'status' => 'buka',
        ], $ganti);
    }

    public function test_admin_dapat_menambah_event(): void
    {
        $kategori = KategoriEvent::factory()->create();

        $this->actingAs($this->admin)
            ->post('/admin/events', $this->dataEvent($kategori))
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('event', ['judul' => 'Seminar Laravel', 'kuota' => 30]);
    }

    public function test_validasi_event_gagal_dengan_pesan_indonesia(): void
    {
        $kategori = KategoriEvent::factory()->create();

        $response = $this->actingAs($this->admin)
            ->from('/admin/events/create')
            ->post('/admin/events', $this->dataEvent($kategori, ['judul' => '', 'kuota' => 0]));

        $response->assertRedirect('/admin/events/create');
        $response->assertSessionHasErrors(['judul', 'kuota']);
        $this->assertStringContainsString('wajib diisi', session('errors')->first('judul'));
    }

    public function test_admin_dapat_mengubah_event(): void
    {
        $event = Event::factory()->create();

        $this->actingAs($this->admin)
            ->put("/admin/events/{$event->id}", $this->dataEvent($event->kategori, ['judul' => 'Judul Baru']))
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('event', ['id' => $event->id, 'judul' => 'Judul Baru']);
    }

    public function test_kuota_tidak_boleh_lebih_kecil_dari_jumlah_pendaftar(): void
    {
        $event = Event::factory()->create(['kuota' => 5]);
        $service = app(PendaftaranService::class);

        foreach (Peserta::factory()->count(3)->create() as $peserta) {
            $service->daftar($event, $peserta);
        }

        $this->actingAs($this->admin)
            ->put("/admin/events/{$event->id}", $this->dataEvent($event->kategori, ['kuota' => 2]))
            ->assertSessionHasErrors('kuota');

        $this->assertDatabaseHas('event', ['id' => $event->id, 'kuota' => 5]);
    }

    public function test_admin_dapat_menghapus_event_tanpa_pendaftar(): void
    {
        $event = Event::factory()->create();

        $this->actingAs($this->admin)->delete("/admin/events/{$event->id}")->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseMissing('event', ['id' => $event->id]);
    }

    public function test_event_dengan_pendaftar_tidak_dapat_dihapus(): void
    {
        $event = Event::factory()->create();
        app(PendaftaranService::class)->daftar($event, Peserta::factory()->create());

        $this->actingAs($this->admin)->delete("/admin/events/{$event->id}")->assertSessionHas('error');

        $this->assertDatabaseHas('event', ['id' => $event->id]);
    }

    public function test_pencarian_event_dan_paginasi(): void
    {
        Event::factory()->count(12)->create();
        Event::factory()->create(['judul' => 'Workshop Khusus Pencarian']);

        $this->actingAs($this->admin)
            ->get('/admin/events?q=Khusus%20Pencarian')
            ->assertOk()
            ->assertSee('Workshop Khusus Pencarian');

        $this->actingAs($this->admin)->get('/admin/events')->assertOk()->assertViewHas('events', fn ($e) => $e->count() === 10);
    }

    public function test_admin_dapat_crud_kategori(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/kategori-event', ['nama' => 'Robotika'])
            ->assertRedirect(route('admin.kategori-event.index'));

        $kategori = KategoriEvent::where('nama', 'Robotika')->firstOrFail();

        $this->actingAs($this->admin)
            ->put("/admin/kategori-event/{$kategori->id}", ['nama' => 'Robotika Lanjut'])
            ->assertRedirect(route('admin.kategori-event.index'));
        $this->assertDatabaseHas('kategori_event', ['nama' => 'Robotika Lanjut']);

        $this->actingAs($this->admin)->delete("/admin/kategori-event/{$kategori->id}");
        $this->assertDatabaseMissing('kategori_event', ['id' => $kategori->id]);
    }

    public function test_nama_kategori_harus_unik(): void
    {
        KategoriEvent::factory()->create(['nama' => 'Teknologi']);

        $this->actingAs($this->admin)
            ->post('/admin/kategori-event', ['nama' => 'Teknologi'])
            ->assertSessionHasErrors('nama');
    }
}
