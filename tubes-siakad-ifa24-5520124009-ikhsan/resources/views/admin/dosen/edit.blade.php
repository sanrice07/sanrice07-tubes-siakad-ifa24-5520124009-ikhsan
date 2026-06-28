@extends('layouts.app')
@section('title', 'Edit Dosen')
@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header"><h5>Edit Dosen</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.dosen.update', $dosen->nidn) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label>NIDN</label>
                <input type="text" class="form-control" value="{{ $dosen->nidn }}" disabled>
            </div>
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $dosen->nama) }}" maxlength="50" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <a href="{{ route('admin.dosen.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection