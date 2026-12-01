<?php

namespace Tests\Feature;

use App\Models\Kavling;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Fase3Test extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_dapat_membatalkan_pesanan_dengan_alasan(): void
    {
        $admin = User::factory()->admin()->create();
        $kavling = Kavling::factory()->create(['status' => 'dipesan']);
        $pemesanan = Pemesanan::factory()->for($kavling)->create(['status' => 'aktif']);

        $this->actingAs($admin)->put(route('admin.pemesanan.batalkan', $pemesanan), [
            'alasan' => 'Pembeli mengundurkan diri',
        ])->assertRedirect();

        $this->assertSame('dibatalkan', $pemesanan->fresh()->status);
        $this->assertSame('Pembeli mengundurkan diri', $pemesanan->fresh()->alasan_batal);
        $this->assertSame('tersedia', $kavling->fresh()->status);
        $this->assertDatabaseHas('log_aktivitas', [
            'aksi' => 'batalkan pesanan',
            'objek' => $pemesanan->kode,
        ]);
    }

    public function test_pesanan_berbayar_tidak_dapat_dibatalkan_tanpa_refund(): void
    {
        $admin = User::factory()->admin()->create();
        $pemesanan = Pemesanan::factory()->create(['status' => 'aktif']);
        $tagihan = Tagihan::factory()->for($pemesanan)->create(['status' => 'lunas']);
        Pembayaran::factory()->for($tagihan)->create(['status' => 'terverifikasi']);

        $this->actingAs($admin)->put(route('admin.pemesanan.batalkan', $pemesanan), [
            'alasan' => 'Pembeli mengundurkan diri',
        ])->assertSessionHasErrors('status');

        $this->assertSame('aktif', $pemesanan->fresh()->status);
    }

    public function test_alasan_pembatalan_wajib_diisi(): void
    {
        $admin = User::factory()->admin()->create();
        $pemesanan = Pemesanan::factory()->create(['status' => 'aktif']);

        $this->actingAs($admin)->put(route('admin.pemesanan.batalkan', $pemesanan), [])
            ->assertSessionHasErrors('alasan');

        $this->assertSame('aktif', $pemesanan->fresh()->status);
    }

    public function test_pesanan_dengan_bukti_menunggu_tidak_dapat_dibatalkan(): void
    {
        $admin = User::factory()->admin()->create();
        $pemesanan = Pemesanan::factory()->create(['status' => 'aktif']);
        $tagihan = Tagihan::factory()->for($pemesanan)->create(['status' => 'menunggu_verifikasi']);
        Pembayaran::factory()->for($tagihan)->create(['status' => 'menunggu']);

        $this->actingAs($admin)->put(route('admin.pemesanan.batalkan', $pemesanan), [
            'alasan' => 'Pembeli mengundurkan diri',
        ])->assertSessionHasErrors('status');

        $this->assertSame('aktif', $pemesanan->fresh()->status);
    }

    public function test_admin_dapat_mereset_kata_sandi_pengguna_tanpa_email(): void
    {
        $admin = User::factory()->admin()->create();
        $pembeli = User::factory()->create();

        $this->actingAs($admin)->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertSee($pembeli->email);

        $this->actingAs($admin)->put(route('admin.pengguna.sandi', $pembeli), [
            'password' => 'sandi-baru-123',
            'password_confirmation' => 'sandi-baru-123',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('sandi-baru-123', $pembeli->fresh()->password));
        $this->assertDatabaseHas('log_aktivitas', [
            'aksi' => 'reset kata sandi',
            'objek' => $pembeli->email,
        ]);
    }

    public function test_pembeli_tidak_dapat_membuka_kelola_pengguna(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.pengguna.index'))
            ->assertStatus(403);
    }

    public function test_tagihan_lunas_tidak_dapat_dibayar_ulang(): void
    {
        Storage::fake('local');

        $pembeli = User::factory()->create();
        $tagihan = Tagihan::factory()->for(Pemesanan::factory()->for($pembeli))->create([
            'status' => 'lunas',
        ]);

        $this->actingAs($pembeli)->get(route('pembeli.pembayaran.create', $tagihan))
            ->assertRedirect(route('pembeli.pemesanan.show', $tagihan->pemesanan_id));

        $this->actingAs($pembeli)->post(route('pembeli.pembayaran.store', $tagihan), [
            'bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect();

        $this->assertSame(0, Pembayaran::count());
    }

    public function test_pesanan_dibatalkan_tidak_bisa_dibayar_lagi(): void
    {
        Storage::fake('local');

        $pembeli = User::factory()->create();
        $pemesanan = Pemesanan::factory()->for($pembeli)->create([
            'status' => 'dibatalkan',
            'alasan_batal' => 'Batas waktu pembayaran terlampaui',
        ]);
        $tagihan = Tagihan::factory()->for($pemesanan)->create(['status' => 'belum_bayar']);

        $this->actingAs($pembeli)->get(route('pembeli.pemesanan.show', $pemesanan))
            ->assertOk()
            ->assertSee('Pesanan dibatalkan: Batas waktu pembayaran terlampaui')
            ->assertDontSee(route('pembeli.pembayaran.create', $tagihan), false);

        $this->actingAs($pembeli)->post(route('pembeli.pembayaran.store', $tagihan), [
            'bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect();

        $this->assertSame(0, Pembayaran::count());
    }

    public function test_pembeli_dapat_membatalkan_pesanannya_sendiri_belum_bayar(): void
    {
        $pembeli = User::factory()->create();
        $kavling = Kavling::factory()->create(['status' => 'dipesan']);
        $pemesanan = Pemesanan::factory()->for($pembeli)->for($kavling)->create(['status' => 'menunggu_pembayaran']);
        Tagihan::factory()->for($pemesanan)->create(['status' => 'belum_bayar']);

        $this->actingAs($pembeli)->put(route('pembeli.pemesanan.batalkan', $pemesanan), [
            'alasan' => 'Berubah pikiran',
        ])->assertRedirect(route('pembeli.pemesanan.show', $pemesanan));

        $this->assertSame('dibatalkan', $pemesanan->fresh()->status);
        $this->assertSame('Berubah pikiran', $pemesanan->fresh()->alasan_batal);
        $this->assertSame('tersedia', $kavling->fresh()->status);
    }

    public function test_pembeli_tidak_dapat_membatalkan_pesanan_pembeli_lain(): void
    {
        $pemesanan = Pemesanan::factory()->create(['status' => 'menunggu_pembayaran']);
        Tagihan::factory()->for($pemesanan)->create(['status' => 'belum_bayar']);

        $this->actingAs(User::factory()->create())
            ->put(route('pembeli.pemesanan.batalkan', $pemesanan), [])
            ->assertStatus(403);

        $this->assertSame('menunggu_pembayaran', $pemesanan->fresh()->status);
    }

    public function test_pembeli_tidak_dapat_membatalkan_pesanan_yang_sudah_dibayar(): void
    {
        $pembeli = User::factory()->create();
        $pemesanan = Pemesanan::factory()->for($pembeli)->create(['status' => 'menunggu_pembayaran']);
        $tagihan = Tagihan::factory()->for($pemesanan)->create(['status' => 'menunggu_verifikasi']);
        Pembayaran::factory()->for($tagihan)->create(['status' => 'menunggu']);

        $this->actingAs($pembeli)->put(route('pembeli.pemesanan.batalkan', $pemesanan), [])
            ->assertSessionHasErrors('status');

        $this->assertSame('menunggu_pembayaran', $pemesanan->fresh()->status);
    }
}
