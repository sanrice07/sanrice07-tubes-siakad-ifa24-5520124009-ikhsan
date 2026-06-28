<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index() {
        $matakuliah = Matakuliah::all();
        return view('admin.matakuliah.index', compact('matakuliah'));
    }

    public function create() {
        return view('admin.matakuliah.create');
    }

    public function store(Request $request) {
        $request->validate([
            'kode_matakuliah'  => 'required|max:8|unique:matakuliah,kode_matakuliah',
            'nama_matakuliah'  => 'required|max:50',
            'sks'              => 'required|integer|min:1|max:6',
        ]);
        Matakuliah::create($request->only('kode_matakuliah', 'nama_matakuliah', 'sks'));
        return redirect()->route('admin.matakuliah.index')->with('success', 'Mata kuliah berhasil ditambahkan!');
    }

    public function edit(string $id) {
        $matakuliah = Matakuliah::findOrFail($id);
        return view('admin.matakuliah.edit', compact('matakuliah'));
    }

    public function update(Request $request, string $id) {
        $request->validate([
            'nama_matakuliah' => 'required|max:50',
            'sks'             => 'required|integer|min:1|max:6',
        ]);
        Matakuliah::findOrFail($id)->update($request->only('nama_matakuliah', 'sks'));
        return redirect()->route('admin.matakuliah.index')->with('success', 'Mata kuliah berhasil diupdate!');
    }

    public function destroy(string $id) {
        Matakuliah::findOrFail($id)->delete();
        return redirect()->route('admin.matakuliah.index')->with('success', 'Mata kuliah berhasil dihapus!');
    }
}