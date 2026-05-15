<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $dosen = auth()->user()->dosen;
        $jadwal = \App\Models\JadwalKuliah::with('matakuliah')->where('dosen_id', $dosen->id)->get();
        $mk_id = $request->mk_id;
        $nilai = $mk_id ? Nilai::with('mahasiswa')->where('mk_id', $mk_id)->get() : collect();
        return view('dosen.nilai', compact('jadwal','nilai','mk_id'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mahasiswa_id' => 'required',
            'mk_id' => 'required',
            'nilai_angka' => 'required|numeric|min:0|max:100',
        ]);
        $huruf = $this->konversi($validated['nilai_angka']);
        Nilai::updateOrCreate(
            ['mahasiswa_id' => $validated['mahasiswa_id'], 'mk_id' => $validated['mk_id'], 'tahun_ajaran_id' => 1],
            ['nilai_angka' => $validated['nilai_angka'], 'nilai_huruf' => $huruf['huruf'], 'bobot' => $huruf['bobot'], 'status' => 'final']
        );
        return back()->with('success', 'Nilai disimpan!');
    }

    private function konversi($a) {
        if ($a >= 85) return ['huruf'=>'A','bobot'=>4.0];
        if ($a >= 80) return ['huruf'=>'A-','bobot'=>3.7];
        if ($a >= 75) return ['huruf'=>'B+','bobot'=>3.3];
        if ($a >= 70) return ['huruf'=>'B','bobot'=>3.0];
        if ($a >= 65) return ['huruf'=>'B-','bobot'=>2.7];
        if ($a >= 60) return ['huruf'=>'C+','bobot'=>2.3];
        if ($a >= 55) return ['huruf'=>'C','bobot'=>2.0];
        if ($a >= 40) return ['huruf'=>'D','bobot'=>1.0];
        return ['huruf'=>'E','bobot'=>0.0];
    }
}