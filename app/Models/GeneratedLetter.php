<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneratedLetter extends Model
{
    public const TEMPLATES = [
        'undangan' => 'Surat Undangan',
        'permohonan' => 'Surat Permohonan',
        'mandat' => 'Surat Mandat',
        'pemberitahuan' => 'Surat Pemberitahuan',
    ];

    protected $fillable = [
        'jenis_template',
        'nomor_surat',
        'lampiran',
        'perihal',
        'tanggal_surat',
        'tempat_surat',
        'tujuan_surat',
        'alamat_tujuan',
        'isi_surat',
        'detail_tambahan',
        'nama_penandatangan_1',
        'jabatan_penandatangan_1',
        'nama_penandatangan_2',
        'jabatan_penandatangan_2',
        'letter_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'detail_tambahan' => 'array',
        ];
    }

    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function templateLabel(): string
    {
        return self::TEMPLATES[$this->jenis_template] ?? ucfirst($this->jenis_template);
    }
}
