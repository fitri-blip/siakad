<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;

class JadwalController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->dosen;
        $jadwal = \App\Models\JadwalKuliah::with('matakuliah','ruangan','tahunAjaran')->where('dosen_id', $dosen->id)->get();
        return view('dosen.jadwal', compact('dosen','jadwal'));
    }
}