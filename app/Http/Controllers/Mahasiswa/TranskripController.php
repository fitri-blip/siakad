<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Nilai;

class TranskripController extends Controller
{
    public function index()
    {
        $mhs = auth()->user()->mahasiswa()->with('prodi')->first();
        $nilai = Nilai::with('matakuliah','tahunAjaran')->where('mahasiswa_id', $mhs->id)->where('status','final')->get();
        $totalSKS = $nilai->sum(fn($n) => $n->matakuliah->sks);
        $ipk = $totalSKS > 0 ? round($nilai->sum(fn($n) => $n->bobot * $n->matakuliah->sks) / $totalSKS, 2) : 0;
        return view('mahasiswa.transkrip.index', compact('mhs','nilai','ipk','totalSKS'));
    }
}