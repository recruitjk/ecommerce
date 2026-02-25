<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laporan extends Model
{
    protected $table = 'laporans';

    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'status',
    ];

    const STATUS_BARU = 'baru';
    const STATUS_DIPROSES = 'diproses';
    const STATUS_SELESAI = 'selesai';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tanggapans(): HasMany
    {
        return $this->hasMany(Tanggapan::class);
    }

    public function getExcerpt($length = 100): string
    {
        if (strlen($this->isi) > $length) {
            return substr($this->isi, 0, $length) . '...';
        }
        return $this->isi;
    }
}
