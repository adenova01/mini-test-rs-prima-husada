@extends('layouts.app')

@section('title', 'Buat Billing')
@section('page-title', 'Buat Billing')

@section('content')
<form action="{{ route('billing.store', $registrasi) }}" method="POST" id="billingForm">
    @csrf
    <div class="row">
        <div class="col-md-8">
            {{-- Info Pasien --}}
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-person me-2"></i>Informasi Pasien & Dokter</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">Pasien</p>
                            <p class="fw-bold">{{ $registrasi->pasien->nama_pasien }} ({{ $registrasi->pasien->no_rm }})</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">Dokter</p>
                            <p class="fw-bold">{{ $registrasi->dokter->nama_dokter }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">Keluhan</p>
                            <p>{{ $registrasi->keluhan }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">Tarif Konsultasi</p>
                            <p class="fw-bold text-success">{{ format_rupiah($registrasi->dokter->tarif_konsultasi) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tindakan --}}
            <div class="card mb-4">
                <div class="card-header bg-white d-flex align-items-center justify-content-between">
                    <h6 class="mb-0"><i class="bi bi-clipboard2-pulse me-2"></i>Tindakan</h6>
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addTindakan()">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Tindakan
                    </button>
                </div>
                <div class="card-body" id="tindakanContainer">
                    <p class="text-muted small" id="noTindakan">Belum ada tindakan ditambahkan.</p>
                </div>
            </div>

            {{-- Obat --}}
            <div class="card mb-4">
                <div class="card-header bg-white d-flex align-items-center justify-content-between">
                    <h6 class="mb-0"><i class="bi bi-capsule me-2"></i>Obat</h6>
                    <button type="button" class="btn btn-outline-success btn-sm" onclick="addObat()">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Obat
                    </button>
                </div>
                <div class="card-body" id="obatContainer">
                    <p class="text-muted small" id="noObat">Belum ada obat ditambahkan.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card sticky-top" style="top: 1rem;">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-calculator me-2"></i>Ringkasan</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Konsultasi:</span>
                        <span id="konsultasiTotal">{{ format_rupiah($registrasi->dokter->tarif_konsultasi) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tindakan:</span>
                        <span id="tindakanTotal">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Obat:</span>
                        <span id="obatTotal">Rp 0</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total:</span>
                        <span class="text-success" id="grandTotal">{{ format_rupiah($registrasi->dokter->tarif_konsultasi) }}</span>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-circle me-1"></i>Simpan Billing
                    </button>
                    <a href="{{ route('registrasi.show', $registrasi) }}" class="btn btn-secondary w-100 mt-2">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    const tindakanData = @json($tindakans);
    const obatData = @json($obats);
    const konsultasi = {{ $registrasi->dokter->tarif_konsultasi }};
    let tindakanCount = 0;
    let obatCount = 0;

    function addTindakan() {
        document.getElementById('noTindakan')?.remove();
        const container = document.getElementById('tindakanContainer');
        const idx = tindakanCount++;

        let options = '<option value="">-- Pilih Tindakan --</option>';
        tindakanData.forEach(t => {
            options += `<option value="${t.id}" data-tarif="${t.tarif}">${t.nama_tindakan} - Rp ${Number(t.tarif).toLocaleString('id-ID')}</option>`;
        });

        const row = document.createElement('div');
        row.className = 'row mb-2 tindakan-row';
        row.id = `tindakan-row-${idx}`;
        row.innerHTML = `
            <div class="col-md-7">
                <select class="form-select form-select-sm" name="tindakan[${idx}][tindakan_id]" onchange="calculate()">${options}</select>
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control form-control-sm" name="tindakan[${idx}][qty]" value="1" min="1" onchange="calculate()" onkeyup="calculate()">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="removeRow('tindakan-row-${idx}')"><i class="bi bi-x"></i></button>
            </div>
        `;
        container.appendChild(row);
    }

    function addObat() {
        document.getElementById('noObat')?.remove();
        const container = document.getElementById('obatContainer');
        const idx = obatCount++;

        let options = '<option value="">-- Pilih Obat --</option>';
        obatData.forEach(o => {
            options += `<option value="${o.id}" data-harga="${o.harga}">${o.nama_obat} - Rp ${Number(o.harga).toLocaleString('id-ID')}</option>`;
        });

        const row = document.createElement('div');
        row.className = 'row mb-2 obat-row';
        row.id = `obat-row-${idx}`;
        row.innerHTML = `
            <div class="col-md-7">
                <select class="form-select form-select-sm" name="obat[${idx}][obat_id]" onchange="calculate()">${options}</select>
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control form-control-sm" name="obat[${idx}][qty]" value="1" min="1" onchange="calculate()" onkeyup="calculate()">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="removeRow('obat-row-${idx}')"><i class="bi bi-x"></i></button>
            </div>
        `;
        container.appendChild(row);
    }

    function removeRow(id) {
        document.getElementById(id)?.remove();
        calculate();
    }

    function formatRupiah(amount) {
        return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
    }

    function calculate() {
        let tindakanSum = 0;
        document.querySelectorAll('.tindakan-row').forEach(row => {
            const select = row.querySelector('select');
            const qty = row.querySelector('input[type="number"]');
            const opt = select.options[select.selectedIndex];
            if (opt && opt.dataset.tarif) {
                tindakanSum += parseFloat(opt.dataset.tarif) * parseInt(qty.value || 1);
            }
        });

        let obatSum = 0;
        document.querySelectorAll('.obat-row').forEach(row => {
            const select = row.querySelector('select');
            const qty = row.querySelector('input[type="number"]');
            const opt = select.options[select.selectedIndex];
            if (opt && opt.dataset.harga) {
                obatSum += parseFloat(opt.dataset.harga) * parseInt(qty.value || 1);
            }
        });

        document.getElementById('tindakanTotal').textContent = formatRupiah(tindakanSum);
        document.getElementById('obatTotal').textContent = formatRupiah(obatSum);
        document.getElementById('grandTotal').textContent = formatRupiah(konsultasi + tindakanSum + obatSum);
    }
</script>
@endpush
@endsection
