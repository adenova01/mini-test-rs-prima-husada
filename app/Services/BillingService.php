<?php

namespace App\Services;

use App\Models\Billing;
use App\Models\BillingDetail;
use App\Models\Registrasi;
use App\Models\Tindakan;
use App\Models\Obat;
use Illuminate\Support\Facades\DB;

class BillingService
{
    /**
     * Buat billing baru dengan transaction.
     *
     * @param Registrasi $registrasi
     * @param array $tindakan  Array of ['tindakan_id' => id, 'qty' => qty]
     * @param array $obat      Array of ['obat_id' => id, 'qty' => qty]
     * @return Billing
     */
    public function createBilling(Registrasi $registrasi, array $tindakan = [], array $obat = []): Billing
    {
        return DB::transaction(function () use ($registrasi, $tindakan, $obat) {
            $tarifKonsultasi = $registrasi->dokter->tarif_konsultasi;
            $totalBiaya = $tarifKonsultasi;

            $billing = Billing::create([
                'registrasi_id' => $registrasi->id,
                'total_biaya' => 0,
            ]);

            BillingDetail::create([
                'billing_id' => $billing->id,
                'jenis' => 'tindakan',
                'tindakan_id' => null,
                'obat_id' => null,
                'qty' => 1,
                'harga' => $tarifKonsultasi,
                'subtotal' => $tarifKonsultasi,
            ]);

            foreach ($tindakan as $item) {
                if (empty($item['tindakan_id'])) continue;

                $tindakanModel = Tindakan::find($item['tindakan_id']);
                if (!$tindakanModel) continue;

                $qty = max(1, (int) ($item['qty'] ?? 1));
                $subtotal = $tindakanModel->tarif * $qty;
                $totalBiaya += $subtotal;

                BillingDetail::create([
                    'billing_id' => $billing->id,
                    'jenis' => 'tindakan',
                    'tindakan_id' => $tindakanModel->id,
                    'obat_id' => null,
                    'qty' => $qty,
                    'harga' => $tindakanModel->tarif,
                    'subtotal' => $subtotal,
                ]);
            }

            foreach ($obat as $item) {
                if (empty($item['obat_id'])) continue;

                $obatModel = Obat::find($item['obat_id']);
                if (!$obatModel) continue;

                $qty = max(1, (int) ($item['qty'] ?? 1));
                $subtotal = $obatModel->harga * $qty;
                $totalBiaya += $subtotal;

                BillingDetail::create([
                    'billing_id' => $billing->id,
                    'jenis' => 'obat',
                    'tindakan_id' => null,
                    'obat_id' => $obatModel->id,
                    'qty' => $qty,
                    'harga' => $obatModel->harga,
                    'subtotal' => $subtotal,
                ]);
            }

            $billing->update(['total_biaya' => $totalBiaya]);
            $registrasi->update(['status' => 'selesai']);

            return $billing->load('details.tindakan', 'details.obat');
        });
    }
}
