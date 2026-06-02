<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warga;
use App\Models\Petugas;
use App\Models\Sampah;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use App\Models\Saldo;
use App\Models\Artikel;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalWarga = Warga::query()->whereNull('deleted_at')->count();
        $totalPetugas = Petugas::count();
        $totalSampahTerkumpul = DetailTransaksi::sum('berat_kg');
        $totalTransaksiSetoran = Transaksi::count();
        $totalSaldoWarga = Saldo::sum('saldo');
        $totalArtikel = Artikel::count();


        $totalStokSampah = Sampah::with('detailTransaksi')
            ->get()
            ->sum(function ($sampah) {
                return $sampah->detailTransaksi->sum('berat_kg');
            });
        $totalSampahTerkirim = 0;
        $totalKeuntungan = 0;


        $WargaTerbaik = Warga::withCount(['transaksi as total_setoran' => function ($query) {
            $query->where('tanggal_transaksi', '>=', now()->subMonth());
        }])->orderBy('total_setoran', 'desc')->take(10)->get();

        // Pie chart data: persentase jenis sampah terbanyak
        $pieData = DetailTransaksi::select('sampah_id', DB::raw('SUM(berat_kg) as total_berat'))
            ->groupBy('sampah_id')
            ->with('sampah')
            ->get()
            ->map(function($item) {
                return [
                    'label' => $item->sampah ? $item->sampah->nama_sampah : 'Tidak diketahui',
                    'value' => $item->total_berat
                ];
            });
        $pieTotal = $pieData->sum('value');
        $pieChart = $pieData->map(function($item) use ($pieTotal) {
            return [
                'label' => $item['label'],
                'value' => $item['value'],
                'percent' => $pieTotal > 0 ? round($item['value'] / $pieTotal * 100, 2) : 0
            ];
        });

        return view('pages.admin.dashboard', compact(
            'totalWarga',
            'totalPetugas',
            'totalSampahTerkumpul',
            'totalTransaksiSetoran',
            'totalSaldoWarga',
            'totalArtikel',
            'totalStokSampah',
            'totalSampahTerkirim',
            'totalKeuntungan',
            'pieChart'
        ));
    }

    public function pieData(Request $request)
    {
        $period = $request->input('pie_period', 'month');
        $date = $request->input('pie_date');
        $query = DetailTransaksi::query();
        if ($date) {
            $query->whereDate('created_at', $date);
        } else if ($period === 'day') {
            $query->whereDate('created_at', now()->format('Y-m-d'));
        } elseif ($period === 'week') {
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($period === 'month') {
            $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
        } elseif ($period === 'year') {
            $query->whereYear('created_at', now()->year);
        }
        $pieData = $query->select('sampah_id', DB::raw('SUM(berat_kg) as total_berat'))
            ->groupBy('sampah_id')
            ->with('sampah')
            ->get()
            ->map(function($item) {
                return [
                    'label' => $item->sampah ? $item->sampah->nama_sampah : 'Tidak diketahui',
                    'value' => $item->total_berat
                ];
            });
        $pieTotal = $pieData->sum('value');
        $pieChart = $pieData->map(function($item) use ($pieTotal) {
            return [
                'label' => $item['label'],
                'value' => $item['value'],
                'percent' => $pieTotal > 0 ? round($item['value'] / $pieTotal * 100, 2) : 0
            ];
        });
        return response()->json(['pieChart' => $pieChart]);
    }
}
