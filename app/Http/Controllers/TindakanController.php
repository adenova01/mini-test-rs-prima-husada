<?php

namespace App\Http\Controllers;

use App\Models\Tindakan;
use App\Http\Requests\TindakanRequest;

class TindakanController extends Controller
{
    public function index()
    {
        $tindakans = Tindakan::orderBy('created_at', 'desc')->paginate(10);
        return view('tindakan.index', compact('tindakans'));
    }

    public function create()
    {
        return view('tindakan.create');
    }

    public function store(TindakanRequest $request)
    {
        Tindakan::create($request->validated());
        return redirect()->route('tindakan.index')->with('success', 'Data tindakan berhasil ditambahkan.');
    }

    public function edit(Tindakan $tindakan)
    {
        return view('tindakan.edit', compact('tindakan'));
    }

    public function update(TindakanRequest $request, Tindakan $tindakan)
    {
        $tindakan->update($request->validated());
        return redirect()->route('tindakan.index')->with('success', 'Data tindakan berhasil diperbarui.');
    }

    public function destroy(Tindakan $tindakan)
    {
        $tindakan->delete();
        return redirect()->route('tindakan.index')->with('success', 'Data tindakan berhasil dihapus.');
    }
}
