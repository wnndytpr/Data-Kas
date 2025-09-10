@extends('layouts.app')

@section('content')
<h2>Detail Data Bulan Kas</h2>

<div class="card">
    <div class="card-body">
        <p><strong>Nama Bulan:</strong> {{ $bulankas->bulan }}</p>
        <p><strong>Nominal Wajib:</strong> Rp {{ number_format($bulankas->jumlah_target, 0, ',', '.') }}</p>
    </div>
</div>

<a href="{{ route('bulankas.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
