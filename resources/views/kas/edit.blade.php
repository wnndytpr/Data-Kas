@extends('layouts.app')

@section('content')
<h2>Edit Data Kas</h2>

<form action="{{ route('kas.update', $kas->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama Siswa</label>
        <select name="siswa_id" class="form-control" required>
            @foreach($siswas as $siswa)
            <option value="{{ $siswa->id }}" @if($kas->siswa_id == $siswa->id) selected @endif>
                {{ $siswa->nama }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Tanggal Bayar</label>
        <input type="date" name="tanggal" value="{{ $kas->tanggal }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" value="{{ $kas->jumlah }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" value="{{ $kas->keterangan }}" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('kas.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
