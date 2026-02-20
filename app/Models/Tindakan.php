<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tindakan extends Model
{
    protected $fillable = [
        'nama_tindakan',
        'tarif',
    ];

    protected $casts = [
        'tarif' => 'decimal:2',
    ];
}
