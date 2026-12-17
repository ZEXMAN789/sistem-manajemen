<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Letter extends Model
{
    protected $fillable = [
        'jenis_surat',
        'nomor_surat',
        'tanggal_surat',
        'perihal',
        'asal_tujuan',
        'kategori_surat',
        'ringkasan',
        'file_path',
        'file_original_name',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function generatedLetter(): HasOne
    {
        return $this->hasOne(GeneratedLetter::class);
    }
}
