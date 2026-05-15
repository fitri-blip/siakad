<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\User;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KelolaMahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::with('user', 'prodi')->get();
        $prodi = Prodi::all();
        return view('admin.mahasiswa.index', compact('mahasiswa', 'prodi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
            'nama_lengkap' => 'required',
            'nim' => 'required|unique:mahasiswa,nim',
            'prodi_id' => 'required',
            'angkatan' => 'required',
        ]);

        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'mahasiswa',
        ]);

        Mahasiswa::create([
            'user_id' => $user->id,
            'nim' => $request->nim,
            'nama_lengkap' => $request->nama_lengkap,
            'prodi_id' => $request->prodi_id,
            'angkatan' => $request->angkatan,
        ]);

        return back()->with('success', 'Mahasiswa berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        User::destroy($mhs->user_id);
        $mhs->delete();
        return back()->with('success', 'Mahasiswa dihapus!');
    }
}