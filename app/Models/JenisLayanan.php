<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisLayanan extends Model
{
    protected $fillable = ['nama', 'estimasi_hari', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}