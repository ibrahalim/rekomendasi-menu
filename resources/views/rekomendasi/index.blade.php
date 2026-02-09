@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Daftar Rekomendasi</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Menu Direkomendasikan</th>
                <th>Jumlah Rekomendasi</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekomendasis as $key => $rekom)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $rekom->nama_pelanggan }}</td>
                <td>{{ $rekom->menu->nama_menu }}</td>
                <td>{{ $rekom->jumlah }}</td>
                <td>{{ $rekom->created_at->format('d-m-Y') }}</td>
                <td>
                    <a href="{{ route('rekomendasi.histori', $rekom->id) }}" class="btn btn-info btn-sm">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
