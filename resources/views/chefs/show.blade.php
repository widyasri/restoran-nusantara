@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Detail Chef</h3>
                    <div>
                        <a href="{{ route('chefs.edit', $chef) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('chefs.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">ID</th>
                            <td>{{ $chef->id }}</td>
                        </tr>
                        <tr>
                            <th>Nama Chef</th>
                            <td><strong>{{ $chef->nama }}</strong></td>
                        </tr>
                        <tr>
                            <th>Spesialisasi</th>
                            <td>{{ $chef->spesialisasi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Pengalaman</th>
                            <td>{{ $chef->pengalaman ? $chef->pengalaman . ' tahun' : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Dibuat</th>
                            <td>{{ $chef->created_at->format('d F Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Diupdate</th>
                            <td>{{ $chef->updated_at->format('d F Y, H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection