<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KRS;
use App\Models\PeriodeKRS;
use Illuminate\Http\Request;

class KartuUjianController extends Controller
{
    public function index(Request $request)
    {
        $mhs = auth()->user()->mahasiswa;
        $tipe = $request->tipe ?? 'UTS';
        $periode = PeriodeKRS::with('tahunAjaran')->where('status','aktif')->first();
        $krsList = $periode ? KRS::with('jadwal.matakuliah','jadwal.ujian')->where('mahasiswa_id', $mhs->id)->where('periode_krs_id', $periode->id)->where('status','disetujui')->get() : collect();
        return view('mahasiswa.kartu-ujian.index', compact('mhs','periode','tipe','krsList'));
    }
}