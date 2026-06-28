<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #1e3a5f; }
        .sidebar a { color: #cdd9e5; text-decoration: none; padding: 10px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #2e5a8e; color: white; }
        .sidebar .brand { color: white; font-size: 1.2rem; font-weight: bold; padding: 20px; border-bottom: 1px solid #2e5a8e; }
        .main-content { padding: 20px; }
        .navbar-top { background: white; border-bottom: 1px solid #dee2e6; padding: 10px 20px; }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <div class="brand"><i class="fas fa-university me-2"></i>SIAKAD</div>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home me-2"></i>Dashboard</a>
                <a href="{{ route('admin.dosen.index') }}"><i class="fas fa-chalkboard-teacher me-2"></i>Dosen</a>
                <a href="{{ route('admin.mahasiswa.index') }}"><i class="fas fa-user-graduate me-2"></i>Mahasiswa</a>
                <a href="{{ route('admin.matakuliah.index') }}"><i class="fas fa-book me-2"></i>Mata Kuliah</a>
                <a href="{{ route('admin.jadwal.index') }}"><i class="fas fa-calendar me-2"></i>Jadwal</a>
                <a href="{{ route('admin.krs.index') }}"><i class="fas fa-list me-2"></i>KRS</a>
            @else
                <a href="{{ route('mahasiswa.dashboard') }}"><i class="fas fa-home me-2"></i>Dashboard</a>
                <a href="{{ route('mahasiswa.jadwal.index') }}"><i class="fas fa-calendar me-2"></i>Jadwal</a>
                <a href="{{ route('mahasiswa.krs.index') }}"><i class="fas fa-list me-2"></i>KRS Saya</a>
            @endif
        </div>

        <!-- Main -->
        <div class="col-md-10">
            <div class="navbar-top d-flex justify-content-between align-items-center">
                <h5 class="mb-0">@yield('title')</h5>
                <div>
                    <span class="me-3"><i class="fas fa-user me-1"></i>{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-danger"><i class="fas fa-sign-out-alt me-1"></i>Logout</button>
                    </form>
                </div>
            </div>
            <div class="main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>