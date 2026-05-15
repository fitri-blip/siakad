<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $data = null;
        if ($user->isMahasiswa()) $data = $user->mahasiswa()->with('prodi')->first();
        elseif ($user->isDosen()) $data = $user->dosen()->with('prodi')->first();
        return view('profil.show', compact('user', 'data'));
    }

    public function edit()
    {
        $user = auth()->user();
        $data = null;
        if ($user->isMahasiswa()) {
            $data = $user->mahasiswa()->with('prodi')->first();
        } elseif ($user->isDosen()) {
            $data = $user->dosen()->with('prodi')->first();
        }
        return view('profil.edit', compact('user', 'data'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        if ($user->isMahasiswa()) {
            $validated = $request->validate([
                'nama_lengkap' => 'required|string|max:100',
                'email' => 'nullable|email|max:100',
                'no_hp' => 'nullable|string|max:15',
                'alamat' => 'nullable|string',
                'tempat_lahir' => 'nullable|string|max:50',
                'tanggal_lahir' => 'nullable|date',
                'jenis_kelamin' => 'required|in:L,P',
                'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $mhs = $user->mahasiswa;

            if ($request->hasFile('foto')) {
                if ($mhs->foto && $mhs->foto != 'default.png' && Storage::disk('public')->exists($mhs->foto)) {
                    Storage::disk('public')->delete($mhs->foto);
                }
                $validated['foto'] = $request->file('foto')->store('foto', 'public');
            }

            $mhs->update($validated);
            
        } elseif ($user->isDosen()) {
            $validated = $request->validate([
                'nama_lengkap' => 'required|string|max:100',
                'gelar_depan' => 'nullable|string|max:20',
                'gelar_belakang' => 'nullable|string|max:20',
                'no_hp' => 'nullable|string|max:15',
                'email' => 'nullable|email|max:100',
            ]);
            $user->dosen->update($validated);
        }

        return redirect()->route('profil.show')->with('success', 'Profil berhasil diperbarui!');
    }

    public function passwordForm() { return view('profil.password'); }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|confirmed',
        ]);
        $user = auth()->user();
        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama salah.']);
        }
        $user->update(['password' => Hash::make($request->password_baru)]);
        return redirect()->route('profil.show')->with('success', 'Password berhasil diubah!');
    }
}