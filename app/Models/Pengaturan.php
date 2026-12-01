<?php

namespace App\Models;

use Database\Factories\PengaturanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    /** @use HasFactory<PengaturanFactory> */
    use HasFactory;

    protected $table = 'pengaturan';

    protected $fillable = ['kunci', 'nilai'];

    public static function nilai(string $kunci, string $default = ''): string
    {
        return static::where('kunci', $kunci)->value('nilai') ?? $default;
    }
}
