<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class KrsController extends Controller
{
    public function index() {
        $krs = Krs::with(['mahasiswa', 'matakuliah'])->get();
        return view('admin.krs.index', compact('krs'));
    }

    public function create() {
        $mahasiswa = Mahasiswa::all();
        $matakuliah = Matakuliah::all();
        return view('admin.krs.create', compact('mahasiswa', 'matakuliah'));
    }

    public function store(Request $request) {
        $request->validate([
            'npm'             => 'required|exists:mahasiswa,npm',
            'kode_matakuliah' => 'required|exists:matakuliah,kode_matakuliah',
        ]);

        // Cek sudah ada atau belum
        $exists = Krs::where('npm', $request->npm)
                     ->where('kode_matakuliah', $request->kode_matakuliah)
                     ->exists();

        if ($exists) {
            return back()->with('error', 'Mahasiswa ini sudah mengambil mata kuliah tersebut!');
        }

        Krs::create($request->only('npm', 'kode_matakuliah'));
        return redirect()->route('admin.krs.index')->with('success', 'KRS berhasil ditambahkan!');
    }

    public function destroy(string $id) {
        Krs::findOrFail($id)->delete();
        return redirect()->route('admin.krs.index')->with('success', 'KRS berhasil dihapus!');
    }
}