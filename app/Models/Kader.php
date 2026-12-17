<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kader extends Model
{
    public const JENJANG_OPTIONS = ['Calon Kader', 'MAPABA', 'PKD', 'PKL'];

    protected $fillable = [
        'nim',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'nomor_telepon',
        'email',
        'asal_universitas',
        'fakultas',
        'komisariat',
        'jenjang_kaderisasi',
        'tahun_masuk',
        'foto_path',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tahun_masuk' => 'integer',
        ];
    }

    public function histories(): HasMany
    {
        return $this->hasMany(KaderisasiHistory::class);
    }

    public function managementStructures(): HasMany
    {
        return $this->hasMany(ManagementStructure::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function historyFor(string $jenjang): ?KaderisasiHistory
    {
        return $this->histories->firstWhere('jenjang', $jenjang);
    }
}
