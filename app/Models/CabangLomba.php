<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CabangLomba extends Model
{
    use HasFactory;

    protected $table = 'cabang_lomba';

    protected $fillable = [
        'nama_cabang',
        'kategori_besar',
        'keterangan',
    ];

    public function timAtauPeserta(): HasMany
    {
        return $this->hasMany(TimAtauPeserta::class, 'cabang_id');
    }

    public function pertandingan(): HasMany
    {
        return $this->hasMany(Pertandingan::class, 'cabang_id');
    }

    public function klasemen(): HasMany
    {
        return $this->hasMany(Klasemen::class, 'cabang_id');
    }

    public function rekamanDanDokumentasi(): HasMany
    {
        return $this->hasMany(RekamanDanDokumentasi::class, 'cabang_id');
    }
}
