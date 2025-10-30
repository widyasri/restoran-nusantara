@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>📖 Daftar Menu Restoran</h1>
        <a href="{{ route('menus.create') }}" class="btn btn-primary">
            ➕ Tambah Menu Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <!-- Form Pencarian -->
            <form action="{{ route('menus.index') }}" method="GET" class="row g-3 mb-4">
                <div class="col-md-5">
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           placeholder="Cari nama menu atau deskripsi..."
                           value="{{ $search ?? '' }}">
                </div>
                <div class="col-md-4">
                    <select name="kategori" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ $kategori == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100" type="submit">🔍 Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="3%">No</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Chef</th>
                            <th>Harga</th>
                            <th>Waktu Masak</th>
                            <th>Tingkat Pedas</th>
                            <th>Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $index => $menu)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $menu->nama_menu }}</strong></td>
                            <td>{{ $menu->kategoriMenu->nama_kategori ?? '-' }}</td>
                            <td>{{ $menu->chef->nama ?? '-' }}</td>
                            <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                            <td>{{ $menu->waktu_masak ? $menu->waktu_masak . ' menit' : '-' }}</td>
                            <td>{{ $menu->tingkat_pedas ?? '-' }}</td>
                            <td>
                                @if($menu->tersedia)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('menus.show', $menu) }}" class="btn btn-sm btn-info">Lihat</a>
                                <a href="{{ route('menus.edit', $menu) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('menus.destroy', $menu) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin hapus menu ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                🍽️ Tidak ada menu ditemukan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="text-muted mt-3">
                Menampilkan {{ $menus->count() }} menu
            </p>
        </div>
    </div>
</div>
@endsection