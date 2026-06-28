@extends('layouts.app')
@section('title', 'Edit Mahasiswa')
@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header"><h5>Edit Mahasiswa</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.mahasiswa.update', $mahasiswa->npm) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label>NPM</label>
                <input type="text" class="form-control" value="{{ $mahasiswa->npm }}" disabled>
            </div>
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $mahasiswa->nama) }}" maxlength="50" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection