<?php

namespace App\Http\Controllers\KepalaDesa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DetailTransaksi;
use App\Models\Sampah;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Data pie chart: persentase jenis sampah
        $pieData = DetailTransaksi::select('sampah_id')
            ->selectRaw('SUM(berat_kg) as total_berat')
            ->groupBy('sampah_id')
            ->with('sampah')
            ->get()
            ->map(function($item) {
                return [
                    'label' => $item->sampah ? $item->sampah->nama_sampah : 'Tidak diketahui',
                    'value' => $item->total_berat
                ];
            });
        $pieTotal = $pieData->sum('value') ?: 1;
        $pieChart = $pieData->map(function($item) use ($pieTotal) {
            $item['percent'] = round($item['value'] / $pieTotal * 100, 2);
            return $item;
        });
        return view('pages.kepala_desa.dashboard', [
            'pieChart' => $pieChart
        ]);
    }

    public function pieData(Request $request)
    {
        $date = $request->input('pie_date');
        $query = DetailTransaksi::query();
        if ($date) {
            $query->whereDate('created_at', $date);
        }
        $pieData = $query->select('sampah_id')
            ->selectRaw('SUM(berat_kg) as total_berat')
            ->groupBy('sampah_id')
            ->with('sampah')
            ->get()
            ->map(function($item) {
                return [
                    'label' => $item->sampah ? $item->sampah->nama_sampah : 'Tidak diketahui',
                    'value' => $item->total_berat
                ];
            });
        $pieTotal = $pieData->sum('value') ?: 1;
        $pieChart = $pieData->map(function($item) use ($pieTotal) {
            $item['percent'] = round($item['value'] / $pieTotal * 100, 2);
            return $item;
        });
        return response()->json(['pieChart' => $pieChart]);
    }
}
