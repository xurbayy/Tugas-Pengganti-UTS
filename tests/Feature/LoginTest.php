<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_bisa_dibuka(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk untuk mengelola data perpustakaan');
    }

    public function test_pengguna_bisa_login_dengan_email_dan_password(): void
    {
        $user = User::factory()->create([
            'email' => 'petugas@test.test',
            'password' => 'rahasia123',
            'role' => User::ROLE_PETUGAS,
        ]);

        $this->post('/login', [
            'email' => 'petugas@test.test',
            'password' => 'rahasia123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_password_salah_ditolak(): void
    {
        User::factory()->create([
            'email' => 'petugas@test.test',
            'password' => 'rahasia123',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'petugas@test.test',
            'password' => 'salah-sekali',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_email_wajib_berformat_email(): void
    {
        $this->post('/login', ['email' => 'bukan-email', 'password' => 'rahasia123'])
            ->assertSessionHasErrors('email');
    }

    public function test_dashboard_tidak_bisa_dibuka_tanpa_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_petugas_tidak_boleh_membuka_kelola_akun(): void
    {
        $petugas = User::factory()->create(['role' => User::ROLE_PETUGAS]);

        $this->actingAs($petugas)->get('/user')->assertForbidden();
    }

    public function test_admin_boleh_membuka_kelola_akun(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->get('/user')->assertOk();
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
    }
}