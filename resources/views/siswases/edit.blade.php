@extends('layouts.app')

@section('content')
<h2>Edit Siswa</h2>

<form action="{{ route('siswas.update', $siswa->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" value="{{ $siswa->nama }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">NIS</label>
        <input type="text" name="nis" value="{{ $siswa->nis }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-control" required>
            <option value="L" @if($siswa->jenis_kelamin == 'L') selected @endif>Laki-laki</option>
            <option value="P" @if($siswa->jenis_kelamin == 'P') selected @endif>Perempuan</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" required>{{ $siswa->alamat }}</textarea>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('siswas.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
