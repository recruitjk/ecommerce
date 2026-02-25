<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $table = 'pesanans';

    protected $fillable = [
        'user_id',
        'produk_id',
        'total_produk',
        'harga_total',
        'status',
    ];

    const STATUS_MENUNGGU = 'menunggu';
    const STATUS_PENGIRIMAN = 'dalam_pengiriman';
    const STATUS_SELESAI = 'selesai';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }

    public function getStatusBadgeColor(): string
    {
        return match($this->status) {
            self::STATUS_MENUNGGU => 'danger',
            self::STATUS_PENGIRIMAN => 'warning',
            self::STATUS_SELESAI => 'success',
            default => 'secondary',
        };
    }

    public function getStatusLabel(): string
    {
        return match($this->status) {
            self::STATUS_MENUNGGU => 'Menunggu',
            self::STATUS_PENGIRIMAN => 'Dalam Pengiriman',
            self::STATUS_SELESAI => 'Selesai',
            default => 'Unknown',
        };
    }
}
