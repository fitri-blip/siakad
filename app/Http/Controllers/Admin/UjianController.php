<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalUjian;
use App\Models\JadwalKuliah;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UjianController extends Controller
{
    public function index()
    {
        $ujian = JadwalUjian::with('jadwal.matakuliah', 'ruangan')->get();
        $jadwal = JadwalKuliah::with('matakuliah')->get();
        $ruangan = Ruangan::all();
        return view('admin.ujian.index', compact('ujian', 'jadwal', 'ruangan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required',
            'tipe' => 'required',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        // ✅ Insert langsung pakai DB
        DB::table('jadwal_ujian')->insert([
            'jadwal_id' => $request->jadwal_id,
            'tipe' => $request->tipe,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'ruangan_id' => $request->ruangan_id,
            'pengawas' => $request->pengawas,
        ]);

        return back()->with('success', 'Jadwal ujian ditambahkan!');
    }

    public function destroy($id)
    {
        DB::table('jadwal_ujian')->where('id', $id)->delete();
        return back()->with('success', 'Dihapus!');
    }
}