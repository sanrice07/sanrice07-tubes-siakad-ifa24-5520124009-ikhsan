@extends('layouts.app')
@section('title', 'Tambah Mahasiswa')
@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header"><h5>Tambah Mahasiswa</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.mahasiswa.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>NPM</label>
                <input type="text" name="npm" class="form-control @error('npm') is-invalid @enderror"
                       value="{{ old('npm') }}" maxlength="10" required>
                @error('npm') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama') }}" maxlength="50" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection