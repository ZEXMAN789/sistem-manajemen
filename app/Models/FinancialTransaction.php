<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialTransaction extends Model
{
    public const KATEGORI_LIST = [
        'Iuran Kader',
        'Kas Organisasi',
        'Dana Hibah / Sponsor',
        'Kegiatan & Kaderisasi',
        'Operasional Kesekretariatan',
        'Konsumsi & Akomodasi',
        'Transportasi',
        'Publikasi & Dokumentasi',
        'Lainnya',
    ];

    protected $fillable = [
        'tanggal_transaksi',
        'jenis_transaksi',
        'kategori',
        'keterangan',
        'nominal',
        'bukti_path',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'date',
            'nominal' => 'decimal:2',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePemasukan(Builder $query): Builder
    {
        return $query->where('jenis_transaksi', 'pemasukan');
    }

    public function scopePengeluaran(Builder $query): Builder
    {
        return $query->where('jenis_transaksi', 'pengeluaran');
    }
}
