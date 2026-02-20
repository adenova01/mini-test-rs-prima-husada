<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Registrasi;
use App\Http\Requests\RegistrasiRequest;
use App\Services\RegistrasiService;

class RegistrasiController extends Controller
{
    protected RegistrasiService $registrasiService;

    public function __construct(RegistrasiService $registrasiService)
    {
        $this->registrasiService = $registrasiService;
    }

    public function index()
    {
        $registrasis = $this->registrasiService->getAll();
        return view('registrasi.index', compact('registrasis'));
    }

    public function create()
    {
        $pasiens = Pasien::orderBy('nama_pasien')->get();
        $dokters = Dokter::orderBy('nama_dokter')->get();
        return view('registrasi.create', compact('pasiens', 'dokters'));
    }

    public function store(RegistrasiRequest $request)
    {
        $this->registrasiService->create($request->validated());
        return redirect()->route('registrasi.index')->with('success', 'Registrasi berhasil dibuat.');
    }

    public function show(Registrasi $registrasi)
    {
        $registrasi = $this->registrasiService->findById($registrasi->id);
        return view('registrasi.show', compact('registrasi'));
    }
}
