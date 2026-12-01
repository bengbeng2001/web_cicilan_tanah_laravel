<?php

namespace Tests\Feature;

use App\Models\Kavling;
use App\Models\OpsiCicilan;
use App\Models\Pemesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PemesananTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_pemesanan_cicil_membuat_13_tagihan_dan_mengunci_harga(): void
    {
        $this->travelTo(Carbon::parse('2026-01-01 09:00:00'));

        $pembeli = User::factory()->create();
        $kavling = Kavling::factory()->create([
            'harga' => 135_000_000,
            'status' => 'tersedia',
        ]);
        OpsiCicilan::factory()->create(['dp_persen' => 20, 'tenor_bulan' => 12]);

        $this->actingAs($pembeli)->post(route('pembeli.pemesanan.store'), [
            'kavling_id' => $kavling->id,
            'metode' => 'cicil',
            'dp_persen' => 20,
            'tenor_bulan' => 12,
        ])->assertRedirect();

        $pemesanan = Pemesanan::firstOrFail();

        $this->assertSame(135_000_000, $pemesanan->harga_terkunci);
        $this->assertSame(9_000_000, $pemesanan->nominal_angsuran);
        $this->assertSame('dipesan', $kavling->fresh()->status);
        $this->assertSame(13, $pemesanan->tagihan()->count());
        $this->assertSame(27_000_000, $pemesanan->tagihan()->where('jenis', 'dp')->value('nominal'));
        $this->assertSame(9_000_000, $pemesanan->tagihan()->where('jenis', 'angsuran')->min('nominal'));
    }

    public function test_pemesanan_kedua_untuk_kavling_yang_sama_ditolak(): void
    {
        $kavling = Kavling::factory()->create(['status' => 'tersedia']);
        $pertama = User::factory()->create();
        $kedua = User::factory()->create();

        $this->actingAs($pertama)->post(route('pembeli.pemesanan.store'), [
            'kavling_id' => $kavling->id,
            'metode' => 'cash',
        ])->assertRedirect();

        $this->actingAs($kedua)->post(route('pembeli.pemesanan.store'), [
            'kavling_id' => $kavling->id,
            'metode' => 'cash',
        ])->assertSessionHasErrors('kavling_id');

        $this->assertSame(1, Pemesanan::count());
        $this->assertSame('dipesan', $kavling->fresh()->status);
    }

    public function test_pembeli_lain_tidak_dapat_membuka_pesanan(): void
    {
        $pemesanan = Pemesanan::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('pembeli.pemesanan.show', $pemesanan))
            ->assertStatus(403);
    }

    public function test_tamu_dialihkan_ke_halaman_masuk_saat_memesan(): void
    {
        $kavling = Kavling::factory()->create();

        $this->post(route('pembeli.pemesanan.store'), [
            'kavling_id' => $kavling->id,
            'metode' => 'cash',
        ])->assertRedirect(route('login'));
    }
}
