<?php

namespace App\Http\Controllers;

use App\Models\BulanKas;
use Illuminate\Http\Request;

class BulanKasController extends Controller
{
    public function index()
    {
        $bulankas = BulanKas::latest()->get();
        return view('bulankas.index', compact('bulankas'));
    }

    public function create()
    {
        return view('bulankas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bulan'         => 'required|string|max:50',
            'jumlah_target' => 'required|integer|min:0',
        ]);

        BulanKas::create($validated);

        return redirect()
            ->route('bulankas.index')
            ->with('success', 'Data bulan kas berhasil ditambahkan.');
    }

    public function edit(BulanKas $bulankas)
    {
        return view('bulankas.edit', compact('bulankas'));
    }

    public function update(Request $request, BulanKas $bulankas)
    {
        $validated = $request->validate([
            'bulan'         => 'required|string|max:50',
            'jumlah_target' => 'required|integer|min:0',
        ]);

        $bulankas->update($validated);

        return redirect()
            ->route('bulankas.index')
            ->with('success', 'Data bulan kas berhasil diperbarui.');
    }

    public function show(BulanKas $bulankas)
    {
        return view('bulankas.show', compact('bulankas'));
    }

    public function destroy(BulanKas $bulankas)
    {
        $bulankas->delete();

        return redirect()
            ->route('bulankas.index')
            ->with('success', 'Data bulan kas berhasil dihapus.');
    }
}
