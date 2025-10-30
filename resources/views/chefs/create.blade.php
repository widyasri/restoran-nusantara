@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Tambah Chef</h3>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('chefs.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="nama" class="form-label">
                                Nama Chef <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="nama" 
                                   id="nama"
                                   class="form-control @error('nama') is-invalid @enderror" 
                                   value="{{ old('nama') }}"
                                   placeholder="Contoh: Pak Made"
                                   required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="spesialisasi" class="form-label">Spesialisasi</label>
                            <input type="text" 
                                   name="spesialisasi" 
                                   id="spesialisasi"
                                   class="form-control @error('spesialisasi') is-invalid @enderror" 
                                   value="{{ old('spesialisasi') }}"
                                   placeholder="Contoh: Masakan Bali">
                            @error('spesialisasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="pengalaman" class="form-label">Pengalaman (tahun)</label>
                            <input type="number" 
                                   name="pengalaman" 
                                   id="pengalaman"
                                   class="form-control @error('pengalaman') is-invalid @enderror" 
                                   value="{{ old('pengalaman') }}"
                                   placeholder="Contoh: 20"
                                   min="0">
                            @error('pengalaman')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('chefs.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection