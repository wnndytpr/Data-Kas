@extends('layouts.app')

@section('content')
<h2>Detail Data Kas</h2>

<div class="card">
    <div class="card-body">
        <p><strong>Nama Siswa:</strong> {{ $kas->siswa->nama }}</p>
        <p><strong>Tanggal Bayar:</strong> {{ $kas->tanggal }}</p>
        <p><strong>Jumlah:</strong> Rp {{ number_format($kas->jumlah, 0, ',', '.') }}</p>
        <p><strong>Keterangan:</strong> {{ $kas->keterangan ?? '-' }}</p>
    </div>
</div>

<a href="{{ route('kas.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
