@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Menu</h2>

    <a href="{{ route('menu.create') }}" class="btn">+ Tambah Menu</a>

    <table class="table">
        <thead>
            <tr>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $menu)
            <tr>
                <td>{{ $menu->nama_menu }}</td>
                <td>
                    <span class="badge {{ $menu->kategori == 'daging' ? 'red' : 'orange' }}">
                        {{ ucfirst($menu->kategori) }}
                    </span>
                </td>
                <td>Rp {{ number_format($menu->harga) }}</td>
                <td>{{ ucfirst($menu->status) }}</td>
                <td>
                    <a href="{{ route('menu.edit', $menu->id) }}">Edit</a>
                    <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Hapus menu?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
