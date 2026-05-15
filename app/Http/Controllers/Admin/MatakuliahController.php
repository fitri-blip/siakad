<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Matakuliah;
use App\Models\Prodi;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index()
    {
        $matakuliah = Matakuliah::with('prodi')->orderBy('prodi_id')->orderBy('semester')->get();
        $prodi = Prodi::all();
        return view('admin.matakuliah.index', compact('matakuliah', 'prodi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mk' => 'required|unique:matakuliah,kode_mk|max:20',
            'nama_mk' => 'required|max:100',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'jenis' => 'required|in:wajib,pilihan',
            'prodi_id' => 'required|exists:prodi,id',
        ]);

        Matakuliah::create($validated);
        return back()->with('success', 'Mata kuliah berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $mk = Matakuliah::findOrFail($id);
        
        $validated = $request->validate([
            'kode_mk' => 'required|max:20|unique:matakuliah,kode_mk,' . $id,
            'nama_mk' => 'required|max:100',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'jenis' => 'required|in:wajib,pilihan',
            'prodi_id' => 'required|exists:prodi,id',
        ]);

        $mk->update($validated);
        return back()->with('success', 'Mata kuliah berhasil diupdate!');
    }

    public function destroy($id)
    {
        Matakuliah::destroy($id);
        return back()->with('success', 'Mata kuliah berhasil dihapus!');
    }

    public function getJson($id)
    {
        return response()->json(Matakuliah::findOrFail($id));
    }
}