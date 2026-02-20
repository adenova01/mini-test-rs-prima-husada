<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Http\Requests\ObatRequest;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::orderBy('created_at', 'desc')->paginate(10);
        return view('obat.index', compact('obats'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(ObatRequest $request)
    {
        Obat::create($request->validated());
        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(ObatRequest $request, Obat $obat)
    {
        $obat->update($request->validated());
        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        $obat->delete();
        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus.');
    }
}
