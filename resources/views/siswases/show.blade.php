@extends('layouts.app')

@section('content')
<h2>Detail Siswa</h2>

<div class="card">
    <div class="card-body">
        <p><strong>Nama:</strong> {{ $siswa->nama }}</p>
        <p><strong>NIS:</strong> {{ $siswa->nis }}</p>
        <p><strong>Jenis Kelamin:</strong> {{ $siswa->jenis_kelamin }}</p>
        <p><strong>Alamat:</strong> {{ $siswa->alamat }}</p>
    </div>
</div>

<a href="{{ route('siswas.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
