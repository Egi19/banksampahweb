<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = Petugas::paginate(10); // tampilkan semua petugas tanpa filter id
        return view('pages.admin.petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('pages.admin.petugas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:petugas',
            'username' => 'required|string|unique:petugas',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,petugas,kepala_desa'
        ]);

        // Generate petugas_id otomatis dengan format PTG001, PTG002, dst
        $maxNumber = Petugas::where('petugas_id', 'like', 'PTG%')
            ->selectRaw('MAX(CAST(SUBSTRING(petugas_id, 4) AS UNSIGNED)) as max_id')
            ->value('max_id');
        $nextNumber = str_pad(($maxNumber ? $maxNumber + 1 : 1), 3, '0', STR_PAD_LEFT);
        $petugas_id = 'PTG' . $nextNumber;

        Petugas::create([
            'petugas_id' => $petugas_id,
            'nama' => $request->nama,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        \RealRashid\SweetAlert\Facades\Alert::success('Hore!', 'Data role berhasil ditambahkan!')->autoclose(3000);
        return redirect()->route('admin.petugas.index');
    }

    // public function show(Petugas $petugas)
    // {
    //     return view('admin.petugas.show', compact('petugas'));
    // }

    public function edit(string $id)
    {
        $petugas = Petugas::where('petugas_id', $id)->firstOrFail();

        return view('pages.admin.petugas.edit', compact('petugas'));
    }

    public function update(Request $request, $id)
    {
        $petugas = Petugas::where('petugas_id', $id)->firstOrFail();

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:petugas,email,' . $petugas->petugas_id . ',petugas_id',
            'username' => 'required|string|unique:petugas,username,' . $petugas->petugas_id . ',petugas_id',
            'role' => 'required|in:admin,petugas,kepala_desa'
        ]);

        $petugas->update($request->only(['nama', 'email', 'username', 'role']));

        \RealRashid\SweetAlert\Facades\Alert::success('Hore!', 'Data role berhasil diperbarui!')->autoclose(3000);
        return redirect()->route('admin.petugas.index');
    }

    public function destroy($id)
    {
        $petugas = Petugas::where('petugas_id', $id)->firstOrFail();
        $petugas->delete();
        \RealRashid\SweetAlert\Facades\Alert::success('Hore!', 'Data role berhasil dihapus!')->autoclose(3000);
        return redirect()->route('admin.petugas.index');
    }
}
