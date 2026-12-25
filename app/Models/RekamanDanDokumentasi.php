<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekamanDanDokumentasi extends Model
{
    use HasFactory;

    protected $table = 'rekaman_dan_dokumentasis';

    protected $fillable = [
        'cabang_id',
        'pertandingan_id',
        'jenis_media',
        'judul_media',
        'tanggal_media',
        'url_media',
        'url_thumbnail',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_media' => 'date',
        ];
    }

    public function cabangLomba(): BelongsTo
    {
        return $this->belongsTo(CabangLomba::class, 'cabang_id');
    }

    public function pertandingan(): BelongsTo
    {
        return $this->belongsTo(Pertandingan::class, 'pertandingan_id');
    }
}
