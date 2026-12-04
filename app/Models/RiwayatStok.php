<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStok extends Model
{
    protected $fillable = ['bahan_baku_id', 'user_id', 'tipe', 'jumlah', 'keterangan'];

    public function bahanBaku() { return $this->belongsTo(BahanBaku::class); }
    public function user() { return $this->belongsTo(User::class); }
}