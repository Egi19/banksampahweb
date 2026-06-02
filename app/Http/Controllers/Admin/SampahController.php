<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sampah;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class SampahController extends Controller
{
    public function index()
    {
        $sampahs = Sampah::paginate(10);
        return view('pages.admin.sampah.index', compact('sampahs'));
    }

    public function create()
    {
        return view('pages.admin.sampah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_sampah' => 'required|string|max:255',
            'harga_per_kg' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Generate sampah_id otomatis dengan format SMP001, SMP002, dst
        $maxNumber = Sampah::where('sampah_id', 'like', 'SMP%')
            ->selectRaw('MAX(CAST(SUBSTRING(sampah_id, 4) AS UNSIGNED)) as max_id')
            ->value('max_id');
        $nextNumber = str_pad(($maxNumber ? $maxNumber + 1 : 1), 3, '0', STR_PAD_LEFT);
        $sampah_id = 'SMP' . $nextNumber;

        $sampah = new Sampah($request->only('nama_sampah', 'harga_per_kg'));
        $sampah->sampah_id = $sampah_id;

        if ($request->hasFile('gambar')) {
            $fileName = Str::random(40) . '.' . $request->file('gambar')->getClientOriginalExtension();
            $request->file('gambar')->storeAs('public/sampah', $fileName);
            $sampah->gambar = $fileName;
        }

        $sampah->save();
        Alert::success('Hore!', 'Data sampah berhasil ditambahkan!')->autoclose(3000);
        return redirect()->route('admin.sampah.index');
    }


    public function show(Sampah $sampah)
    {
    }

    public function edit(string $id)
    {
        $sampah = Sampah::findOrFail($id);

        return view('pages.admin.sampah.edit', compact('sampah'));
    }


    public function update(Request $request, string $id)
    {
        $sampah = Sampah::findOrFail($id);

        $request->validate([
            'nama_sampah' => 'required|string|max:255',
            'harga_per_kg' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $sampah->fill($request->only('nama_sampah', 'harga_per_kg'));

        if ($request->hasFile('gambar')) {
            if ($sampah->gambar) {
                Storage::delete('public/sampah/' . $sampah->gambar);
            }
            $fileName = Str::random(40) . '.' . $request->file('gambar')->getClientOriginalExtension();
            $request->file('gambar')->storeAs('public/sampah', $fileName);
            $sampah->gambar = $fileName;
        }

        $sampah->save();
        Alert::success('Berhasil!', 'Data sampah berhasil diperbarui.')->autoclose(3000);
        return redirect()->route('admin.sampah.index');
    }



    public function destroy(Sampah $sampah)
    {
        if ($sampah->gambar) {
            Storage::delete('public/sampah/' . $sampah->gambar);
        }
        $sampah->delete();
        Alert::success('Hore!', 'Data sampah berhasil dihapus!')->autoclose(3000);
        return redirect()->route('admin.sampah.index');
    }
}
