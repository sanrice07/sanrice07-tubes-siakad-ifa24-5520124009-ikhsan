<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index() {
        $dosen = Dosen::all();
        return view('admin.dosen.index', compact('dosen'));
    }

    public function create() {
        return view('admin.dosen.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nidn' => 'required|max:10|unique:dosen,nidn',
            'nama' => 'required|max:50',
        ]);
        Dosen::create($request->only('nidn','nama'));
        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil ditambahkan!');
    }

    public function edit(string $id) {
        $dosen = Dosen::findOrFail($id);
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(Request $request, string $id) {
        $request->validate([
            'nama' => 'required|max:50',
        ]);
        Dosen::findOrFail($id)->update($request->only('nama'));
        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil diupdate!');
    }

    public function destroy(string $id) {
        Dosen::findOrFail($id)->delete();
        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil dihapus!');
    }
}