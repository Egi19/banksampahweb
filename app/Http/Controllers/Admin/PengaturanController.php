<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function editProfil()
    {
        return view('pages.admin.pengaturan.edit_profil');
    }

    public function updateProfil(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:petugas,email,' . $user->id,
            'username' => 'required|string|unique:petugas,username,' . $user->id,
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|string|min:6',
        ]);
        $data = $request->only(['nama', 'email', 'username']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::exists('public/' . $user->foto)) {
                Storage::delete('public/' . $user->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_petugas', 'public');
        }
        $user->update($data);
        // SweetAlert sukses
        \RealRashid\SweetAlert\Facades\Alert::success('Berhasil!', 'Profil berhasil diperbarui!')->autoClose(3000);
        return redirect()->route('admin.pengaturan.edit_profil')->with('success', 'Profil berhasil diperbarui.');
    }
}
