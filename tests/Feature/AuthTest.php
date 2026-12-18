<?php

namespace Tests\Feature;

use App\Models\Peserta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_diarahkan_ke_dashboard_admin(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin@test.com']);

        $response = $this->post('/login', ['email' => 'admin@test.com', 'password' => 'password']);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_peserta_login_diarahkan_ke_dashboard_peserta(): void
    {
        $user = User::factory()->create(['email' => 'peserta@test.com']);
        Peserta::factory()->create(['user_id' => $user->id]);

        $response = $this->post('/login', ['email' => 'peserta@test.com', 'password' => 'password']);

        $response->assertRedirect(route('peserta.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_dengan_kata_sandi_salah_ditolak(): void
    {
        User::factory()->create(['email' => 'peserta@test.com']);

        $response = $this->from('/login')->post('/login', ['email' => 'peserta@test.com', 'password' => 'salah']);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_dibatasi_setelah_lima_percobaan(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'x@test.com', 'password' => 'salah']);
        }

        $this->post('/login', ['email' => 'x@test.com', 'password' => 'salah'])->assertStatus(429);
    }

    public function test_registrasi_membuat_user_peserta_dan_profil_peserta(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@test.com',
            'no_hp' => '081234567890',
            'instansi' => 'Unpam',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('peserta.dashboard'));
        $this->assertDatabaseHas('users', ['email' => 'budi@test.com', 'role' => 'peserta']);
        $this->assertDatabaseHas('peserta', ['nama' => 'Budi Santoso', 'no_hp' => '081234567890']);
        $this->assertAuthenticated();
    }

    public function test_registrasi_tidak_dapat_menyetel_role_admin(): void
    {
        $this->post('/register', [
            'name' => 'Penyusup',
            'email' => 'penyusup@test.com',
            'no_hp' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ]);

        $this->assertDatabaseHas('users', ['email' => 'penyusup@test.com', 'role' => 'peserta']);
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
