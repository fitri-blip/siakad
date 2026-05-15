<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $dosen = auth()->user()->dosen;
        $jadwal = \App\Models\JadwalKuliah::with('matakuliah')->where('dosen_id', $dosen->id)->get();
        $mk_id = $request->mk_id;
        $mahasiswa = collect();
        if ($mk_id) {
            $mahasiswa = \App\Models\KRS::with('mahasiswa.prodi')
                ->whereHas('jadwal', fn($q) => $q->where('mk_id', $mk_id)->where('dosen_id', $dosen->id))
                ->where('status', 'disetujui')->get()->pluck('mahasiswa')->unique();
        }
        return view('dosen.mahasiswa', compact('jadwal','mahasiswa','mk_id'));
    }
}