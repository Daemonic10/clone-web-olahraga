<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pertandingan extends Model
{
    use HasFactory;

    protected $table = 'pertandingans';

    protected $fillable = [
        'cabang_id',
        'tim_a_id',
        'tim_b_id',
        'tanggal_tanding',
        'lokasi_lapangan',
        'skor_a',
        'skor_b',
        'status_lomba',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_tanding' => 'datetime',
            'skor_a' => 'integer',
            'skor_b' => 'integer',
        ];
    }

    public function cabangLomba(): BelongsTo
    {
        return $this->belongsTo(CabangLomba::class, 'cabang_id');
    }

    public function timA(): BelongsTo
    {
        return $this->belongsTo(TimAtauPeserta::class, 'tim_a_id');
    }

    public function timB(): BelongsTo
    {
        return $this->belongsTo(TimAtauPeserta::class, 'tim_b_id');
    }

    public function rekamanDanDokumentasi(): HasMany
    {
        return $this->hasMany(RekamanDanDokumentasi::class, 'pertandingan_id');
    }
}
