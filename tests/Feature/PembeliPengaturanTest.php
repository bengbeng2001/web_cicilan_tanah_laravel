<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PembeliPengaturanTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_pembeli_dapat_melihat_pengaturan_diri_dan_tombol_simpan_batalkan(): void
    {
        $pembeli = User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@example.test']);

        $this->actingAs($pembeli)->get(route('pembeli.pengaturan.index'))
            ->assertOk()
            ->assertSee('Pengaturan')
            ->assertSee('Budi Santoso')
            ->assertSee('budi@example.test')
            ->assertSee('Simpan perubahan')
            ->assertSee('Batalkan perubahan');
    }

    public function test_pembeli_dapat_mengubah_data_diri(): void
    {
        $pembeli = User::factory()->create(['email' => 'lama@example.test']);

        $this->actingAs($pembeli)->put(route('pembeli.pengaturan.update'), [
            'name' => 'Nama Baru',
            'email' => 'baru@example.test',
            'no_hp' => '081200000000',
        ])->assertRedirect();

        $pembeli->refresh();
        $this->assertSame('Nama Baru', $pembeli->name);
        $this->assertSame('baru@example.test', $pembeli->email);
        $this->assertSame('081200000000', $pembeli->no_hp);
    }

    public function test_email_harus_unik_untuk_pengguna_lain(): void
    {
        $pembeli = User::factory()->create();
        User::factory()->create(['email' => 'dipakai@example.test']);

        $this->actingAs($pembeli)->put(route('pembeli.pengaturan.update'), [
            'name' => $pembeli->name,
            'email' => 'dipakai@example.test',
        ])->assertSessionHasErrors('email');
    }

    public function test_tidak_bisa_mengakses_tanpa_login(): void
    {
        $this->get(route('pembeli.pengaturan.index'))->assertRedirect(route('login'));
    }
}
