@extends('layouts.app')
@section('title', 'Data Dosen')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Data Dosen</h5>
        <a href="{{ route('admin.dosen.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Dosen
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr><th>No</th><th>NIDN</th><th>Nama</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($dosen as $i => $d)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $d->nidn }}</td>
                    <td>{{ $d->nama }}</td>
                    <td>
                        <a href="{{ route('admin.dosen.edit', $d->nidn) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.dosen.destroy', $d->nidn) }}" method="POST" class="d-inline"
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