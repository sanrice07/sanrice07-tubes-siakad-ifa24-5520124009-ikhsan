@extends('layouts.app')
@section('title', 'Tambah KRS')
@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header"><h5>Tambah KRS Mahasiswa</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.krs.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Mahasiswa</label>
                <select name="npm" class="form-select @error('npm') is-invalid @enderror" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    @foreach($mahasiswa as $m)
                        <option value="{{ $m->npm }}" {{ old('npm') == $m->npm ? 'selected' : '' }}>
                            {{ $m->npm }} - {{ $m->nama }}
                        </option>
                    @endforeach
                </select>
                @error('npm') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label>Mata Kuliah</label>
                <select name="kode_matakuliah" class="form-select @error('kode_matakuliah') is-invalid @enderror" required>
                    <option value="">-- Pilih Mata Kuliah --</option>
                    @foreach($matakuliah as $mk)
                        <option value="{{ $mk->kode_matakuliah }}" {{ old('kode_matakuliah') == $mk->kode_matakuliah ? 'selected' : '' }}>
                            {{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)
                        </option>
                    @endforeach
                </select>
                @error('kode_matakuliah') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <a href="{{ route('admin.krs.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection