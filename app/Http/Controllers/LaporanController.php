<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Registrasi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));

        $registrasis = Registrasi::with(['pasien', 'dokter', 'billing'])
            ->whereDate('tanggal_registrasi', $tanggal)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPasien = $registrasis->count();
        $totalPendapatan = $registrasis->sum(function ($reg) {
            return $reg->billing ? $reg->billing->total_biaya : 0;
        });

        return view('laporan.harian', compact('tanggal', 'registrasis', 'totalPasien', 'totalPendapatan'));
    }
}
