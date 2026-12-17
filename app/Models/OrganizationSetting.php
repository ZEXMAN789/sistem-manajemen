<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationSetting extends Model
{
    protected $fillable = [
        'nama_organisasi',
        'tagline',
        'deskripsi_singkat',
        'sejarah',
        'visi',
        'misi',
        'tujuan_organisasi',
        'periode_aktif',
        'alamat',
        'email',
        'telepon',
        'whatsapp',
        'instagram',
        'facebook',
        'youtube',
        'tiktok',
        'website',
        'logo_path',
        'ketua_nama',
        'ketua_jabatan',
        'sekretaris_nama',
        'sekretaris_jabatan',
    ];

    public static function current(): self
    {
        return self::first() ?? new self([
            'nama_organisasi' => 'PC PMII Wonosobo',
            'tagline' => 'Dzikir, Fikir, dan Amal Sholeh',
            'periode_aktif' => '2025-2026',
            'ketua_jabatan' => 'Ketua Umum PC PMII Wonosobo',
            'sekretaris_jabatan' => 'Sekretaris Umum PC PMII Wonosobo',
        ]);
    }
}
