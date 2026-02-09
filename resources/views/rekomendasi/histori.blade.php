@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Histori Rekomendasi</h1>

    <form method="GET" class="mb-3">
        <div class="row g-2">
            <div class="col-md-3">
                <input type="date" name="start" class="form-control" value="{{ request('start') }}">
            </div>
            <div class="col-md-3">
                <input type="date" name="end" class="form-control" value="{{ request('end') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary">Filter</button>
            </div>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Menu</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($histori as $key => $item)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $item->nama_pelanggan }}</td>
                <td>{{ $item->menu->nama_menu }}</td>
                <td>{{ $item->jumlah }}</td>
                <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
