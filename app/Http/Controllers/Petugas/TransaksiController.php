<?php

namespace App\Http\Controllers\Petugas;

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

        return view('pages.petugas.transaksi.index', compact('transaksis'));
    }


    public function create()
    {
        // Tidak perlu generate kode transaksi, akan disamakan dengan transaksi_id saat simpan
        $wargaList = Warga::all();
        $stokSampah = Sampah::all();
        return view('pages.petugas.transaksi.create', compact('wargaList', 'stokSampah'));
    }

    public function store(Request $request)
    {
        // Cek permission folder log
        $logPath = storage_path('logs/laravel.log');
        if (!is_writable(dirname($logPath))) {
            error_log('PERINGATAN: Folder logs tidak bisa ditulis!');
        }
        // Log masuk ke method store
        \Log::info('Masuk ke method store transaksi');
        try {
            \Log::info('Cek validasi input transaksi');
            $validated = $request->validate([
                // 'kode_transaksi' => 'required|string|unique:transaksi,kode_transaksi', // dihapus, kode_transaksi akan sama dengan transaksi_id
                'warga_id' => 'required|exists:warga,warga_id',
                'tanggal_transaksi' => 'required|date',
                'detail_transaksi' => 'required|array|min:1',
                'detail_transaksi.*.sampah_id' => 'required|exists:sampah,sampah_id',
                'detail_transaksi.*.berat_kg' => 'required|numeric|min:0',
                'detail_transaksi.*.harga_per_kg' => 'required|numeric|min:0',
            ]);
            \Log::info('Validasi input sukses');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validasi input gagal', $e->errors());
            throw $e;
        }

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

        // DEBUG LOG: Cek data request
        \Log::info('Request data:', $request->all());
        // DEBUG LOG: Cek data master sebelum simpan
        $warga = \App\Models\Warga::find($request->warga_id);
        $petugas = \App\Models\Petugas::find($petugas_id);
        $sampah_ids = collect($request->detail_transaksi)->pluck('sampah_id');
        $sampah = \App\Models\Sampah::whereIn('sampah_id', $sampah_ids)->get();
        \Log::info('Cek data master', [
            'warga' => $warga,
            'petugas' => $petugas,
            'sampah' => $sampah,
        ]);
        // DEBUG LOG: Cek validasi sukses
        \Log::info('Validasi sukses, lanjut proses simpan');
        \DB::beginTransaction();
        try {
            // Simpan transaksi utama, kode_transaksi disamakan dengan transaksi_id
            $transaksi = Transaksi::create([
                'transaksi_id' => $transaksi_id,
                'kode_transaksi' => $transaksi_id, // samakan dengan transaksi_id
                'warga_id' => $request->warga_id,
                'petugas_id' => $petugas_id,
                'tanggal_transaksi' => $request->tanggal_transaksi,
            ]);
            \Log::info('Transaksi created:', $transaksi->toArray());

            $totalTransaksi = 0;
            // Ambil detail_id terakhir dari tabel
            $lastDetail = \App\Models\DetailTransaksi::orderByDesc('detail_id')->first();
            $lastNumber = 0;
            if ($lastDetail && preg_match('/DTL(\d{3})$/', $lastDetail->detail_id, $matches)) {
                $lastNumber = (int)$matches[1];
            }
            // Iterasi detail transaksi
            foreach ($request->detail_transaksi as $i => $detail) {
                $hargaTotal = $detail['berat_kg'] * $detail['harga_per_kg'];
                $totalTransaksi += $hargaTotal;
                // Perbaikan: Selalu increment dari $lastNumber, bukan dari $i
                $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
                $detail_id = 'DTL' . $nextNumber;
                $lastNumber++;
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
                \Log::info('Saldo updated', ['warga_id' => $request->warga_id, 'saldo' => $saldo->saldo]);
            } else {
                $saldoBaru = Saldo::create([
                    'warga_id' => $request->warga_id,
                    'saldo' => $totalTransaksi,
                ]);
                \Log::info('Saldo created', $saldoBaru->toArray());
            }
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Transaksi/detail gagal: ' . $e->getMessage());
            error_log('Transaksi/detail gagal: ' . $e->getMessage());
            Alert::error('Gagal!', 'Transaksi gagal disimpan: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }

        // Tampilkan notifikasi pop up sukses tanpa redirect ke cetak
        Alert::success('Penyetoran berhasil!', 'Transaksi berhasil disimpan!')->autoclose(3000);
        return redirect()->route('petugas.transaksi.show', ['transaksi' => $transaksi->transaksi_id]); // pastikan $transaksi_id dikirim
    }
    public function print(Transaksi $transaksi)
    {
        $transaksi->load(['warga', 'petugas', 'detailTransaksi.sampah']);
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
        return view('pages.petugas.transaksi.print', $data);
    }

    public function show(Transaksi $transaksi)
    {
        // Pastikan data selalu fresh setelah simpan
        $transaksi = $transaksi->fresh(['warga', 'detailTransaksi.sampah']);
        $detailTransaksi = $transaksi->detailTransaksi;
        return view('pages.petugas.transaksi.show', compact('transaksi', 'detailTransaksi'));
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->load('detailTransaksi.sampah');
        $transaksi->detailTransaksi()->delete();
        $transaksi->delete();
        Alert::success('Hore!', 'Transaksi berhasil dihapus!')->autoclose(3000);
        return redirect()->route('petugas.transaksi.index');
    }
}
