<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\JadwalKuliah;
use App\Models\Dosen;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $jadwal = JadwalKuliah::with('matakuliah', 'dosen')->get();
        $dosen = Dosen::all();

        $jadwal_id = $request->jadwal_id;
        $tanggal = $request->tanggal ?? date('Y-m-d');

        $absensi = collect();
        if ($jadwal_id) {
            $absensi = Absensi::with('mahasiswa')
                ->where('jadwal_id', $jadwal_id)
                ->where('tanggal', $tanggal)
                ->get();
        }

        return view('admin.absensi.index', compact('jadwal', 'dosen', 'absensi', 'jadwal_id', 'tanggal'));
    }
}