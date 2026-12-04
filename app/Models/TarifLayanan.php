<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifLayanan extends Model
{
    protected $fillable = ['jenis_cucian_id', 'jenis_layanan_id', 'harga_per_kg', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function jenisCucian() { return $this->belongsTo(JenisCucian::class); }
    public function jenisLayanan() { return $this->belongsTo(JenisLayanan::class); }
}