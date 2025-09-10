@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Data Kas</h2>
    <a href="{{ route('kas.create') }}" class="btn btn-primary">+ Tambah Kas</a>
</div>

<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Tanggal Bayar</th>
            <th>Jumlah</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($kas as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->siswa->nama }}</td>
            <td>{{ $item->tanggal }}</td>
            <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
            <td>
                <a href="{{ route('kas.show', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('kas.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('kas.destroy', $item->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Yakin hapus data?')" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center">Belum ada data kas</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
