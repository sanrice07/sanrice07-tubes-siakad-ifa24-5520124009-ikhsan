<?php
namespace App\Http\Controllers\Mahasiswa;
use App\Http\Controllers\Controller;
use App\Models\Krs;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class KrsController extends Controller
{
    public function index() {
        $npm = auth()->user()->npm;
        $krs = Krs::with('matakuliah')->where('npm', $npm)->get();
        $matakuliah = Matakuliah::all();
        return view('mahasiswa.krs.index', compact('krs','matakuliah'));
    }

    public function store(Request $request) {
        $npm = auth()->user()->npm;
        $request->validate([
            'kode_matakuliah' => 'required|exists:matakuliah,kode_matakuliah',
        ]);
        // Cek sudah ambil atau belum
        $exists = Krs::where('npm', $npm)
                     ->where('kode_matakuliah', $request->kode_matakuliah)
                     ->exists();
        if ($exists) {
            return back()->with('error', 'Mata kuliah sudah diambil!');
        }
        Krs::create(['npm' => $npm, 'kode_matakuliah' => $request->kode_matakuliah]);
        return back()->with('success', 'Mata kuliah berhasil diambil!');
    }

    public function destroy(string $id) {
        $krs = Krs::findOrFail($id);
        if ($krs->npm !== auth()->user()->npm) abort(403);
        $krs->delete();
        return back()->with('success', 'Mata kuliah berhasil di-drop!');
    }
}