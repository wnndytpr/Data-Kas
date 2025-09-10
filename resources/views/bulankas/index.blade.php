@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Daftar Bulan Kas</h2>
    <a href="{{ route('bulankas.create') }}" class="btn btn-primary">+ Tambah Data</a>
</div>

<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Bulan</th>
            <th>Jumlah Target</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($bulankas as $bulan)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $bulan->bulan }}</td>
            <td>{{ $bulan->jumlah_target }}</td>
            <td>
                <a href="{{ route('bulankas.show', $bulan->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('bulankas.edit', $bulan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('bulankas.destroy', $bulan->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Yakin hapus data?')" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center">Belum ada data bulan kas</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
