<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KomentarDukungan extends Model
{
    use HasFactory;

    protected $table = 'komentar_dukungans';

    protected $fillable = [
        'nama_pengirim',
        'asal_unit_daerah',
        'isi_pesan',
        'status_tampil',
    ];
}
