<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KaderisasiHistory extends Model
{
    public const JENJANG_LEVELS = ['MAPABA', 'PKD', 'PKL'];

    protected $fillable = [
        'kader_id',
        'jenjang',
        'status',
        'tahun_pelaksanaan',
        'lokasi_pelaksanaan',
        'penyelenggara',
        'nomor_sertifikat',
    ];

    public function kader(): BelongsTo
    {
        return $this->belongsTo(Kader::class);
    }
}
