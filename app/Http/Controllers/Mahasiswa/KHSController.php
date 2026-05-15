<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class KHSController extends Controller
{
    public function index(Request $request)
    {
        $mhs = auth()->user()->mahasiswa;
        $semester = TahunAjaran::whereIn('id', fn($q) => $q->select('tahun_ajaran_id')->from('nilai')->where('mahasiswa_id', $mhs->id)->distinct())->get();
        $ta_id = $request->ta_id ?? optional($semester->last())->id;
        $ta = $ta_id ? TahunAjaran::find($ta_id) : null;
        $nilai = $ta ? Nilai::with('matakuliah')->where('mahasiswa_id', $mhs->id)->where('tahun_ajaran_id', $ta_id)->where('status','final')->get() : collect();
        $ips = $nilai->count() ? round($nilai->sum(fn($n) => $n->bobot * $n->matakuliah->sks) / $nilai->sum(fn($n) => $n->matakuliah->sks), 2) : 0;
        return view('mahasiswa.khs.index', compact('mhs','semester','ta','nilai','ips','ta_id'));
    }
}