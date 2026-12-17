<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'modul',
        'aksi',
        'deskripsi',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $modul, string $aksi, string $deskripsi, ?int $userId = null): void
    {
        self::create([
            'user_id' => $userId ?? auth()->id(),
            'modul' => $modul,
            'aksi' => $aksi,
            'deskripsi' => $deskripsi,
        ]);
    }
}
