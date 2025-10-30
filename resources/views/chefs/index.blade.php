@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Daftar Chef</h1>
        <a href="{{ route('chefs.create') }}" class="btn btn-primary">
            Tambah Chef
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <!-- Form Pencarian -->
            <form action="{{ route('chefs.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           placeholder="Cari nama atau spesialisasi..."
                           value="{{ $search ?? '' }}">
                    <button class="btn btn-primary" type="submit">Cari</button>
                    @if($search)
                        <a href="{{ route('chefs.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Chef</th>
                            <th>Spesialisasi</th>
                            <th>Pengalaman</th>
                            <th width="25%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($chefs as $index => $chef)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $chef->nama }}</td>
                            <td>{{ $chef->spesialisasi ?? '-' }}</td>
                            <td>{{ $chef->pengalaman ? $chef->pengalaman . ' tahun' : '-' }}</td>
                            <td>
                                <a href="{{ route('chefs.show', $chef) }}" class="btn btn-sm btn-info">
                                    Lihat
                                </a>
                                <a href="{{ route('chefs.edit', $chef) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                                <form action="{{ route('chefs.destroy', $chef) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus chef ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                @if($search)
                                    Tidak ada chef ditemukan dengan kata kunci "{{ $search }}"
                                @else
                                    Belum ada data chef
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection