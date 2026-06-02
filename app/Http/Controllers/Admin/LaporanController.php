<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $laporanTransaksi = [];

        if ($request->filled('jenis_laporan')) {
            $jenisLaporan = $request->input('jenis_laporan');
            $tanggalAwal = $request->input('tanggal_awal');
            $tanggalAkhir = $request->input('tanggal_akhir');

            if ($jenisLaporan === 'transaksi') {
                $laporanTransaksi = Transaksi::whereBetween('tanggal_transaksi', [$tanggalAwal, $tanggalAkhir])
                    ->with('warga', 'petugas')
                    ->get();
            }
        }

        return view('pages.admin.laporan.index', compact('laporanTransaksi'));
    }

    public function print(Request $request)
    {
        $jenisLaporan = $request->input('jenis_laporan');
        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        $data = [];

        if ($jenisLaporan === 'transaksi') {
            $data = Transaksi::whereBetween('tanggal_transaksi', [$tanggalAwal, $tanggalAkhir])
                ->with(['warga', 'petugas', 'detailTransaksi'])
                ->orderBy('tanggal_transaksi', 'desc')
                ->orderBy('created_at', 'desc')
                ->get();
            // Hitung total_transaksi untuk setiap transaksi
            foreach ($data as $transaksi) {
                $transaksi->total_transaksi = $transaksi->detailTransaksi->sum('harga_total');
            }
        }

        return view('pages.admin.laporan.print', compact('data', 'jenisLaporan', 'tanggalAwal', 'tanggalAkhir'));
    }
}
