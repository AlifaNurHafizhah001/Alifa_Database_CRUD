@extends('layouts.app')

@section('content')

<div class="card p-4 shadow-sm">

    <h3 class="mb-3">Edit Koleksi Tas</h3>

    <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Koleksi Tas</label>
            <input type="text" name="nama_menu" class="form-control" value="{{ $menu->nama_menu }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ $menu->harga }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Saat Ini:</label><br>
            @if($menu->foto)
                <img src="{{ asset('storage/'.$menu->foto) }}" width="120" class="rounded mb-2">
            @endif
            <input type="file" name="foto" class="form-control">
        </div>

        <button class="btn btn-dark-elegant">Update</button>
        <a href="{{ route('menus.index') }}" class="btn btn-secondary">Kembali</a>
    </form>

</div>

@endsection
