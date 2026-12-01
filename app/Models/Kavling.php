<?php

namespace App\Models;

use Database\Factories\KavlingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kavling extends Model
{
    /** @use HasFactory<KavlingFactory> */
    use HasFactory;

    protected $fillable = [
        'kode', 'blok', 'nomor', 'luas_m2', 'harga', 'status', 'keterangan', 'aktif',
    ];

    protected function casts(): array
    {
        return [
            'luas_m2' => 'decimal:2',
            'harga' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function opsiCicilan(): HasMany
    {
        return $this->hasMany(OpsiCicilan::class);
    }

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }
}
