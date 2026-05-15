<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->dosen;
        $jadwal = \App\Models\JadwalKuliah::with('matakuliah','ruangan')->where('dosen_id', $dosen->id)->get();
        return view('dosen.dashboard', compact('dosen','jadwal'));
    }
}