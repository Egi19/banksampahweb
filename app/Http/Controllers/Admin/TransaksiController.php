<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Transaksi;
use App\Models\Warga;
use App\Models\Sampah;
use App\Models\Saldo;
use App\Models\DetailTransaksi;
use Barryvdh\DomPDF\Facade as PDF;
use RealRashid\SweetAlert\Facades\Alert;

class TransaksiController extends Controller
{

    public function index()
    {
        $transaksis = Transaksi::with(['warga', 'detailTransaksi.sampah'])->paginate(10);

        foreach ($transaksis as $transaksi) {
            $transaksi->total_berat = $transaksi->detailTransaksi->sum('berat_kg');
            $transaksi->total_transaksi = $transaksi->detailTransaksi->sum('harga_total');
        }

        return view('pages.admin.transaksi.index', compact('transaksis'));
    }

    public function generateUniqueTransactionCode()
    {
        // Format: BS-YYYYMMDD-SET-001
        $today = now()->format('Ymd');
        $prefix = "BSR-{$today}-SET-";

        // Cari kode transaksi terakhir hari ini
        $lastTransaction = Transaksi::where('kode_transaksi', 'like', $prefix . '%')
            ->orderBy('kode_transaksi', 'desc')
            ->first();

        if (!$lastTransaction) {
            // Jika belum ada transaksi hari ini, mulai dari 001
            return $prefix . '001';
        }

        // Ekstrak nomor urut terakhir
        $lastNumber = substr($lastTransaction->kode_transaksi, -3);
        $newNumber = str_pad((int)$lastNumber + 1, 3, '0', STR_PAD_LEFT);

        return $prefix . $newNumber;
    }


    public function create()
    {
        // Tidak perlu generate kode transaksi, akan disamakan dengan transaksi_id saat simpan
        $wargaList = Warga::all();
        $stokSampah = Sampah::all();
        return view('pages.admin.transaksi.create', compact('wargaList', 'stokSampah'));
    }

    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            // 'kode_transaksi' => 'required|string|unique:transaksi,kode_transaksi', // dihapus, kode_transaksi akan sama dengan transaksi_id
            'warga_id' => 'required|exists:warga,warga_id',
            'tanggal_transaksi' => 'required|date',
            'detail_transaksi' => 'required|array|min:1',
            'detail_transaksi.*.sampah_id' => 'required|exists:sampah,sampah_id',
            'detail_transaksi.*.berat_kg' => 'required|numeric|min:0',
            'detail_transaksi.*.harga_per_kg' => 'required|numeric|min:0',
        ]);

        // Ambil ID petugas dari sesi pengguna yang sedang login
        $petugas_id = auth()->user()->petugas_id;

        // Generate kode transaksi_id unik
        $lastTransaksi = \App\Models\Transaksi::orderByDesc('transaksi_id')->first();
        if ($lastTransaksi) {
            $lastNumber = (int)substr($lastTransaksi->transaksi_id, 2);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }
        $transaksi_id = 'TR' . $newNumber;
        // Pastikan tidak ada duplikasi transaksi_id
        while (\App\Models\Transaksi::where('transaksi_id', $transaksi_id)->exists()) {
            $lastNumber++;
            $newNumber = str_pad($lastNumber, 3, '0', STR_PAD_LEFT);
            $transaksi_id = 'TR' . $newNumber;
        }

        // Simpan transaksi utama, kode_transaksi disamakan dengan transaksi_id
        $transaksi = Transaksi::create([
            'transaksi_id' => $transaksi_id,
            'kode_transaksi' => $transaksi_id, // samakan dengan transaksi_id
            'warga_id' => $request->warga_id,
            'petugas_id' => $petugas_id,
            'tanggal_transaksi' => $request->tanggal_transaksi,
        ]);

        $totalTransaksi = 0; // Untuk menghitung total nilai transaksi

        // Ambil detail_id terakhir dari tabel
        $lastDetail = \App\Models\DetailTransaksi::orderByDesc('detail_id')->first();
        $lastNumber = 0;
        if ($lastDetail && preg_match('/DTL(\d{3})$/', $lastDetail->detail_id, $matches)) {
            $lastNumber = (int)$matches[1];
        }
        // Iterasi detail transaksi
        $urut = 1;
        foreach ($request->detail_transaksi as $detail) {
            $hargaTotal = $detail['berat_kg'] * $detail['harga_per_kg'];
            $totalTransaksi += $hargaTotal;
            // Penomoran detail_id: DTL{transaksi_id}{urutan}
            $detail_id = 'DTL' . $transaksi_id . str_pad($urut, 3, '0', STR_PAD_LEFT);
            $urut++;
            $detailTransaksi = DetailTransaksi::create([
                'detail_id' => $detail_id,
                'transaksi_id' => $transaksi_id,
                'sampah_id' => $detail['sampah_id'],
                'berat_kg' => $detail['berat_kg'],
                'harga_per_kg' => $detail['harga_per_kg'],
                'harga_total' => $hargaTotal,
            ]);
            \Log::info('DetailTransaksi created:', $detailTransaksi->toArray());
        }

        // Perbarui saldo warga
        $saldo = Saldo::where('warga_id', $request->warga_id)->first();
        if ($saldo) {
            $saldo->increment('saldo', $totalTransaksi);
        } else {
            Saldo::create([
                'warga_id' => $request->warga_id,
                'saldo' => $totalTransaksi,
            ]);
        }

        // Redirect ke halaman detail transaksi
        return redirect()->route('admin.transaksi.show', ['transaksi' => $transaksi->transaksi_id])
            ->with([
                'success' => 'Transaksi berhasil disimpan',
                'transaksi_id' => $transaksi->transaksi_id,
            ]);
    }
    public function print($transaksi_id)
    {
        $transaksi = Transaksi::with(['warga', 'petugas', 'detailTransaksi.sampah'])->where('transaksi_id', $transaksi_id)->firstOrFail();

        $total_transaksi = $transaksi->detailTransaksi->sum(function ($detail) {
            return $detail->berat_kg * $detail->harga_per_kg;
        });

        $data = [
            'tanggal_transaksi' => \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('Y-m-d'),
            'warga' => $transaksi->warga,
            'petugas' => $transaksi->petugas,
            'details' => $transaksi->detailTransaksi,
            'total_transaksi' => $total_transaksi
        ];

        return view('pages.admin.transaksi.print', $data);
    }

    public function show($transaksi_id)
    {
        $transaksi = Transaksi::with(['warga', 'detailTransaksi.sampah'])->where('transaksi_id', $transaksi_id)->firstOrFail();
        $detailTransaksi = $transaksi->detailTransaksi;
        return view('pages.admin.transaksi.show', compact('transaksi', 'detailTransaksi'));
    }

    public function destroy($id)
    {
        // Cari transaksi beserta detailnya
        $transaksi = Transaksi::with('detailTransaksi.sampah')->findOrFail($id);

        // Lakukan penghapusan dalam satu proses
        $transaksi->load('detailTransaksi.sampah'); // Pastikan data relasi dimuat

        // Gunakan Eloquent untuk pengembalian stok
        foreach ($transaksi->detailTransaksi as $detail) {
            $detail->sampah->increment('stok_kg', $detail->berat_kg);
        }

        // Hapus detail transaksi dan transaksi utama
        $transaksi->detailTransaksi()->delete(); // Hapus semua detail transaksi
        $transaksi->delete(); // Hapus transaksi utama

        Alert::success('Hore!', 'Transaksi berhasil dihapus!')->autoclose(3000);

        return redirect()->route('admin.transaksi.index');
    }
}
