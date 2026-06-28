@extends('layouts.app')
@section('title', 'Data KRS')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Data KRS Semua Mahasiswa</h5>
        <a href="{{ route('admin.krs.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah KRS
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>NPM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Kode MK</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($krs as $i => $k)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $k->npm }}</td>
                    <td>{{ $k->mahasiswa->nama }}</td>
                    <td>{{ $k->kode_matakuliah }}</td>
                    <td>{{ $k->matakuliah->nama_matakuliah }}</td>
                    <td>{{ $k->matakuliah->sks }}</td>
                    <td>
                        <form action="{{ route('admin.krs.destroy', $k->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus KRS ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada data KRS</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection