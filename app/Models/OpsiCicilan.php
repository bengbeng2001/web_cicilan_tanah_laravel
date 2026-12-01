<?php

namespace App\Models;

use Database\Factories\OpsiCicilanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpsiCicilan extends Model
{
    /** @use HasFactory<OpsiCicilanFactory> */
    use HasFactory;

    protected $table = 'opsi_cicilan';

    protected $fillable = ['kavling_id', 'dp_persen', 'tenor_bulan', 'aktif'];

    protected function casts(): array
    {
        return [
            'dp_persen' => 'integer',
            'tenor_bulan' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function kavling(): BelongsTo
    {
        return $this->belongsTo(Kavling::class);
    }
}
