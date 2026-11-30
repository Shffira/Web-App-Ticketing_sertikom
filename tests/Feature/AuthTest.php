<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/pelanggan/dashboard')->assertRedirect('/login');
    }

    public function test_login_mengarahkan_sesuai_peran(): void
    {
        User::factory()->create(['email' => 'a@test.com', 'password' => 'rahasia123', 'role' => 'admin']);
        User::factory()->create(['email' => 'c@test.com', 'password' => 'rahasia123', 'role' => 'customer']);

        $this->post('/login', ['email' => 'a@test.com', 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');

        $this->post('/login', ['email' => 'c@test.com', 'password' => 'rahasia123'])
            ->assertRedirect(route('customer.dashboard'));
    }

    public function test_login_gagal_menampilkan_pesan(): void
    {
        User::factory()->create(['email' => 'c@test.com', 'password' => 'rahasia123']);

        $this->from('/login')->post('/login', ['email' => 'c@test.com', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_peran_dibatasi_middleware(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/pelanggan/dashboard')->assertForbidden();
    }

    public function test_pengguna_yang_sudah_login_tidak_terjebak_redirect_berulang(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        foreach (['/login', '/daftar'] as $url) {
            $this->actingAs($admin)->get($url)->assertRedirect(route('admin.dashboard'));
            $this->actingAs($customer)->get($url)->assertRedirect(route('customer.dashboard'));
        }
    }

 public function test_beranda_publik_bisa_dibuka_tamu_dan_pengguna_login(): void
{
    $this->get('/')->assertOk();
    $this->actingAs($this->makeUser('admin'))->get('/')->assertOk();
}

private function makeUser(string $role): User
{
    return User::factory()->create(['role' => $role]);
}

    public function test_halaman_daftar_bisa_dibuka(): void
    {
        $this->get('/daftar')->assertOk();
        $this->get('/login')->assertOk();
    }

    public function test_pelanggan_bisa_daftar_dan_masuk_dashboard(): void
    {
        $this->post('/daftar', [
            'name' => 'Andi Pratama', 'email' => 'andi@example.com',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('customer.dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'andi@example.com', 'role' => 'customer']);
    }

    public function test_role_dari_input_diabaikan_saat_daftar(): void
    {
        $this->post('/daftar', [
            'name' => 'Nakal', 'email' => 'nakal@example.com', 'role' => 'admin',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ]);

        $this->assertSame('customer', User::where('email', 'nakal@example.com')->value('role'));
    }

    public function test_validasi_daftar(): void
    {
        User::factory()->create(['email' => 'ada@example.com']);

        $this->post('/daftar', ['name' => '', 'email' => 'ada@example.com', 'password' => 'pendek', 'password_confirmation' => 'beda'])
            ->assertSessionHasErrors(['name', 'email', 'password']);
    }
}
