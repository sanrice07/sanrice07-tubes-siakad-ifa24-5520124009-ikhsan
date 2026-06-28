@extends('layouts.app')
@section('title', 'KRS Saya')
@section('content')
<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-primary text-white"><h5>Ambil Mata Kuliah</h5></div>
            <div class="card-body">
                <form action="{{ route('mahasiswa.krs.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Pilih Mata Kuliah</label>
                        <select name="kode_matakuliah" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach($matakuliah as $mk)
                                <option value="{{ $mk->kode_matakuliah }}">
                                    {{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary w-100">Ambil Mata Kuliah</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><h5>KRS Saya</h5></div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr><th>No</th><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($krs as $i => $k)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $k->kode_matakuliah }}</td>
                            <td>{{ $k->matakuliah->nama_matakuliah }}</td>
                            <td>{{ $k->matakuliah->sks }}</td>
                            <td>
                                <form action="{{ route('mahasiswa.krs.destroy', $k->id) }}" method="POST"
                                      onsubmit="return confirm('Drop mata kuliah ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Drop</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">Belum ada KRS</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection