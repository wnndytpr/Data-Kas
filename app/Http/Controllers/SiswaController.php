<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::latest()->get();
        return view('siswases.index', compact('siswas'));
    }

    public function create()
    {
        return view('siswases.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'          => 'required|string|max:255',
            'nis'           => 'required|string|max:50|unique:siswa,nis',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'nullable|string',
        ]);

        Siswa::create($validated);

        return redirect()
            ->route('siswas.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        return view('siswases.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nama'          => 'required|string|max:255',
            'nis'           => 'required|string|max:50|unique:siswa,nis,' . $siswa->id,
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'nullable|string',
        ]);

        $siswa->update($validated);

        return redirect()
            ->route('siswas.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()
            ->route('siswas.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    public function show(Siswa $siswa)
    {
        return view('siswases.show', compact('siswa'));
    }
}