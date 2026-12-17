<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    public const STATUS_LIST = ['Akan Datang', 'Berlangsung', 'Selesai', 'Dibatalkan'];

    protected $fillable = [
        'nama_kegiatan',
        'slug',
        'deskripsi',
        'tanggal_kegiatan',
        'tanggal_selesai',
        'lokasi',
        'gambar_path',
        'status',
        'is_published',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'datetime',
            'tanggal_selesai' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereIn('status', ['Akan Datang', 'Berlangsung'])
            ->orderBy('tanggal_kegiatan');
    }
}
