<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'no_nota', 'pelanggan_id', 'user_id', 'total_berat', 'total_harga',
        'status_cucian', 'status_bayar', 'metode_bayar', 'tanggal_masuk',
        'estimasi_selesai', 'tanggal_diambil',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'estimasi_selesai' => 'date',
        'tanggal_diambil' => 'datetime',
    ];

    public function pelanggan() { return $this->belongsTo(Pelanggan::class); }
    public function kasir() { return $this->belongsTo(User::class, 'user_id'); }
    public function details() { return $this->hasMany(DetailPesanan::class); }
}