@extends('layouts.app')
@section('title', 'Data Jadwal')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Data Jadwal</h5>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary btn-sm">+ Tambah Jadwal</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr><th>No</th><th>Mata Kuliah</th><th>Dosen</th><th>Kelas</th><th>Hari</th><th>Jam</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($jadwal as $i => $j)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $j->matakuliah->nama_matakuliah }}</td>
                    <td>{{ $j->dosen->nama }}</td>
                    <td>{{ $j->kelas }}</td>
                    <td>{{ $j->hari }}</td>
                    <td>{{ $j->jam }}</td>
                    <td>
                        <a href="{{ route('admin.jadwal.edit', $j->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.jadwal.destroy', $j->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin?')">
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