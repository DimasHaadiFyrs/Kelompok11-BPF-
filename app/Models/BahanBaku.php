<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    protected $fillable = ['nama', 'satuan', 'stok_saat_ini', 'batas_minimum'];

    public function riwayats()
    {
        return $this->hasMany(RiwayatStok::class)->latest();
    }
}