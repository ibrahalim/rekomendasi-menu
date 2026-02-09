@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Transaksi</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Menu</th>
                <th>Kategori</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $t->tanggal }}</td>
                    <td>{{ $t->menu }}</td>
                    <td>{{ ucfirst($t->kategori) }}</td>
                    <td>{{ $t->jumlah }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
