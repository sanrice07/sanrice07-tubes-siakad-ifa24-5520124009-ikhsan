<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index() {
        $mahasiswa = Mahasiswa::all();
        return view('admin.mahasiswa.index', compact('mahasiswa'));
    }

    public function create() {
        return view('admin.mahasiswa.create');
    }

    public function store(Request $request) {
        $request->validate([
            'npm'  => 'required|max:10|unique:mahasiswa,npm',
            'nama' => 'required|max:50',
        ]);
        Mahasiswa::create($request->only('npm', 'nama'));
        return redirect()->route('admin.mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan!');
    }

    public function edit(string $id) {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('admin.mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, string $id) {
        $request->validate([
            'nama' => 'required|max:50',
        ]);
        Mahasiswa::findOrFail($id)->update($request->only('nama'));
        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data mahasiswa berhasil diupdate!');
    }

    public function destroy(string $id) {
        Mahasiswa::findOrFail($id)->delete();
        return redirect()->route('admin.mahasiswa.index')->with('success', 'Mahasiswa berhasil dihapus!');
    }
}