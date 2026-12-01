<?php

namespace Tests\Feature;

use App\Models\Kavling;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Pengaturan;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_bukti_lebih_dari_2_mb_ditolak(): void
    {
        Storage::fake('local');

        $pembeli = User::factory()->create();
        $tagihan = Tagihan::factory()->for(Pemesanan::factory()->for($pembeli))->create();

        $this->actingAs($pembeli)->post(route('pembeli.pembayaran.store', $tagihan), [
            'bukti' => UploadedFile::fake()->create('bukti.pdf', 2049, 'application/pdf'),
        ])->assertSessionHasErrors('bukti');

        $this->assertSame(0, Pembayaran::count());
    }

    public function test_verifikasi_dp_menjual_kavling_dan_kwitansi_berurutan(): void
    {
        Storage::fake('local');

        Pengaturan::create(['kunci' => 'kwitansi_terakhir', 'nilai' => '0']);
        $pembeli = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $kavling = Kavling::factory()->create(['status' => 'dipesan']);
        $pemesanan = Pemesanan::factory()->for($pembeli)->for($kavling)->create();

        $dp = Tagihan::factory()->for($pemesanan)->create([
            'jenis' => 'dp',
            'urutan' => 0,
            'nominal' => 27_000_000,
        ]);
        $angsuran = Tagihan::factory()->for($pemesanan)->create([
            'jenis' => 'angsuran',
            'urutan' => 1,
            'nominal' => 9_000_000,
        ]);

        $this->actingAs($pembeli)->post(route('pembeli.pembayaran.store', $dp), [
            'bukti' => UploadedFile::fake()->image('dp.jpg'),
        ])->assertRedirect();
        $this->actingAs($admin)->put(route('admin.verifikasi.update', Pembayaran::firstOrFail()), [
            'setuju' => 1,
        ])->assertRedirect();

        $this->assertSame('KW-0001', Pembayaran::firstOrFail()->no_kwitansi);
        $this->assertSame('terjual', $kavling->fresh()->status);
        $this->assertSame('aktif', $pemesanan->fresh()->status);

        $this->actingAs($pembeli)->post(route('pembeli.pembayaran.store', $angsuran), [
            'bukti' => UploadedFile::fake()->image('angsuran.jpg'),
        ])->assertRedirect();
        $this->actingAs($admin)->put(route('admin.verifikasi.update', Pembayaran::latest('id')->firstOrFail()), [
            'setuju' => 1,
        ])->assertRedirect();

        $this->assertSame('KW-0002', Pembayaran::latest('id')->firstOrFail()->no_kwitansi);
    }

    public function test_pembeli_lain_tidak_dapat_mengunduh_kwitansi(): void
    {
        $pemesanan = Pemesanan::factory()->create();
        $tagihan = Tagihan::factory()->for($pemesanan)->create();
        $pembayaran = Pembayaran::factory()->for($tagihan)->create([
            'status' => 'terverifikasi',
            'no_kwitansi' => 'KW-0001',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('pembeli.kwitansi.download', $pembayaran))
            ->assertStatus(403);
    }

    public function test_pemilik_pesanan_dapat_mengunduh_kwitansi_pdf(): void
    {
        $pemesanan = Pemesanan::factory()->create();
        $tagihan = Tagihan::factory()->for($pemesanan)->create();
        $pembayaran = Pembayaran::factory()->for($tagihan)->create([
            'status' => 'terverifikasi',
            'no_kwitansi' => 'KW-0001',
            'tgl_verifikasi' => now(),
        ]);

        $response = $this->actingAs($pemesanan->user)
            ->get(route('pembeli.kwitansi.download', $pembayaran));

        $response->assertOk();
        $this->assertStringContainsString('pdf', (string) $response->headers->get('Content-Type'));
    }

    public function test_bukti_yang_ditolak_dapat_diunggah_ulang(): void
    {
        Storage::fake('local');

        $pembeli = User::factory()->create();
        $tagihan = Tagihan::factory()->for(Pemesanan::factory()->for($pembeli))->create();
        $lama = Pembayaran::factory()->for($tagihan)->create([
            'status' => 'ditolak',
            'alasan_tolak' => 'Bukti buram',
        ]);

        $this->actingAs($pembeli)->post(route('pembeli.pembayaran.store', $tagihan), [
            'bukti' => UploadedFile::fake()->image('ulang.jpg'),
        ])->assertRedirect();

        $baru = Pembayaran::latest('id')->firstOrFail();

        $this->assertSame('menunggu_verifikasi', $tagihan->fresh()->status);
        $this->assertSame(2, Pembayaran::count());
        $this->assertSame('menunggu', $baru->status);
        $this->assertGreaterThan($lama->id, $baru->id);
    }
}
