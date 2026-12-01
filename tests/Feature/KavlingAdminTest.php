<?php

namespace Tests\Feature;

use App\Models\Kavling;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class KavlingAdminTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[DataProvider('kavlingTerkunciProvider')]
    public function test_kavling_dipesan_atau_terjual_tidak_dapat_diubah(string $status): void
    {
        $admin = User::factory()->admin()->create();
        $kavling = Kavling::factory()->create(['status' => $status, 'harga' => 100_000_000]);

        // form ubah terkunci
        $this->actingAs($admin)->get(route('admin.kavlings.edit', $kavling))
            ->assertSessionHasErrors('status');

        // update ditolak, data tidak berubah
        $this->actingAs($admin)->put(route('admin.kavlings.update', $kavling), [
            'kode' => $kavling->kode,
            'blok' => $kavling->blok,
            'nomor' => $kavling->nomor,
            'luas_m2' => $kavling->luas_m2,
            'harga' => 1_000_000,
            'aktif' => true,
        ])->assertSessionHasErrors('status');

        $this->assertSame(100_000_000, $kavling->fresh()->harga);
        $this->assertSame($status, $kavling->fresh()->status);
    }

    public static function kavlingTerkunciProvider(): array
    {
        return ['dipesan' => ['dipesan'], 'terjual' => ['terjual']];
    }

    public function test_kavling_tersedia_masih_dapat_diubah(): void
    {
        $admin = User::factory()->admin()->create();
        $kavling = Kavling::factory()->create(['status' => 'tersedia', 'harga' => 100_000_000]);

        $this->actingAs($admin)->put(route('admin.kavlings.update', $kavling), [
            'kode' => $kavling->kode,
            'blok' => $kavling->blok,
            'nomor' => $kavling->nomor,
            'luas_m2' => $kavling->luas_m2,
            'harga' => 90_000_000,
            'aktif' => true,
        ])->assertRedirect(route('admin.kavlings.index'));

        $this->assertSame(90_000_000, $kavling->fresh()->harga);
    }
}
