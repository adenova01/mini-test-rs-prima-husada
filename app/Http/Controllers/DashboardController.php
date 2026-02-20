<?php

namespace App\Http\Controllers;

use App\Models\Registrasi;
use App\Models\Pasien;
use App\Models\Billing;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPasien = Pasien::count();
        $totalRegistrasiHariIni = Registrasi::whereDate('tanggal_registrasi', today())->count();
        $totalMenunggu = Registrasi::where('status', 'menunggu')->count();
        $pendapatanHariIni = Billing::whereHas('registrasi', function ($q) {
            $q->whereDate('tanggal_registrasi', today());
        })->sum('total_biaya');

        $registrasiTerbaru = Registrasi::with(['pasien', 'dokter'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalPasien',
            'totalRegistrasiHariIni',
            'totalMenunggu',
            'pendapatanHariIni',
            'registrasiTerbaru'
        ));
    }
}
