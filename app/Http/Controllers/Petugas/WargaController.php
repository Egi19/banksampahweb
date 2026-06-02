<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Warga;
use App\Models\Saldo;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class WargaController extends Controller
{
    public function index(Request $request)
    {
        $query = Warga::with('saldo');
        if ($request->filled('nama_warga')) {
            $query->where('nama_lengkap', 'like', '%' . $request->input('nama_warga') . '%');
        }
        $wargas = $query->paginate(10);
        return view('pages.petugas.warga.index', compact('wargas'));
    }

    public function create()
    {
        $tanggal = Carbon::now()->format('YmdHis');
        $randomNumber = Str::padLeft(mt_rand(0, 9999), 4, '0');
        $nomorRegistrasi = "WRG-{$tanggal}-{$randomNumber}";
        return view('pages.petugas.warga.create', compact('nomorRegistrasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_registrasi' => 'required|unique:warga,no_registrasi',
            'nama_lengkap' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string',
            'no_hp' => 'required|string|max:15',
            'nik' => 'required|digits:16|unique:warga,nik',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'email' => 'required|email',
            'username' => 'required|string|unique:warga,username|max:255',
            'password' => 'required|string|min:8',
        ]);
        // Generate kode warga_id unik
        $lastWarga = \App\Models\Warga::orderByDesc('warga_id')->first();
        if ($lastWarga) {
            $lastNumber = (int)substr($lastWarga->warga_id, 3);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }
        $warga_id = 'WRG' . $newNumber;

        $warga = Warga::create(array_merge($request->all(), [
            'warga_id' => $warga_id,
        ]));

        $saldo_id = 'SLD' . $newNumber;
        Saldo::create([
            'saldo_id' => $saldo_id,
            'warga_id' => $warga_id,
            'saldo' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Alert::success('Berhasil!', 'Data Warga berhasil ditambahkan!')->autoclose(3000);
        return redirect()->route('petugas.warga.index');
    }

    public function show($id)
    {
        $warga = Warga::findOrFail($id);
        $riwayatSetoran = Transaksi::with(['detailTransaksi.sampah'])
            ->where('warga_id', $id)
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();
        return view('pages.petugas.warga.show', compact('warga', 'riwayatSetoran'));
    }

    public function edit($id)
    {
        $warga = Warga::findOrFail($id);
        return view('pages.petugas.warga.edit', compact('warga'));
    }

    public function update(Request $request, $id)
    {
        $warga = Warga::findOrFail($id);
        $request->validate([
            'no_registrasi' => 'required|unique:warga,no_registrasi,' . $warga->warga_id . ',warga_id',
            'nama_lengkap' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string',
            'no_hp' => 'required|string|max:15',
            'nik' => 'required|digits:16|unique:warga,nik,' . $warga->warga_id . ',warga_id',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'email' => 'required|email',
            'username' => 'required|string|unique:warga,username,' . $warga->id . '|max:255',
            'password' => 'nullable|string|min:8',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);
        $warga->update([
            'no_registrasi' => $request->no_registrasi,
            'nama_lengkap' => $request->nama_lengkap,
            'alamat_lengkap' => $request->alamat_lengkap,
            'no_hp' => $request->no_hp,
            'nik' => $request->nik,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'email' => $request->email,
            'username' => $request->username,
            'status' => $request->status,
        ]);
        if ($request->filled('password')) {
            $warga->password = Hash::make($request->password);
            $warga->save();
        }
        Alert::success('Berhasil!', 'Data Warga berhasil diperbarui!')->autoclose(3000);
        return redirect()->route('petugas.warga.index');
    }

    public function destroy($id)
    {
        $warga = Warga::findOrFail($id);
        $warga->delete();
        $warga->saldo()->delete();
        return redirect()->route('petugas.warga.index')->with('success', 'Data Warga berhasil dihapus.');
    }
}
