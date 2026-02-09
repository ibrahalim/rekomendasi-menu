@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Menu</h2>

    <form method="POST" action="{{ route('menu.update', $menu->id) }}">
        @csrf
        @method('PUT')

        <div style="margin-bottom:15px">
            <label>Nama Menu</label>
            <input 
                type="text" 
                name="nama_menu" 
                value="{{ old('nama_menu', $menu->nama_menu) }}" 
                required
            >
        </div>

        <div style="margin-bottom:15px">
            <label>Kategori</label>
            <select name="kategori" required>
                <option value="daging" {{ $menu->kategori == 'daging' ? 'selected' : '' }}>
                    Daging
                </option>
                <option value="jeroan" {{ $menu->kategori == 'jeroan' ? 'selected' : '' }}>
                    Jeroan
                </option>
            </select>
        </div>

        <div style="margin-bottom:15px">
            <label>Harga</label>
            <input 
                type="number" 
                name="harga" 
                value="{{ old('harga', $menu->harga) }}" 
                required
            >
        </div>

        <div style="margin-bottom:15px">
            <label>Status</label>
            <select name="status">
                <option value="tersedia" {{ $menu->status == 'tersedia' ? 'selected' : '' }}>
                    Tersedia
                </option>
                <option value="tidak" {{ $menu->status == 'tidak' ? 'selected' : '' }}>
                    Tidak Tersedia
                </option>
            </select>
        </div>

        <button type="submit">Update</button>
        <a href="{{ route('menu.index') }}" style="margin-left:10px">Batal</a>
    </form>
</div>
@endsection
