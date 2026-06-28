@extends('layouts.app')
@section('title', 'Data Mata Kuliah')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Data Mata Kuliah</h5>
        <a href="{{ route('admin.matakuliah.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Mata Kuliah
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr><th>No</th><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($matakuliah as $i => $mk)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $mk->kode_matakuliah }}</td>
                    <td>{{ $mk->nama_matakuliah }}</td>
                    <td>{{ $mk->sks }}</td>
                    <td>
                        <a href="{{ route('admin.matakuliah.edit', $mk->kode_matakuliah) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.matakuliah.destroy', $mk->kode_matakuliah) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection