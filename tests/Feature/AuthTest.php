<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_halaman_daftar_menggunakan_template(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Tanah Asri Residence')
            ->assertSee('Daftar Akun')
            ->assertSee('Budi Santoso')
            ->assertSee('nama@email.com')
            ->assertSee('0812 3456 7890')
            ->assertSee('********');
    }

    public function test_aset_memakai_https_di_belakang_proxy(): void
    {
        $response = $this->withHeader('X-Forwarded-Proto', 'https')
            ->get(route('login'))
            ->assertOk();

        $this->assertStringContainsString('href="https://', $response->getContent());
        $this->assertStringNotContainsString('href="http://', $response->getContent());
    }

    public function test_halaman_aplikasi_memakai_navigasi_template(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'pembeli']))
            ->get(route('pembeli.kavlings.index'))
            ->assertOk()
            ->assertSee('Tanah Asri Residence')
            ->assertSee('bg-brand')
            ->assertSee('Denah Kavling');
    }

    public function test_semua_halaman_admin_render(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        foreach ([
            'admin.dashboard',
            'admin.tunggakan.index',
            'admin.kavlings.index',
            'admin.kavlings.create',
            'admin.opsi.index',
            'admin.opsi.create',
            'admin.pemesanan.index',
            'admin.verifikasi.index',
            'admin.pengaturan.index',
            'admin.laporan.index',
            'admin.log.index',
            'admin.pengguna.index',
        ] as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }
    }

    public function test_halaman_admin_memakai_layout_panel_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Panel Admin')
            ->assertSee('ui-admin-nav')
            ->assertDontSee('Pesanan Saya');
    }

    public function test_halaman_pembeli_tidak_memakai_navigasi_admin(): void
    {
        $pembeli = User::factory()->create(['role' => 'pembeli']);

        $this->actingAs($pembeli)->get(route('pembeli.pemesanan.index'))
            ->assertOk()
            ->assertSee('Pesanan Saya')
            ->assertDontSee('ui-admin-nav')
            ->assertDontSee('Panel Admin');
    }

    public function test_admin_tidak_dapat_mengakses_area_pembeli(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('pembeli.kavlings.index'))->assertStatus(403);
    }

    public function test_pembeli_tidak_dapat_mengakses_area_admin(): void
    {
        $pembeli = User::factory()->create(['role' => 'pembeli']);

        $this->actingAs($pembeli)->get(route('admin.dashboard'))->assertStatus(403);
    }

    public function test_pendaftaran_tanpa_konfirmasi_kata_sandi_berhasil(): void
    {
        $this->post(route('register'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'no_hp' => '081234567890',
            'password' => 'password123',
        ])->assertRedirect(route('pembeli.kavlings.index'));

        $this->assertDatabaseHas('users', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'role' => 'pembeli',
        ]);
    }
}
