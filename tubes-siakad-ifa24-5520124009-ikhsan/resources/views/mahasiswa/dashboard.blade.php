@extends('layouts.app')
@section('title', 'Dashboard Mahasiswa')
@section('content')
<div class="row g-3">
    <!-- Info Mahasiswa -->
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #1e3a5f, #2e5a8e);">
            <div class="card-body text-white p-4">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-white d-flex align-items-center justify-content-center me-3"
                         style="width:60px; height:60px;">
                        <i class="fas fa-user-graduate fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h4 class="mb-0">{{ auth()->user()->name }}</h4>
                        <p class="mb-0 opacity-75">NPM: {{ auth()->user()->npm }} &nbsp;|&nbsp; Mahasiswa</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="col-md-4">
        <div class="card bg-success text-white text-center">
            <div class="card-body">
                <i class="fas fa-book-open fa-2x mb-2"></i>
                <h3>{{ $krs->count() }}</h3>
                <p class="mb-0">Mata Kuliah Diambil</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white text-center">
            <div class="card-body">
                <i class="fas fa-star fa-2x mb-2"></i>
                <h3>{{ $krs->sum(fn($k) => $k->matakuliah->sks) }}</h3>
                <p class="mb-0">Total SKS</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-white text-center">
            <div class="card-body">
                <i class="fas fa-calendar-check fa-2x mb-2"></i>
                <h3>{{ now()->format('Y') }}</h3>
                <p class="mb-0">Tahun Akademik</p>
            </div>
        </div>
    </div>

    <!-- Tabel KRS Singkat -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">KRS Saya Saat Ini</h5>
                <a href="{{ route('mahasiswa.krs.index') }}" class="btn btn-primary btn-sm">Kelola KRS</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr><th>No</th><th>Kode</th><th>Mata Kuliah</th><th>SKS</th></tr>
                    </thead>
                    <tbody>
                        @forelse($krs as $i => $k)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $k->kode_matakuliah }}</td>
                            <td>{{ $k->matakuliah->nama_matakuliah }}</td>
                            <td>{{ $k->matakuliah->sks }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada mata kuliah yang diambil.
                                <a href="{{ route('mahasiswa.krs.index') }}">Ambil sekarang</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection