<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Matakuliah;
use App\Models\PeriodeKRS;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // ADMIN
        if ($user->isAdmin()) {
            return view('dashboard.admin', [
                'jmlMahasiswa' => Mahasiswa::count(),
                'jmlDosen' => Dosen::count(),
                'jmlMK' => Matakuliah::count(),
                'jmlPeriode' => PeriodeKRS::where('status', 'aktif')->count(),
            ]);
        }

        // MAHASISWA
        if ($user->isMahasiswa()) {
            $mhs = $user->mahasiswa;
            if (!$mhs) return redirect('/login');
            return view('dashboard.mahasiswa', compact('mhs'));
        }

        // DOSEN
        if ($user->isDosen()) {
            $dosen = $user->dosen;
            $jadwal = \App\Models\JadwalKuliah::with('matakuliah','ruangan')
                ->where('dosen_id', $dosen->id ?? 0)->get();
            return view('dashboard.dosen', compact('dosen', 'jadwal'));
        }

        return redirect('/login');
    }
}