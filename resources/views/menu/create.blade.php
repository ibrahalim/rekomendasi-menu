@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Menu</h2>

    <form method="POST" action="{{ route('menu.store') }}">
        @csrf

        <label>Nama Menu</label>
        <input type="text" name="nama_menu">

        <label>Kategori</label>
        <select name="kategori">
            <option value="daging">Daging</option>
            <option value="jeroan">Jeroan</option>
        </select>

        <label>Harga</label>
        <input type="number" name="harga">

        <button>Simpan</button>
    </form>
</div>
@endsection
