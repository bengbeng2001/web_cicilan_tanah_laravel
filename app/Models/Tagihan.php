<?php

namespace App\Models;

use Database\Factories\TagihanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tagihan extends Model
{
    /** @use HasFactory<TagihanFactory> */
    use HasFactory;

    protected $table = 'tagihan';

    protected $fillable = ['pemesanan_id', 'jenis', 'urutan', 'jatuh_tempo', 'nominal', 'denda_berjalan', 'status'];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'jatuh_tempo' => 'date',
            'nominal' => 'integer',
            'denda_berjalan' => 'integer',
        ];
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function pesanTagihan(): string
    {
        $pemesanan = $this->pemesanan;
        $jatuhTempo = $this->jatuh_tempo->format('d/m/Y');
        $total = number_format($this->nominal + $this->denda_berjalan, 0, ',', '.');

        return "Halo {$pemesanan->user->name}, tagihan {$pemesanan->kavling->kode} jatuh tempo {$jatuhTempo} sebesar Rp {$total}. Mohon segera dibayar. Terima kasih.";
    }
}
