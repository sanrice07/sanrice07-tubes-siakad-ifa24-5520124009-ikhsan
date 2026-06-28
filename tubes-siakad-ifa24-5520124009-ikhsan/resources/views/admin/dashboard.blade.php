@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="row g-3">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <i class="fas fa-chalkboard-teacher fa-2x mb-2"></i>
                <h3>{{ $totalDosen }}</h3>
                <p class="mb-0">Total Dosen</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <i class="fas fa-user-graduate fa-2x mb-2"></i>
                <h3>{{ $totalMahasiswa }}</h3>
                <p class="mb-0">Total Mahasiswa</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <i class="fas fa-book fa-2x mb-2"></i>
                <h3>{{ $totalMatakuliah }}</h3>
                <p class="mb-0">Mata Kuliah</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <i class="fas fa-calendar fa-2x mb-2"></i>
                <h3>{{ $totalJadwal }}</h3>
                <p class="mb-0">Total Jadwal</p>
            </div>
        </div>
    </div>
</div>
@endsection