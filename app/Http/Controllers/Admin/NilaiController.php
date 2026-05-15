<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\KRS;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $nilai = Nilai::with('mahasiswa','matakuliah','tahunAjaran')
            ->when($request->mhs, fn($q) => $q->where('mahasiswa_id', $request->mhs))
            ->get();
        $mahasiswa = Mahasiswa::all();
        $matakuliah = Matakuliah::all();
        $tahunAjaran = TahunAjaran::all();
        return view('admin.nilai.index', compact('nilai','mahasiswa','matakuliah','tahunAjaran'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'mk_id' => 'required|exists:matakuliah,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'nilai_angka' => 'required|numeric|min:0|max:100',
        ]);

        // ✅ Cek KRS: mahasiswa harus sudah ambil MK ini
        $krs = KRS::where('mahasiswa_id', $validated['mahasiswa_id'])
            ->whereHas('jadwal', function($q) use ($validated) {
                $q->where('mk_id', $validated['mk_id'])
                  ->where('tahun_ajaran_id', $validated['tahun_ajaran_id']);
            })
            ->where('status', 'disetujui')
            ->exists();

        if (!$krs) {
            return back()->with('error', '❌ Mahasiswa belum mengambil MK ini di KRS!')->withInput();
        }

        $huruf = $this->konversi($validated['nilai_angka']);
        
        Nilai::updateOrCreate(
            [
                'mahasiswa_id' => $validated['mahasiswa_id'],
                'mk_id' => $validated['mk_id'],
                'tahun_ajaran_id' => $validated['tahun_ajaran_id'],
            ],
            [
                'nilai_angka' => $validated['nilai_angka'],
                'nilai_huruf' => $huruf['huruf'],
                'bobot' => $huruf['bobot'],
                'status' => 'final',
            ]
        );
        return back()->with('success', '✅ Nilai berhasil disimpan!');
    }

    public function destroy($id)
    {
        Nilai::destroy($id);
        return back()->with('success', 'Nilai dihapus!');
    }

    private function konversi($a)
    {
        if ($a >= 85) return ['huruf' => 'A', 'bobot' => 4.0];
        if ($a >= 80) return ['huruf' => 'A-', 'bobot' => 3.7];
        if ($a >= 75) return ['huruf' => 'B+', 'bobot' => 3.3];
        if ($a >= 70) return ['huruf' => 'B', 'bobot' => 3.0];
        if ($a >= 65) return ['huruf' => 'B-', 'bobot' => 2.7];
        if ($a >= 60) return ['huruf' => 'C+', 'bobot' => 2.3];
        if ($a >= 55) return ['huruf' => 'C', 'bobot' => 2.0];
        if ($a >= 40) return ['huruf' => 'D', 'bobot' => 1.0];
        return ['huruf' => 'E', 'bobot' => 0.0];
    }
}