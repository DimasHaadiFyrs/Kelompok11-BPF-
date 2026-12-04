<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokLog extends Model
{
    protected $table = 'stok_log';

    protected $fillable = ['bahan_baku_id', 'user_id', 'tipe', 'jumlah', 'keterangan'];

    protected function casts(): array
    {
        return ['jumlah' => 'decimal:2'];
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'bahan_baku_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
