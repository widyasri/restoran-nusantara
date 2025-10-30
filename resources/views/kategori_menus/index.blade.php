@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Daftar Kategori Menu</h1>

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form pencarian --}}
    <form action="{{ route('kategori-menus.index') }}" method="GET" class="mb-3 d-flex">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari kategori..." class="form-control me-2">
        <button class="btn btn-primary">Cari</button>
    </form>

    <a href="{{ route('kategori-menus.create') }}" class="btn btn-success mb-3">+ Tambah Kategori</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kategoris as $kategori)
                <tr>
                    <td>{{ $kategori->nama_kategori }}</td>
                    <td>
                        <a href="{{ route('kategori-menus.edit', $kategori) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('kategori-menus.destroy', $kategori) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus kategori ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="2" class="text-center">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $kategoris->links() }}
</div>
@endsection
