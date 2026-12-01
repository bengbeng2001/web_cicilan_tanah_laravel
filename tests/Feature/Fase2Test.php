<?php

namespace Tests\Feature;

use App\Models\Kavling;
use App\Models\LogAktivitas;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Pengaturan;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class Fase2Test extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_reset_kata_sandi_lewat_email(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'lupa@example.test']);

        $this->get(route('password.request'))->assertOk()->assertSee('Lupa Kata Sandi');
        $this->get(route('password.reset', 'token-contoh'))->assertOk()->assertSee('Kata Sandi Baru');

        $this->post(route('password.email'), ['email' => 'lupa@example.test'])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($user, ResetPassword::class);

        $token = Password::broker()->createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'lupa@example.test',
            'password' => 'sandi-baru-123',
            'password_confirmation' => 'sandi-baru-123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('sandi-baru-123', $user->fresh()->password));
    }

    public function test_laporan_pemasukan_dapat_dilihat_dan_diekspor(): void
    {
        $admin = User::factory()->admin()->create();
        $pemesanan = Pemesanan::factory()->create();
        $tagihan = Tagihan::factory()->for($pemesanan)->create();
        Pembayaran::factory()->for($tagihan)->create([
            'status' => 'terverifikasi',
            'no_kwitansi' => 'KW-0001',
            'nominal_pokok' => 9_000_000,
            'denda' => 18_000,
            'total' => 9_018_000,
            'tgl_verifikasi' => now(),
        ]);

        $this->actingAs($admin)->get(route('admin.laporan.index'))
            ->assertOk()
            ->assertSee('KW-0001')
            ->assertSee($pemesanan->user->name);

        $csv = $this->actingAs($admin)->get(route('admin.laporan.csv'))->assertOk();
        $this->assertStringContainsString('KW-0001', $csv->streamedContent());

        $this->actingAs($admin)->get(route('admin.laporan.pdf'))->assertOk();
    }

    public function test_log_aktivitas_menampilkan_catatan_admin(): void
    {
        $admin = User::factory()->admin()->create();
        LogAktivitas::create(['user_id' => $admin->id, 'aksi' => 'ubah harga', 'objek' => 'A-01']);

        $this->actingAs($admin)->get(route('admin.log.index'))
            ->assertOk()
            ->assertSee('ubah harga')
            ->assertSee('A-01')
            ->assertSee($admin->name);
    }

    public function test_dashboard_menyediakan_tautan_whatsapp_tunggakan(): void
    {
        $admin = User::factory()->admin()->create();
        $pembeli = User::factory()->create(['no_hp' => '081234567890']);
        $pemesanan = Pemesanan::factory()->for($pembeli)->create();
        Tagihan::factory()->for($pemesanan)->create([
            'jenis' => 'angsuran',
            'status' => 'belum_bayar',
            'jatuh_tempo' => today()->subDays(10),
            'denda_berjalan' => 18_000,
        ]);

        // Dashboard berisi kartu ringkasan; tabel tunggakan di halaman tersendiri.
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pemasukan bulan ini')
            ->assertSee('Angsuran terlambat')
            ->assertDontSee('wa.me/', false);

        $this->actingAs($admin)->get(route('admin.tunggakan.index'))
            ->assertOk()
            ->assertSee('Tunggakan')
            ->assertSee('Terlambat')
            ->assertSee('Hubungi WhatsApp')
            ->assertSee('wa.me/6281234567890', false);
    }

    public function test_pembeli_melihat_penanda_tagihan_terlambat(): void
    {
        $pembeli = User::factory()->create();
        $pemesanan = Pemesanan::factory()->for($pembeli)->create();
        Tagihan::factory()->for($pemesanan)->create([
            'jenis' => 'angsuran',
            'status' => 'belum_bayar',
            'jatuh_tempo' => today()->subDays(10),
        ]);

        $this->actingAs($pembeli)->get(route('pembeli.pemesanan.show', $pemesanan))
            ->assertOk()
            ->assertSee('Terlambat');
    }

    public function test_pesanan_kedaluwarsa_dibatalkan_otomatis_dan_kavling_dilepas(): void
    {
        Pengaturan::create(['kunci' => 'batas_bayar_pesanan_hari', 'nilai' => '3']);

        $kavling = Kavling::factory()->create(['status' => 'dipesan']);
        $pemesanan = Pemesanan::factory()->for($kavling)->create([
            'status' => 'menunggu_pembayaran',
            'tgl_pesan' => today()->subDays(3)->toDateString(),
        ]);
        Tagihan::factory()->for($pemesanan)->create(['status' => 'belum_bayar']);

        $this->artisan('app:batalkan-pesanan-kedaluwarsa')->assertSuccessful();

        $this->assertSame('dibatalkan', $pemesanan->fresh()->status);
        $this->assertSame('tersedia', $kavling->fresh()->status);
        $this->assertDatabaseHas('log_aktivitas', [
            'aksi' => 'batalkan pesanan otomatis',
            'objek' => $pemesanan->kode,
        ]);
    }

    public function test_pesanan_baru_atau_menunggu_verifikasi_tidak_dibatalkan(): void
    {
        Pengaturan::create(['kunci' => 'batas_bayar_pesanan_hari', 'nilai' => '3']);

        $baru = Pemesanan::factory()->create([
            'status' => 'menunggu_pembayaran',
            'tgl_pesan' => today()->toDateString(),
        ]);
        Tagihan::factory()->for($baru)->create(['status' => 'belum_bayar']);

        $menunggu = Pemesanan::factory()->create([
            'status' => 'menunggu_pembayaran',
            'tgl_pesan' => today()->subDays(10)->toDateString(),
        ]);
        $tagihan = Tagihan::factory()->for($menunggu)->create(['status' => 'menunggu_verifikasi']);
        Pembayaran::factory()->for($tagihan)->create(['status' => 'menunggu']);

        $this->artisan('app:batalkan-pesanan-kedaluwarsa')->assertSuccessful();

        $this->assertSame('menunggu_pembayaran', $baru->fresh()->status);
        $this->assertSame('menunggu_pembayaran', $menunggu->fresh()->status);
    }
}
