<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AplikasiAndroid;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class AplikasiAndroidController extends Controller
{
    public function index()
    {
        $aplikasi = AplikasiAndroid::first();

        return view('pages.admin.update_apk.index', compact('aplikasi'));
    }

    public function create()
    {
        return view('pages.admin.update_apk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'apk_file' => 'required|file|max:51200',
            'versi_aplikasi' => 'required|string|max:50',
            'keterangan' => 'nullable|string'
        ]);

        $file = $request->file('apk_file');
        $fileSize = $file->getSize();

        $namaAplikasi = 'BankSampahKampungJati';

        $formattedFileName = Str::slug($namaAplikasi . '_v' . $request->versi_aplikasi . '_' . now()->format('YmdHis')) . '.apk';

        $filePath = $file->storeAs('public/aplikasi', $formattedFileName);

        $urlApk = Storage::url($filePath);

        AplikasiAndroid::create([
            'versi_aplikasi' => $request->versi_aplikasi,
            'nama_file' => $formattedFileName,
            'ukuran_file' => $fileSize,
            'url_apk' => $urlApk,
            'keterangan' => $request->keterangan
        ]);

        Alert::success('Hore!', 'APK berhasil diunggah dan disimpan!')->autoclose(3000);
        return redirect()->route('admin.aplikasi.index');
    }
}
