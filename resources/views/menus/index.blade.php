@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Koleksi Tas</h2>
    <a href="{{ route('menus.create') }}" class="btn btn-dark-elegant">+ Tambah Koleksi Tas</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-4">
    @foreach($menus as $menu)
    <div class="col-md-4">
        <div class="card card-product p-3">
            @if($menu->foto)
                <img src="{{ asset('storage/'.$menu->foto) }}" class="product-img" alt="">
            @else
                <img src="https://via.placeholder.com/200x200?text=Tidak+Ada+Foto" class="product-img" alt="">
            @endif

            <h5 class="text-center mt-2">{{ $menu->nama_menu }}</h5>

            <p class="price text-center">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>

            <div class="d-flex justify-content-center gap-2 mt-2">
                <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-warning btn-round px-3">Edit</a>

                <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-round px-3">Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection
