<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Mahasiswa;

Route::get('/', function () {
    return redirect()->route('login');
});

// Setelah login, arahkan berdasarkan role
Route::middleware('auth')->get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('mahasiswa.dashboard');
})->name('dashboard');

// ===================== ADMIN ROUTES =====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        $totalDosen = \App\Models\Dosen::count();
        $totalMahasiswa = \App\Models\Mahasiswa::count();
        $totalMatakuliah = \App\Models\Matakuliah::count();
        $totalJadwal = \App\Models\Jadwal::count();
        return view('admin.dashboard', compact('totalDosen','totalMahasiswa','totalMatakuliah','totalJadwal'));
    })->name('dashboard');

    Route::resource('dosen', Admin\DosenController::class);
    Route::resource('mahasiswa', Admin\MahasiswaController::class);
    Route::resource('matakuliah', Admin\MatakuliahController::class);
    Route::resource('jadwal', Admin\JadwalController::class);
    Route::resource('krs', Admin\KrsController::class);
});

// ===================== MAHASISWA ROUTES =====================
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {

    Route::get('/dashboard', function () {
        $npm = auth()->user()->npm;
        $krs = \App\Models\Krs::with('matakuliah')->where('npm', $npm)->get();
        return view('mahasiswa.dashboard', compact('krs'));
    })->name('dashboard');

    Route::get('/jadwal', [Mahasiswa\JadwalController::class, 'index'])->name('jadwal.index');
    Route::resource('krs', Mahasiswa\KrsController::class)->only(['index','store','destroy']);
});

require __DIR__.'/auth.php';