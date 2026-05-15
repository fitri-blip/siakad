<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeriodeKRS;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function index()
    {
        $periode = PeriodeKRS::with('tahunAjaran')->orderBy('created_at','desc')->get();
        $tahunAjaran = TahunAjaran::all();
        return view('admin.periode.index', compact('periode', 'tahunAjaran'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => 'required',
            'nama_periode' => 'required',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after:tgl_mulai',
        ]);
        PeriodeKRS::create($validated + ['status' => 'tutup']);
        return back()->with('success', 'Periode ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => 'required',
            'nama_periode' => 'required',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after:tgl_mulai',
        ]);
        PeriodeKRS::findOrFail($id)->update($validated);
        return back()->with('success', 'Periode diupdate!');
    }

    public function destroy($id)
    {
        PeriodeKRS::destroy($id);
        return back()->with('success', 'Periode dihapus!');
    }

    public function toggle($id, $aksi)
    {
        $periode = PeriodeKRS::findOrFail($id);
        if ($aksi === 'aktifkan') {
            PeriodeKRS::where('status','aktif')->update(['status'=>'tutup']);
            $periode->update(['status'=>'aktif']);
        } else {
            $periode->update(['status'=>'tutup']);
        }
        return back()->with('success', 'Status diperbarui!');
    }
}