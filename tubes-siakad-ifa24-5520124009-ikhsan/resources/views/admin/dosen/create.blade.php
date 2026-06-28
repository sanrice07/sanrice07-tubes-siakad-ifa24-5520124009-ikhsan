@extends('layouts.app')
@section('title', 'Tambah Dosen')
@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header"><h5>Tambah Dosen</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.dosen.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>NIDN</label>
                <input type="text" name="nidn" class="form-control @error('nidn') is-invalid @enderror"
                       value="{{ old('nidn') }}" maxlength="10" required>
                @error('nidn') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama') }}" maxlength="50" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <a href="{{ route('admin.dosen.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection