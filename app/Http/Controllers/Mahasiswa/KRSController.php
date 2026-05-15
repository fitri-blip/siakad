<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KRS;
use App\Models\PeriodeKRS;
use App\Models\JadwalKuliah;
use Illuminate\Http\Request;

class KRSController extends Controller
{
    public function index()
    {
        $mhs = auth()->user()->mahasiswa;
        if (!$mhs) return redirect()->route('dashboard');
        
        $periode = PeriodeKRS::where('status', 'aktif')->first();
        $batasSKS = 24;
        $totalSKSDiambil = 0;
        $daftarMK = collect();
        $krsSaya = collect();

        if ($periode) {
            $totalSKSDiambil = KRS::where('mahasiswa_id', $mhs->id)
                ->where('periode_krs_id', $periode->id)
                ->where('status', 'disetujui')
                ->get()
                ->sum(function($k) {
                    $sks = 0;
                    if ($k->jadwal) {
                        if ($k->jadwal->matakuliah) {
                            $sks = $k->jadwal->matakuliah->sks;
                        }
                    }
                    return $sks;
                });

            $daftarMK = JadwalKuliah::with('matakuliah','dosen','ruangan')
                ->where('tahun_ajaran_id', $periode->tahun_ajaran_id)
                ->whereHas('matakuliah', function($q) use ($mhs) {
                    $q->where('prodi_id', $mhs->prodi_id);
                })
                ->get();

            $krsSaya = KRS::where('mahasiswa_id', $mhs->id)
                ->where('periode_krs_id', $periode->id)
                ->where('status', '!=', 'batal')
                ->get();
        }

        return view('mahasiswa.krs.index', compact('mhs','periode','batasSKS','totalSKSDiambil','daftarMK','krsSaya'));
    }

    public function store(Request $request)
    {
        $mhs = auth()->user()->mahasiswa;
        $periode = PeriodeKRS::where('status','aktif')->first();
        if (!$periode) return back()->with('error','Periode KRS tidak aktif.');

        $jadwal = JadwalKuliah::find($request->jadwal_id);
        if (!$jadwal) return back()->with('error','Jadwal tidak ditemukan.');
        if (!$jadwal->matakuliah) return back()->with('error','MK tidak ditemukan.');

        if ($jadwal->matakuliah->prodi_id != $mhs->prodi_id)
            return back()->with('error','MK bukan untuk prodi Anda.');

        if (KRS::where('mahasiswa_id',$mhs->id)->where('jadwal_id',$jadwal->id)->where('status','!=','batal')->exists())
            return back()->with('error','Sudah mengambil MK ini.');

        KRS::insert([
            'mahasiswa_id' => $mhs->id,
            'jadwal_id' => $jadwal->id,
            'periode_krs_id' => $periode->id,
            'status' => 'disetujui',
        ]);

        return back()->with('success','Berhasil mengambil MK!');
    }

    public function batal($id)
    {
        KRS::where('id', $id)->update(['status' => 'batal']);
        return back()->with('success','MK dibatalkan!');
    }
}