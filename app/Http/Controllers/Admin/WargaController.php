<?php

namespace App\Http\Controllers\Admin;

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
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Warga::with('saldo');
        // Pastikan hanya menampilkan warga yang belum dihapus (jika pakai soft delete)
        if (property_exists(Warga::class, 'deleted_at')) {
            $query->whereNull('deleted_at');
        }
        if ($request->filled('nama_warga')) {
            $query->where('nama_lengkap', 'like', '%' . $request->input('nama_warga') . '%');
        }

        $wargas = $query->paginate(10);

        return view('pages.admin.warga.index', compact('wargas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Selalu generate nomor registrasi unik
        do {
            $today = date('Ymd');
            $prefix = "WRG$today";
            $lastWarga = \App\Models\Warga::where('no_registrasi', 'like', $prefix.'%')
                ->orderByDesc('no_registrasi')->first();
            $lastNumber = 0;
            if ($lastWarga && preg_match('/WRG\\d{8}(\\d{3})/', $lastWarga->no_registrasi, $matches)) {
                $lastNumber = (int)$matches[1];
            }
            $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            $nomorRegistrasi = $prefix . $nextNumber;
        } while (\App\Models\Warga::where('no_registrasi', $nomorRegistrasi)->exists());
        return view('pages.admin.warga.create', compact('nomorRegistrasi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'no_registrasi' => 'required', // hilangkan unique di sini
            'nama_lengkap' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string',
            'no_hp' => 'required|string|max:15',
            'nik' => 'required|digits:16|unique:warga,nik',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'email' => 'required|email',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        // Selalu generate nomor registrasi unik sebelum simpan
        do {
            $today = date('Ymd');
            $prefix = "WRG$today";
            $lastWarga = \App\Models\Warga::where('no_registrasi', 'like', $prefix.'%')
                ->orderByDesc('no_registrasi')->first();
            $lastNumber = 0;
            if ($lastWarga && preg_match('/WRG\\d{8}(\\d{3})/', $lastWarga->no_registrasi, $matches)) {
                $lastNumber = (int)$matches[1];
            }
            $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            $no_registrasi = $prefix . $nextNumber;
        } while (\App\Models\Warga::where('no_registrasi', $no_registrasi)->exists());

        // Format nomor HP ke +62
        $no_hp = $request->no_hp;
        $no_hp = preg_replace('/^0/', '', $no_hp); // hilangkan 0 di depan jika ada
        $no_hp = '+62' . $no_hp;

        // Generate kode warga_id unik dengan format WRGYYYYMMDDNNN
        $today = date('Ymd');
        $prefix = "WRG$today";
        $lastWarga = \App\Models\Warga::where('warga_id', 'like', $prefix.'%')
            ->orderByDesc('warga_id')->first();
        $lastNumber = 0;
        if ($lastWarga && preg_match('/WRG\\d{8}(\\d{3})/', $lastWarga->warga_id, $matches)) {
            $lastNumber = (int)$matches[1];
        }
        $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        $warga_id = $prefix . $nextNumber;

        $warga = Warga::create(array_merge($request->all(), [
            'warga_id' => $warga_id,
            'no_registrasi' => $no_registrasi,
        ]));

        $saldo_id = 'SLD' . $today . $nextNumber;
        Saldo::create([
            'saldo_id' => $saldo_id,
            'warga_id' => $warga_id,
            'saldo' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Alert::success('Berhasil!', 'Data warga berhasil ditambahkan!')->autoclose(3000);
        return redirect()->route('admin.warga.index');
    }



    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Ambil data warga
        $warga = Warga::findOrFail($id);

        // Ambil riwayat setoran (transaksi)
        $riwayatSetoran = Transaksi::with(['detailTransaksi.sampah'])
            ->where('warga_id', $id)
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        return view('pages.admin.warga.show', compact('warga', 'riwayatSetoran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $warga = Warga::findOrFail($id);

        return view('pages.admin.warga.edit', compact('warga'));
    }

    /**
     * Update the specified resource in storage.
     */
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
            'status' => $request->status,
        ]);

        Alert::success('Berhasil!', 'Data warga berhasil diperbarui!')->autoclose(3000);
        return redirect()->route('admin.warga.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Warga $warga)
    {
        // Hapus semua transaksi dan detail transaksi milik warga ini
        foreach ($warga->transaksi as $transaksi) {
            $transaksi->detailTransaksi()->delete();
            $transaksi->delete();
        }
        $warga->saldo()->delete();
        $warga->delete();

        Alert::success('Berhasil!', 'Data warga berhasil dihapus!')->autoclose(3000);
        return redirect()->route('admin.warga.index');
    }
}
