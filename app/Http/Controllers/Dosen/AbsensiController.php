<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\JadwalKuliah;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $dosen = auth()->user()->dosen;
        $jadwal = JadwalKuliah::with('matakuliah')
            ->where('dosen_id', $dosen->id)->get();

        $jadwal_id = $request->jadwal_id;
        $tanggal = $request->tanggal ?? date('Y-m-d');

        $absensi = collect();
        $mahasiswa = collect();

        if ($jadwal_id) {
            $absensi = Absensi::where('jadwal_id', $jadwal_id)
                ->where('tanggal', $tanggal)
                ->get()
                ->keyBy('mahasiswa_id');

            $krs = \App\Models\KRS::with('mahasiswa')
                ->whereHas('jadwal', fn($q) => $q->where('id', $jadwal_id))
                ->where('status', 'disetujui')
                ->get();
            $mahasiswa = $krs->pluck('mahasiswa');
        }

        return view('dosen.absensi', compact('jadwal', 'absensi', 'mahasiswa', 'jadwal_id', 'tanggal'));
    }

    public function store(Request $request)
    {
        foreach ($request->status as $mhs_id => $status) {
            Absensi::updateOrCreate(
                [
                    'mahasiswa_id' => $mhs_id,
                    'jadwal_id' => $request->jadwal_id,
                    'tanggal' => $request->tanggal,
                ],
                [
                    'status' => $status,
                    'keterangan' => $request->keterangan[$mhs_id] ?? null,
                ]
            );
        }
        return back()->with('success', 'Absensi disimpan!');
    }
}