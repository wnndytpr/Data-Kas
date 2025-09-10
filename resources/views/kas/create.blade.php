@extends('layouts.app')

@section('content')
<h2>Tambah Data Kas</h2>

<form action="{{ route('kas.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nama Siswa</label>
        <select name="siswa_id" class="form-control" required>
            <option value="">-- Pilih Siswa --</option>
            @foreach($siswas as $siswa)
            <option value="{{ $siswa->id }}">{{ $siswa->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Tanggal Bayar</label>
        <input type="date" name="tanggal" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('kas.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
