<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registrasi extends Model
{
    protected $fillable = [
        'pasien_id',
        'dokter_id',
        'tanggal_registrasi',
        'keluhan',
        'status',
    ];

    protected $casts = [
        'tanggal_registrasi' => 'date',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }

    public function billing(): HasOne
    {
        return $this->hasOne(Billing::class);
    }
}
