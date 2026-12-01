<?php

namespace App\Models;

use Database\Factories\PemesananFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemesanan extends Model
{
    /** @use HasFactory<PemesananFactory> */
    use HasFactory;

    protected $table = 'pemesanan';

    protected $fillable = [
        'kode', 'user_id', 'kavling_id', 'metode', 'harga_terkunci', 'dp_persen',
        'tenor_bulan', 'nominal_angsuran', 'status', 'tgl_pesan', 'alasan_batal',
    ];

    protected function casts(): array
    {
        return [
            'harga_terkunci' => 'integer',
            'dp_persen' => 'integer',
            'tenor_bulan' => 'integer',
            'nominal_angsuran' => 'integer',
            'tgl_pesan' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kavling(): BelongsTo
    {
        return $this->belongsTo(Kavling::class);
    }

    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class);
    }
}
