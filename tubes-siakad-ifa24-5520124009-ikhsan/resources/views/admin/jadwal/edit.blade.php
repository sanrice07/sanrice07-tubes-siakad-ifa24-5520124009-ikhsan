@extends('layouts.app')
@section('title', 'Edit Jadwal')
@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header"><h5>Edit Jadwal</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Mata Kuliah</label>
                <select name="kode_matakuliah" class="form-select" required>
                    <option value="">-- Pilih Mata Kuliah --</option>
                    @foreach($matakuliah as $mk)
                        <option value="{{ $mk->kode_matakuliah }}"
                            {{ $jadwal->kode_matakuliah == $mk->kode_matakuliah ? 'selected' : '' }}>
                            {{ $mk->nama_matakuliah }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Dosen</label>
                <select name="nidn" class="form-select" required>
                    <option value="">-- Pilih Dosen --</option>
                    @foreach($dosen as $d)
                        <option value="{{ $d->nidn }}"
                            {{ $jadwal->nidn == $d->nidn ? 'selected' : '' }}>
                            {{ $d->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <input type="text" name="kelas" class="form-control"
                       value="{{ $jadwal->kelas }}" maxlength="1" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Hari</label>
                <select name="hari" class="form-select" required>
                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat'] as $h)
                        <option {{ $jadwal->hari == $h ? 'selected' : '' }}>{{ $h }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jam</label>
                <input type="time" name="jam" class="form-control"
                       value="{{ $jadwal->jam }}" required>
            </div>

            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection