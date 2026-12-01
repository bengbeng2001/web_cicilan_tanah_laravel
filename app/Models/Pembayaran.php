<?php

namespace App\Models;

use Database\Factories\PembayaranFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    /** @use HasFactory<PembayaranFactory> */
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'tagihan_id', 'nominal_pokok', 'denda', 'total', 'bukti_path', 'tgl_upload',
        'status', 'alasan_tolak', 'diverifikasi_oleh', 'tgl_verifikasi', 'no_kwitansi',
    ];

    protected function casts(): array
    {
        return [
            'nominal_pokok' => 'integer',
            'denda' => 'integer',
            'total' => 'integer',
            'tgl_upload' => 'datetime',
            'tgl_verifikasi' => 'datetime',
        ];
    }

    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
