@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h3>➕ Tambah Menu Baru</h3>
        </div>
        <div class="card-body">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('menus.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">Nama Menu <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="nama_menu" 
                           class="form-control @error('nama_menu') is-invalid @enderror" 
                           value="{{ old('nama_menu') }}"
                           placeholder="Betutu"
                           required>
                    @error('nama_menu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori Menu <span class="text-danger">*</span></label>
                        <select name="kategori_menu_id" class="form-select @error('kategori_menu_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_menu_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_menu_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Chef</label>
                        <select name="chef_id" class="form-select @error('chef_id') is-invalid @enderror">
                            <option value="">-- Pilih Chef (Opsional) --</option>
                            @foreach($chefs as $chef)
                                <option value="{{ $chef->id }}" {{ old('chef_id') == $chef->id ? 'selected' : '' }}>
                                    {{ $chef->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('chef_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" 
                               name="harga" 
                               class="form-control @error('harga') is-invalid @enderror" 
                               value="{{ old('harga') }}"
                               placeholder="45000"
                               min="0"
                               required>
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Waktu Masak (menit)</label>
                        <input type="number" 
                               name="waktu_masak" 
                               class="form-control @error('waktu_masak') is-invalid @enderror" 
                               value="{{ old('waktu_masak') }}"
                               placeholder="15"
                               min="0">
                        @error('waktu_masak')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tingkat Pedas</label>
                    <input type="text" 
                           name="tingkat_pedas" 
                           class="form-control @error('tingkat_pedas') is-invalid @enderror" 
                           value="{{ old('tingkat_pedas') }}"
                           placeholder="Pedas Sedang">
                    @error('tingkat_pedas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Menu</label>
                    <textarea name="deskripsi" 
                              class="form-control @error('deskripsi') is-invalid @enderror" 
                              rows="4"
                              placeholder="Jelaskan detail menu, bahan, dan cara penyajian...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 form-check form-switch">
                    <input type="checkbox" 
                           name="tersedia" 
                           class="form-check-input" 
                           id="tersedia" 
                           value="1"
                           {{ old('tersedia', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="tersedia">Menu Tersedia</label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger">💾 Simpan Menu</button>
                    <a href="{{ route('menus.index') }}" class="btn btn-secondary">← Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection