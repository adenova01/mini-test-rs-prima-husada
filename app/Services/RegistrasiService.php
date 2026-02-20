<?php

namespace App\Services;

use App\Models\Registrasi;
use App\Models\Pasien;
use App\Models\Dokter;

class RegistrasiService
{
    public function getAll()
    {
        return Registrasi::with(['pasien', 'dokter', 'billing'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    public function create(array $data): Registrasi
    {
        return Registrasi::create([
            'pasien_id' => $data['pasien_id'],
            'dokter_id' => $data['dokter_id'],
            'tanggal_registrasi' => $data['tanggal_registrasi'],
            'keluhan' => $data['keluhan'],
            'status' => 'menunggu',
        ]);
    }

    public function findById(int $id): Registrasi
    {
        return Registrasi::with(['pasien', 'dokter', 'billing.details.tindakan', 'billing.details.obat'])
            ->findOrFail($id);
    }
}
