<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $prodi = \App\Models\Prodi::all();
        return view('auth.register', compact('prodi'));
    }

    public function register(Request $request)
    {
        $rules = [
            'role' => 'required|in:mahasiswa,dosen',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|min:4|unique:users,username',
            'password' => 'required|min:6|confirmed',
            'nama_lengkap' => 'required|string|max:100',
            'prodi_id' => 'required|exists:prodi,id',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'nullable|string|max:15',
        ];

        // Validasi khusus role
        if ($request->role === 'mahasiswa') {
            $rules['nim'] = 'required|string|max:20|unique:mahasiswa,nim';
            $rules['angkatan'] = 'required|digits:4|integer|min:2000|max:'.(date('Y')+1);
        } else {
            $rules['nidn'] = 'required|string|max:20|unique:dosen,nidn';
        }

        $request->validate($rules, [
            'nim.required' => 'NIM wajib diisi untuk mahasiswa.',
            'nidn.required' => 'NIDN wajib diisi untuk dosen.',
        ]);

        // Buat user
        $user = new User();
        $user->email = $request->email;
        $user->username = $request->username;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        $user->save();

        // Buat profile sesuai role
        if ($request->role === 'mahasiswa') {
            Mahasiswa::create([
                'user_id' => $user->id,
                'nim' => $request->nim,
                'nama_lengkap' => $request->nama_lengkap,
                'prodi_id' => $request->prodi_id,
                'angkatan' => $request->angkatan,
                'jenis_kelamin' => $request->jenis_kelamin,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
            ]);
        } else {
            Dosen::create([
                'user_id' => $user->id,
                'nidn' => $request->nidn,
                'nama_lengkap' => $request->nama_lengkap,
                'prodi_id' => $request->prodi_id,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
            ]);
        }

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}