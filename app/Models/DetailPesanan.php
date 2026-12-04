<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    protected $fillable = [
        'pesanan_id', 'jenis_cucian_id', 'jenis_layanan_id',
        'berat_kg', 'harga_per_kg', 'subtotal',
    ];

    public function jenisCucian() { return $this->belongsTo(JenisCucian::class); }
    public function jenisLayanan() { return $this->belongsTo(JenisLayanan::class); }
}