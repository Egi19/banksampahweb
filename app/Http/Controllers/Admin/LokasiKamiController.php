<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LokasiKami;
use RealRashid\SweetAlert\Facades\Alert;

class LokasiKamiController extends Controller
{
    public function edit()
    {
        $lokasi = LokasiKami::first();
        return view('pages.admin.pengaturan.edit_lokasi', compact('lokasi'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'alamat' => 'required|string',
        ]);
        $lokasi = LokasiKami::first();
        if ($lokasi) {
            $lokasi->update($request->only(['judul', 'alamat']));
        } else {
            LokasiKami::create($request->only(['judul', 'alamat']));
        }
        Alert::success('Berhasil', 'Data lokasi berhasil diperbarui!')->autoclose(3000);
        return redirect()->back();
    }
}
