@extends('layouts.app')

@section('content')

<div class="card p-4 shadow-sm">
    <h3 class="mb-3">Tambah Koleksi Tas</h3>

    <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Koleksi Tas</label>
            <input type="text" name="nama_menu" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Foto</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button class="btn btn-dark-elegant">Simpan</button>
        <a href="{{ route('menus.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

@endsection
