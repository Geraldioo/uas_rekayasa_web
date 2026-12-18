<?php

namespace Tests\Feature;

use App\Exceptions\PendaftaranException;
use App\Models\Event;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use App\Models\User;
use App\Services\PendaftaranService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AturanPendaftaranTest extends TestCase
{
    use RefreshDatabase;

    private PendaftaranService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(PendaftaranService::class);
    }

    public function test_pendaftaran_berhasil_dan_kode_tiket_unik_terbentuk(): void
    {
        $event = Event::factory()->create(['kuota' => 10]);
        $pertama = $this->service->daftar($event, Peserta::factory()->create());
        $kedua = $this->service->daftar($event, Peserta::factory()->create());

        $this->assertMatchesRegularExpression('/^SMK-\d{4}-[A-Z0-9]{6}$/', $pertama->kode_tiket);
        $this->assertNotEquals($pertama->kode_tiket, $kedua->kode_tiket);
        $this->assertSame('menunggu', $pertama->status);
    }

    public function test_pendaftaran_ditolak_saat_kuota_penuh(): void
    {
        $event = Event::factory()->create(['kuota' => 1]);
        $this->service->daftar($event, Peserta::factory()->create());

        $this->expectException(PendaftaranException::class);
        $this->expectExceptionMessage('Kuota event sudah penuh');

        $this->service->daftar($event, Peserta::factory()->create());
    }

    public function test_pendaftar_ganda_pada_event_sama_ditolak(): void
    {
        $event = Event::factory()->create(['kuota' => 10]);
        $peserta = Peserta::factory()->create();
        $this->service->daftar($event, $peserta);

        $this->expectException(PendaftaranException::class);
        $this->expectExceptionMessage('sudah terdaftar');

        $this->service->daftar($event, $peserta);
    }

    public function test_pendaftaran_ditolak_setelah_tanggal_event_terlewat(): void
    {
        $event = Event::factory()->terlewat()->create();

        $this->expectException(PendaftaranException::class);
        $this->expectExceptionMessage('terlewat');

        $this->service->daftar($event, Peserta::factory()->create());
    }

    public function test_pendaftaran_ditolak_saat_event_ditutup_panitia(): void
    {
        $event = Event::factory()->create(['status' => 'tutup']);

        $this->expectException(PendaftaranException::class);

        $this->service->daftar($event, Peserta::factory()->create());
    }

    public function test_pendaftaran_batal_tidak_menghitung_kuota(): void
    {
        $event = Event::factory()->create(['kuota' => 1]);
        $pendaftaran = $this->service->daftar($event, Peserta::factory()->create());
        $pendaftaran->update(['status' => 'batal']);

        $baru = $this->service->daftar($event, Peserta::factory()->create());

        $this->assertDatabaseHas('pendaftaran', ['id' => $baru->id]);
        $this->assertSame(1, $event->fresh()->terisi);
    }

    public function test_peserta_mendaftar_lewat_halaman_web(): void
    {
        $user = User::factory()->create();
        Peserta::factory()->create(['user_id' => $user->id]);
        $event = Event::factory()->create();

        $this->actingAs($user)
            ->post("/peserta/events/{$event->id}/daftar")
            ->assertRedirect(route('peserta.pendaftaran.index'));

        $this->assertDatabaseCount('pendaftaran', 1);
    }

    public function test_admin_tidak_dapat_konfirmasi_event_berbayar_tanpa_bukti(): void
    {
        $admin = User::factory()->admin()->create();
        $event = Event::factory()->berbayar()->create();
        $pendaftaran = $this->service->daftar($event, Peserta::factory()->create());

        $this->actingAs($admin)
            ->patch("/admin/pendaftaran/{$pendaftaran->id}/konfirmasi")
            ->assertSessionHas('error');

        $this->assertSame('menunggu', $pendaftaran->fresh()->status);
    }

    public function test_admin_dapat_konfirmasi_event_gratis(): void
    {
        $admin = User::factory()->admin()->create();
        $event = Event::factory()->gratis()->create();
        $pendaftaran = $this->service->daftar($event, Peserta::factory()->create());

        $this->actingAs($admin)
            ->patch("/admin/pendaftaran/{$pendaftaran->id}/konfirmasi")
            ->assertSessionHas('success');

        $this->assertSame('terkonfirmasi', Pendaftaran::find($pendaftaran->id)->status);
    }
}
