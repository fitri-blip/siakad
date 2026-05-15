<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalKuliah;
use App\Models\Matakuliah;
use App\Models\Dosen;
use App\Models\Ruangan;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = JadwalKuliah::with('matakuliah','dosen','ruangan','tahunAjaran')->get();
        $matakuliah = Matakuliah::all();
        $dosen = Dosen::all();
        $ruangan = Ruangan::all();
        $tahunAjaran = TahunAjaran::all();
        return view('admin.jadwal.index', compact('jadwal','matakuliah','dosen','ruangan','tahunAjaran'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mk_id' => 'required',
            'dosen_id' => 'required',
            'ruangan_id' => 'required',
            'tahun_ajaran_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'kuota' => 'required|integer',
        ]);
        JadwalKuliah::create($validated + ['kelas' => 'A']);
        return back()->with('success', 'Jadwal ditambahkan!');
    }

    public function destroy($id)
    {
        JadwalKuliah::destroy($id);
        return back()->with('success', 'Jadwal dihapus!');
    }
}