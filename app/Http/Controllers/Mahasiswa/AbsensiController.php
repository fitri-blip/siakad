<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        $mhs = auth()->user()->mahasiswa;
        $absensi = Absensi::with('jadwal.matakuliah', 'jadwal.dosen')
            ->where('mahasiswa_id', $mhs->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('mahasiswa.absensi.index', compact('absensi'));
    }
}