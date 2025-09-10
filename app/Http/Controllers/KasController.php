<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class KasController extends Controller
{
    public function index()
    {
        // Ambil data kas + relasi siswa
        $kas = Kas::with('siswa')->latest()->get();
        return view('kas.index', compact('kas'));
    }

    public function create()
    {
        // Ambil semua siswa buat dropdown
        $siswas = Siswa::all();
        return view('kas.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id'   => 'required|exists:siswa,id',
            'tanggal'    => 'required|date',
            'jumlah'     => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Kas::create($validated);

        return redirect()
            ->route('kas.index')
            ->with('success', 'Pembayaran kas berhasil ditambahkan.');
    }

    public function edit(Kas $kas)
    {
        $siswas = Siswa::all();
        return view('kas.edit', compact('kas', 'siswas'));
    }

    public function update(Request $request, Kas $kas)
    {
        $validated = $request->validate([
            'siswa_id'   => 'required|exists:siswa,id',
            'tanggal'    => 'required|date',
            'jumlah'     => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $kas->update($validated);

        return redirect()
            ->route('kas.index')
            ->with('success', 'Pembayaran kas berhasil diperbarui.');
    }

    public function show(Kas $kas)
    {
        return view('kas.show', compact('kas'));
    }

    public function destroy(Kas $kas)
    {
        $kas->delete();

        return redirect()
            ->route('kas.index')
            ->with('success', 'Pembayaran kas berhasil dihapus.');
    }
}
