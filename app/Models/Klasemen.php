<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Klasemen extends Model
{
    use HasFactory;

    protected $table = 'klasemens';

    protected $fillable = [
        'tim_peserta_id',
        'emas',
        'perak',
        'perunggu',
    ];


    public function timPeserta(): BelongsTo
    {
        return $this->belongsTo(TimAtauPeserta::class, 'tim_peserta_id');
    }
}
