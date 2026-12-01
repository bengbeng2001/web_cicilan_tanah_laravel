<?php

namespace Tests\Feature;

use App\Models\Pengaturan;
use App\Models\Tagihan;
use App\Services\CicilanService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CicilanTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_simulasi_135_juta_dp_20_persen_tenor_12_menghasilkan_dp_27_juta_dan_angsuran_9_juta(): void
    {
        $cicilan = new CicilanService;

        $simulasi = $cicilan->simulasi(135_000_000, 20, 12);
        $jadwal = $cicilan->jadwal(Carbon::parse('2026-01-31'), 12);

        $this->assertSame(27_000_000, $simulasi['dp']);
        $this->assertSame(108_000_000, $simulasi['pokok']);
        $this->assertSame(9_000_000, $simulasi['angsuran']);
        $this->assertCount(13, $jadwal);
        $this->assertSame('2026-01-31', $jadwal[0]);
        $this->assertSame('2026-02-28', $jadwal[1]);
    }

    public function test_denda_10_hari_menghasilkan_18000_dan_dibatasi_5_persen(): void
    {
        $cicilan = new CicilanService;
        $jatuhTempo = Carbon::parse('2026-01-05');

        $denda = $cicilan->hitungDenda(9_000_000, $jatuhTempo, Carbon::parse('2026-01-15'), 0.1, 5, 0);
        $dendaMaksimal = $cicilan->hitungDenda(9_000_000, $jatuhTempo, Carbon::parse('2027-01-15'), 0.1, 5, 0);

        $this->assertSame(18_000, $denda);
        $this->assertSame(450_000, $dendaMaksimal);
    }

    public function test_scheduler_menyimpan_denda_berjalan_untuk_angsuran_terlambat(): void
    {
        $this->travelTo(Carbon::parse('2026-01-15 12:00:00'));

        foreach (['denda_persen_per_minggu' => '0.1', 'denda_maks_persen' => '5', 'masa_tenggang_hari' => '0'] as $kunci => $nilai) {
            Pengaturan::create(compact('kunci', 'nilai'));
        }

        $tagihan = Tagihan::factory()->create([
            'jenis' => 'angsuran',
            'jatuh_tempo' => '2026-01-05',
            'nominal' => 9_000_000,
            'status' => 'belum_bayar',
        ]);

        $this->artisan('app:update-tagihan-terlambat')->assertSuccessful();

        $this->assertSame(18_000, $tagihan->fresh()->denda_berjalan);
    }
}
