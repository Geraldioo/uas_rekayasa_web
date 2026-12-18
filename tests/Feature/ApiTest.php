<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\KategoriEvent;
use App\Models\Peserta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function masukSebagaiAdmin(): User
    {
        $admin = User::factory()->admin()->create();
        Sanctum::actingAs($admin);

        return $admin;
    }

    private function masukSebagaiPeserta(): Peserta
    {
        $user = User::factory()->create();
        $peserta = Peserta::factory()->create(['user_id' => $user->id]);
        Sanctum::actingAs($user);

        return $peserta;
    }

    private function dataEvent(KategoriEvent $kategori, array $ganti = []): array
    {
        return array_merge([
            'kategori_event_id' => $kategori->id,
            'judul' => 'Seminar API',
            'deskripsi' => 'Membangun RESTful API.',
            'lokasi' => 'Online',
            'tanggal_event' => now()->addDays(5)->toDateTimeString(),
            'harga' => 0,
            'kuota' => 50,
            'status' => 'buka',
        ], $ganti);
    }

    public function test_tanpa_token_menghasilkan_401_berformat_json(): void
    {
        $this->getJson('/api/v1/events')
            ->assertStatus(401)
            ->assertJson(['success' => false]);
    }

    public function test_login_api_mengembalikan_token(): void
    {
        User::factory()->create(['email' => 'api@test.com']);

        $this->postJson('/api/v1/login', ['email' => 'api@test.com', 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['success', 'message', 'data' => ['token', 'token_type', 'user']]);
    }

    public function test_login_api_salah_menghasilkan_401(): void
    {
        User::factory()->create(['email' => 'api@test.com']);

        $this->postJson('/api/v1/login', ['email' => 'api@test.com', 'password' => 'salah'])
            ->assertStatus(401)
            ->assertJson(['success' => false]);
    }

    public function test_daftar_event_dengan_filter_dan_paginasi(): void
    {
        $this->masukSebagaiPeserta();
        Event::factory()->count(12)->create();
        Event::factory()->create(['judul' => 'Seminar Unik Filter']);

        $this->getJson('/api/v1/events?per_page=5')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [['id', 'judul', 'kuota', 'terisi', 'sisa_kuota', 'kategori' => ['id', 'nama']]],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);

        $this->getJson('/api/v1/events?q=Unik%20Filter')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.judul', 'Seminar Unik Filter');
    }

    public function test_detail_event(): void
    {
        $this->masukSebagaiPeserta();
        $event = Event::factory()->create();

        $this->getJson("/api/v1/events/{$event->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $event->id)
            ->assertJsonPath('success', true);
    }

    public function test_event_tidak_ditemukan_menghasilkan_404(): void
    {
        $this->masukSebagaiPeserta();

        $this->getJson('/api/v1/events/99999')
            ->assertStatus(404)
            ->assertJson(['success' => false]);
    }

    public function test_peserta_tidak_dapat_menambah_event(): void
    {
        $this->masukSebagaiPeserta();
        $kategori = KategoriEvent::factory()->create();

        $this->postJson('/api/v1/events', $this->dataEvent($kategori))
            ->assertStatus(403)
            ->assertJson(['success' => false]);
    }

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_event(): void
    {
        $this->masukSebagaiAdmin();
        $kategori = KategoriEvent::factory()->create();

        $respon = $this->postJson('/api/v1/events', $this->dataEvent($kategori))
            ->assertStatus(201)
            ->assertJsonPath('success', true);

        $id = $respon->json('data.id');
        $this->assertDatabaseHas('event', ['id' => $id, 'judul' => 'Seminar API']);

        $this->putJson("/api/v1/events/{$id}", $this->dataEvent($kategori, ['judul' => 'Seminar API Baru']))
            ->assertOk()
            ->assertJsonPath('data.judul', 'Seminar API Baru');

        $this->deleteJson("/api/v1/events/{$id}")->assertOk();
        $this->assertDatabaseMissing('event', ['id' => $id]);
    }

    public function test_validasi_gagal_menghasilkan_422_berformat_json(): void
    {
        $this->masukSebagaiAdmin();
        $kategori = KategoriEvent::factory()->create();

        $this->postJson('/api/v1/events', $this->dataEvent($kategori, ['judul' => '', 'kuota' => 0]))
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['judul', 'kuota']);
    }

    public function test_endpoint_aturan_bisnis_pendaftaran_event(): void
    {
        $peserta = $this->masukSebagaiPeserta();
        $event = Event::factory()->create(['kuota' => 1]);

        $this->postJson("/api/v1/events/{$event->id}/daftar")
            ->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['kode_tiket', 'status']]);

        $this->postJson("/api/v1/events/{$event->id}/daftar")
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        $this->assertDatabaseHas('pendaftaran', ['event_id' => $event->id, 'peserta_id' => $peserta->id]);
    }

    public function test_admin_tidak_dapat_memakai_endpoint_daftar(): void
    {
        $this->masukSebagaiAdmin();
        $event = Event::factory()->create();

        $this->postJson("/api/v1/events/{$event->id}/daftar")->assertStatus(403);
    }

    public function test_ringkasan_hanya_untuk_admin(): void
    {
        $this->masukSebagaiPeserta();
        $this->getJson('/api/v1/ringkasan')->assertStatus(403);

        $this->masukSebagaiAdmin();
        $this->getJson('/api/v1/ringkasan')
            ->assertOk()
            ->assertJsonStructure(['data' => ['total_event', 'event_mendatang', 'total_peserta', 'pendaftaran_menunggu']]);
    }
}
