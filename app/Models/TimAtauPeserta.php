<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimAtauPeserta extends Model
{
    use HasFactory;

    protected $table = 'tim_atau_pesertas';

    protected $fillable = [
        'nama_tim_peserta',
        'asal_unit_daerah',
        'cabang_id',
    ];

    public function cabangLomba(): BelongsTo
    {
        return $this->belongsTo(CabangLomba::class, 'cabang_id');
    }

    public function pertandinganTimA(): HasMany
    {
        return $this->hasMany(Pertandingan::class, 'tim_a_id');
    }

    public function pertandinganTimB(): HasMany
    {
        return $this->hasMany(Pertandingan::class, 'tim_b_id');
    }

    public function klasemen(): HasMany
    {
        return $this->hasMany(Klasemen::class, 'tim_peserta_id');
    }
}
