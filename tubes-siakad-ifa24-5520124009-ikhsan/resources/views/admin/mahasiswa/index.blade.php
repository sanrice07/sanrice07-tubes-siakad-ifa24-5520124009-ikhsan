@extends('layouts.app')
@section('title', 'Data Mahasiswa')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Data Mahasiswa</h5>
        <a href="{{ route('admin.mahasiswa.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Mahasiswa
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr><th>No</th><th>NPM</th><th>Nama</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($mahasiswa as $i => $m)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $m->npm }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>
                        <a href="{{ route('admin.mahasiswa.edit', $m->npm) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.mahasiswa.destroy', $m->npm) }}" method="POST" class="d-inline"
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