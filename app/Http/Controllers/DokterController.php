<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Http\Requests\DokterRequest;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = Dokter::orderBy('created_at', 'desc')->paginate(10);
        return view('dokter.index', compact('dokters'));
    }

    public function create()
    {
        return view('dokter.create');
    }

    public function store(DokterRequest $request)
    {
        Dokter::create($request->validated());
        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit(Dokter $dokter)
    {
        return view('dokter.edit', compact('dokter'));
    }

    public function update(DokterRequest $request, Dokter $dokter)
    {
        $dokter->update($request->validated());
        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();
        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil dihapus.');
    }
}
