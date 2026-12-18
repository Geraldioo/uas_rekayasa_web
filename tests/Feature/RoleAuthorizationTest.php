<?php

namespace Tests\Feature;

use App\Models\Peserta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function buatPeserta(): User
    {
        $user = User::factory()->create();
        Peserta::factory()->create(['user_id' => $user->id]);

        return $user;
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get('/admin/events')->assertRedirect(route('login'));
        $this->get('/peserta/events')->assertRedirect(route('login'));
    }

    public function test_peserta_tidak_dapat_mengakses_halaman_admin(): void
    {
        $this->actingAs($this->buatPeserta())->get('/admin/events')->assertForbidden();
        $this->actingAs($this->buatPeserta())->get('/admin/dashboard')->assertForbidden();
    }

    public function test_admin_tidak_dapat_mengakses_halaman_peserta(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/peserta/events')->assertForbidden();
    }

    public function test_admin_dapat_mengakses_halaman_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/events')->assertOk();
        $this->actingAs($admin)->get('/admin/kategori-event')->assertOk();
        $this->actingAs($admin)->get('/admin/pendaftaran')->assertOk();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    }

    public function test_peserta_dapat_mengakses_halaman_peserta(): void
    {
        $user = $this->buatPeserta();

        $this->actingAs($user)->get('/peserta/events')->assertOk();
        $this->actingAs($user)->get('/peserta/pendaftaran')->assertOk();
        $this->actingAs($user)->get('/peserta/dashboard')->assertOk();
    }
}
