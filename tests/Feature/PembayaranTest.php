<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use App\Models\User;
use App\Services\PendaftaranService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Pendaftaran $pendaftaran;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->user = User::factory()->create();
        $peserta = Peserta::factory()->create(['user_id' => $this->user->id]);
        $event = Event::factory()->berbayar(75000)->create();
        $this->pendaftaran = app(PendaftaranService::class)->daftar($event, $peserta);
    }

    private function unggah(User $user, UploadedFile $berkas)
    {
        return $this->actingAs($user)->post("/peserta/pendaftaran/{$this->pendaftaran->id}/pembayaran", ['bukti' => $berkas]);
    }

    public function test_peserta_dapat_mengunggah_bukti_ke_disk_privat(): void
    {
        $this->unggah($this->user, UploadedFile::fake()->create('bukti.png', 100, 'image/png'))->assertSessionHas('success');

        $pembayaran = Pembayaran::firstOrFail();
        Storage::disk('local')->assertExists($pembayaran->bukti_path);
        $this->assertSame(75000, $pembayaran->jumlah);
        $this->assertStringStartsWith('bukti-pembayaran/', $pembayaran->bukti_path);
    }

    public function test_berkas_lama_terhapus_saat_diunggah_ulang(): void
    {
        $this->unggah($this->user, UploadedFile::fake()->create('satu.pdf', 100, 'application/pdf'));
        $lama = Pembayaran::firstOrFail()->bukti_path;

        $this->unggah($this->user, UploadedFile::fake()->create('dua.pdf', 100, 'application/pdf'));
        $baru = Pembayaran::firstOrFail()->bukti_path;

        $this->assertNotEquals($lama, $baru);
        Storage::disk('local')->assertMissing($lama);
        Storage::disk('local')->assertExists($baru);
        $this->assertDatabaseCount('pembayaran', 1);
    }

    public function test_berkas_terhapus_saat_pendaftaran_dibatalkan(): void
    {
        $this->unggah($this->user, UploadedFile::fake()->create('bukti.png', 100, 'image/png'));
        $path = Pembayaran::firstOrFail()->bukti_path;

        $this->actingAs($this->user)->delete("/peserta/pendaftaran/{$this->pendaftaran->id}");

        Storage::disk('local')->assertMissing($path);
        $this->assertDatabaseCount('pendaftaran', 0);
    }

    public function test_berkas_lebih_dari_2mb_ditolak(): void
    {
        $this->unggah($this->user, UploadedFile::fake()->create('besar.pdf', 3000, 'application/pdf'))
            ->assertSessionHasErrors('bukti');

        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_jenis_berkas_tidak_valid_ditolak(): void
    {
        $this->unggah($this->user, UploadedFile::fake()->create('skrip.txt', 10, 'text/plain'))
            ->assertSessionHasErrors('bukti');

        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_peserta_lain_tidak_dapat_mengunggah_ke_pendaftaran_orang_lain(): void
    {
        $lain = User::factory()->create();
        Peserta::factory()->create(['user_id' => $lain->id]);

        $this->unggah($lain, UploadedFile::fake()->create('bukti.png', 100, 'image/png'))->assertForbidden();
    }

    public function test_hanya_pemilik_dan_admin_dapat_mengunduh_bukti(): void
    {
        $this->unggah($this->user, UploadedFile::fake()->create('bukti.png', 100, 'image/png'));
        $pembayaran = Pembayaran::firstOrFail();

        $lain = User::factory()->create();
        Peserta::factory()->create(['user_id' => $lain->id]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($lain)->get("/pembayaran/{$pembayaran->id}/bukti")->assertForbidden();
        $this->actingAs($this->user)->get("/pembayaran/{$pembayaran->id}/bukti")->assertOk();
        $this->actingAs($admin)->get("/pembayaran/{$pembayaran->id}/bukti")->assertOk();
    }
}
