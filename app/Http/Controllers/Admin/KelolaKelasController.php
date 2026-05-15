<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalKuliah;
use App\Models\Matakuliah;
use App\Models\Dosen;
use App\Models\Ruangan;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class KelolaKelasController extends Controller
{
    public function index()
    {
        $jadwal = JadwalKuliah::with('matakuliah', 'dosen', 'ruangan', 'tahunAjaran')->get();
        $matakuliah = Matakuliah::all();
        $dosen = Dosen::all();
        $ruangan = Ruangan::all();
        $tahunAjaran = TahunAjaran::all();
        return view('admin.kelas.index', compact('jadwal', 'matakuliah', 'dosen', 'ruangan', 'tahunAjaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mk_id' => 'required',
            'dosen_id' => 'required',
            'ruangan_id' => 'required',
            'tahun_ajaran_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'kuota' => 'required|integer',
        ]);

        JadwalKuliah::create([
            'mk_id' => $request->mk_id,
            'dosen_id' => $request->dosen_id,
            'ruangan_id' => $request->ruangan_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'kelas' => $request->kelas ?? 'A',
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kuota' => $request->kuota,
        ]);

        return back()->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $jadwal = JadwalKuliah::findOrFail($id);
        $jadwal->update([
            'dosen_id' => $request->dosen_id,
            'ruangan_id' => $request->ruangan_id,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kuota' => $request->kuota,
        ]);
        return back()->with('success', 'Kelas diupdate!');
    }

    public function destroy($id)
    {
        JadwalKuliah::destroy($id);
        return back()->with('success', 'Kelas dihapus!');
    }
}