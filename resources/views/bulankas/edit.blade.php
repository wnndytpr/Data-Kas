@extends('layouts.app')

@section('content')
<h2>Edit Data Bulan Kas</h2>

<form action="{{ route('bulankas.update', $bulankas->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Bulan</label>
        <input type="text" name="bulan" value="{{ old('bulan', $bulankas->bulan) }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nominal Wajib</label>
        <input type="number" name="jumlah_target" value="{{ old('jumlah_target', $bulankas->jumlah_target) }}" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('bulankas.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
