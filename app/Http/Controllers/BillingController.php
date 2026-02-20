<?php

namespace App\Http\Controllers;

use App\Models\Registrasi;
use App\Models\Tindakan;
use App\Models\Obat;
use App\Models\Billing;
use App\Services\BillingService;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    protected BillingService $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function create(Registrasi $registrasi)
    {
        if ($registrasi->billing) {
            return redirect()->route('billing.show', $registrasi->billing->id)
                ->with('info', 'Billing sudah dibuat untuk registrasi ini.');
        }

        $registrasi->load(['pasien', 'dokter']);
        $tindakans = Tindakan::orderBy('nama_tindakan')->get();
        $obats = Obat::orderBy('nama_obat')->get();

        return view('billing.create', compact('registrasi', 'tindakans', 'obats'));
    }

    public function store(Request $request, Registrasi $registrasi)
    {
        $request->validate([
            'tindakan' => 'nullable|array',
            'tindakan.*.tindakan_id' => 'nullable|exists:tindakans,id',
            'tindakan.*.qty' => 'nullable|integer|min:1',
            'obat' => 'nullable|array',
            'obat.*.obat_id' => 'nullable|exists:obats,id',
            'obat.*.qty' => 'nullable|integer|min:1',
        ]);

        $billing = $this->billingService->createBilling(
            $registrasi,
            $request->input('tindakan', []),
            $request->input('obat', [])
        );

        return redirect()->route('billing.show', $billing->id)
            ->with('success', 'Billing berhasil dibuat.');
    }

    public function show(Billing $billing)
    {
        $billing->load([
            'registrasi.pasien',
            'registrasi.dokter',
            'details.tindakan',
            'details.obat',
        ]);

        return view('billing.show', compact('billing'));
    }
}
