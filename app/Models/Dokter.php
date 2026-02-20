<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    protected $fillable = [
        'nama_dokter',
        'spesialisasi',
        'tarif_konsultasi',
    ];

    protected $casts = [
        'tarif_konsultasi' => 'decimal:2',
    ];

    public function registrasis(): HasMany
    {
        return $this->hasMany(Registrasi::class);
    }
}
