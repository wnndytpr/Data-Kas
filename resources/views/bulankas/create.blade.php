@extends('layouts.app')

@section('content')
<h2>Tambah Data Bulan Kas</h2>

<form action="{{ route('bulankas.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="bulan" class="form-label">Nama Bulan</label>
        <input type="text" name="bulan" id="bulan" class="form-control">
    </div>

    <div class="mb-3">
        <label for="jumlah_target" class="form-label">Nominal Wajib</label>
        <input type="number" name="jumlah_target" id="jumlah_target" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('bulankas.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
