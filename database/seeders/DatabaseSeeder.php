<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Tindakan;
use App\Models\Obat;
use App\Models\Registrasi;
use App\Models\Billing;
use App\Models\BillingDetail;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Dokter
        $dokters = [
            ['nama_dokter' => 'dr. Ahmad Hidayat, Sp.PD', 'spesialisasi' => 'Penyakit Dalam', 'tarif_konsultasi' => 150000],
            ['nama_dokter' => 'dr. Siti Rahayu, Sp.A', 'spesialisasi' => 'Anak', 'tarif_konsultasi' => 125000],
            ['nama_dokter' => 'dr. Budi Santoso', 'spesialisasi' => 'Umum', 'tarif_konsultasi' => 100000],
            ['nama_dokter' => 'dr. Dewi Lestari, Sp.OG', 'spesialisasi' => 'Kebidanan', 'tarif_konsultasi' => 175000],
            ['nama_dokter' => 'dr. Rudi Hartono, Sp.THT', 'spesialisasi' => 'THT', 'tarif_konsultasi' => 135000],
        ];
        foreach ($dokters as $d) {
            Dokter::create($d);
        }

        // Tindakan
        $tindakans = [
            ['nama_tindakan' => 'Pemasangan Infus', 'tarif' => 75000],
            ['nama_tindakan' => 'Injeksi Obat', 'tarif' => 50000],
            ['nama_tindakan' => 'Nebulizer', 'tarif' => 85000],
            ['nama_tindakan' => 'Hecting / Jahit Luka', 'tarif' => 150000],
            ['nama_tindakan' => 'EKG', 'tarif' => 120000],
            ['nama_tindakan' => 'Cek Gula Darah', 'tarif' => 35000],
            ['nama_tindakan' => 'Tes Darah Lengkap', 'tarif' => 200000],
            ['nama_tindakan' => 'Rontgen Thorax', 'tarif' => 250000],
        ];
        foreach ($tindakans as $t) {
            Tindakan::create($t);
        }

        // Obat
        $obats = [
            ['nama_obat' => 'Paracetamol 500mg', 'harga' => 5000],
            ['nama_obat' => 'Amoxicillin 500mg', 'harga' => 8000],
            ['nama_obat' => 'Omeprazole 20mg', 'harga' => 12000],
            ['nama_obat' => 'Cetirizine 10mg', 'harga' => 6000],
            ['nama_obat' => 'Ibuprofen 400mg', 'harga' => 7500],
            ['nama_obat' => 'Metformin 500mg', 'harga' => 10000],
            ['nama_obat' => 'Antasida Suspensi', 'harga' => 15000],
            ['nama_obat' => 'Salbutamol Inhaler', 'harga' => 45000],
            ['nama_obat' => 'Vitamin C 1000mg', 'harga' => 3500],
            ['nama_obat' => 'Dexamethasone 0.5mg', 'harga' => 4000],
        ];
        foreach ($obats as $o) {
            Obat::create($o);
        }
    }
}
