<?php

namespace App\Http\Controllers\KepalaDesa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $jenisLaporan = $request->jenis_laporan ?? '';
        $tanggalAwal = $request->tanggal_awal ?? '';
        $tanggalAkhir = $request->tanggal_akhir ?? '';
        $data = collect();
        if ($request->filled(['jenis_laporan', 'tanggal_awal', 'tanggal_akhir']) && $jenisLaporan === 'transaksi') {
            $data = \App\Models\Transaksi::with(['warga', 'petugas'])
                ->whereBetween('tanggal_transaksi', [$tanggalAwal, $tanggalAkhir])
                ->orderBy('tanggal_transaksi', 'desc')
                ->get();
        }
        return view('pages.kepala_desa.laporan', compact('jenisLaporan', 'tanggalAwal', 'tanggalAkhir', 'data'));
    }

    public function print(Request $request)
    {
        $jenisLaporan = $request->jenis_laporan ?? '';
        $tanggalAwal = $request->tanggal_awal ?? '';
        $tanggalAkhir = $request->tanggal_akhir ?? '';
        $data = collect();
        if ($request->filled(['jenis_laporan', 'tanggal_awal', 'tanggal_akhir']) && $jenisLaporan === 'transaksi') {
            $data = \App\Models\Transaksi::with(['warga', 'petugas', 'detailTransaksi'])
                ->whereBetween('tanggal_transaksi', [$tanggalAwal, $tanggalAkhir])
                ->orderBy('tanggal_transaksi', 'desc')
                ->orderBy('created_at', 'desc')
                ->get();
            foreach ($data as $transaksi) {
                $transaksi->total_transaksi = $transaksi->detailTransaksi->sum('harga_total');
            }
        }
        return view('pages.kepala_desa.laporan.print', compact('jenisLaporan', 'tanggalAwal', 'tanggalAkhir', 'data'));
    }
}
