<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    protected $fillable = [
        'no_rm',
        'nama_pasien',
        'nik',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($pasien) {
            if (empty($pasien->no_rm)) {
                $last = static::orderBy('id', 'desc')->first();
                $nextNumber = $last ? ((int) substr($last->no_rm, 2)) + 1 : 1;
                $pasien->no_rm = 'RM' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    public function registrasis(): HasMany
    {
        return $this->hasMany(Registrasi::class);
    }
}
