<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Billing extends Model
{
    protected $fillable = [
        'registrasi_id',
        'total_biaya',
    ];

    protected $casts = [
        'total_biaya' => 'decimal:2',
    ];

    public function registrasi(): BelongsTo
    {
        return $this->belongsTo(Registrasi::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(BillingDetail::class);
    }
}
