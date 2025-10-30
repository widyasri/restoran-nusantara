@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Kategori Menu</h1>

    <form action="{{ route('kategori-menus.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_kategori" class="form-label">Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" required>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('kategori-menus.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
