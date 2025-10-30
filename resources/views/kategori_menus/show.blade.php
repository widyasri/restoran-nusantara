@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Detail Kategori Menu</h3>
                    <div>
                        <a href="{{ route('kategori-menus.edit', $kategoriMenu) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('kategori-menus.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">ID</th>
                            <td>{{ $kategoriMenu->id }}</td>
                        </tr>
                        <tr>
                            <th>Nama Kategori</th>
                            <td><strong>{{ $kategoriMenu->nama_kategori }}</strong></td>
                        </tr>
                        <tr>
                            <th>Tanggal Dibuat</th>
                            <td>{{ $kategoriMenu->created_at->format('d F Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Diupdate</th>
                            <td>{{ $kategoriMenu->updated_at->format('d F Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah Menu</th>
                            <td>{{ $kategoriMenu->menus->count() }} menu</td>
                        </tr>
                    </table>

                    @if($kategoriMenu->menus->count() > 0)
                    <h5 class="mt-4">Daftar Menu dalam Kategori Ini:</h5>
                    <ul class="list-group">
                        @foreach($kategoriMenu->menus as $menu)
                        <li class="list-group-item">{{ $menu->nama_menu }}</li>
                        @endforeach
                    </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection