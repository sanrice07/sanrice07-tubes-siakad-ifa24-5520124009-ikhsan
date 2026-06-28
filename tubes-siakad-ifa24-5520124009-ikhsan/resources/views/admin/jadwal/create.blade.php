@extends('layouts.app')
@section('title', 'Tambah Jadwal')
@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header"><h5>Tambah Jadwal</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.jadwal.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Mata Kuliah</label>
                <select name="kode_matakuliah" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    @foreach($matakuliah as $mk)
                        <option value="{{ $mk->kode_matakuliah }}">{{ $mk->nama_matakuliah }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Dosen</label>
                <select name="nidn" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    @foreach($dosen as $d)
                        <option value="{{ $d->nidn }}">{{ $d->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Kelas</label>
                <input type="text" name="kelas" class="form-control" maxlength="1" required>
            </div>
            <div class="mb-3">
                <label>Hari</label>
                <select name="hari" class="form-select" required>
                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat'] as $h)
                        <option>{{ $h }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Jam</label>
                <input type="time" name="jam" class="form-control" required>
            </div>
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">Batal</a>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection