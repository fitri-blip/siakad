<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\User;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KelolaDosenController extends Controller
{
    public function index()
    {
        $dosen = Dosen::with('user', 'prodi')->get();
        $prodi = Prodi::all();
        return view('admin.dosen.index', compact('dosen', 'prodi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
            'nama_lengkap' => 'required',
            'nidn' => 'required|unique:dosen,nidn',
            'prodi_id' => 'required',
        ]);

        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'dosen',
        ]);

        Dosen::create([
            'user_id' => $user->id,
            'nidn' => $request->nidn,
            'nama_lengkap' => $request->nama_lengkap,
            'prodi_id' => $request->prodi_id,
        ]);

        return back()->with('success', 'Dosen berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $dosen = Dosen::findOrFail($id);
        User::destroy($dosen->user_id);
        $dosen->delete();
        return back()->with('success', 'Dosen dihapus!');
    }
}