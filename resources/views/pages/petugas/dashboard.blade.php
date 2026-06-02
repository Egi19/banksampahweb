@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@push('style')
    <style>
        .dashboard-card {
            min-height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
            transition: box-shadow 0.2s;
            margin-bottom: 24px;
        }
        .dashboard-card:hover {
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
        }
        .dashboard-icon {
            font-size: 2.5rem;
            margin-bottom: 12px;
        }
        .dashboard-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #555;
        }
        .dashboard-value {
            font-size: 1.7rem;
            font-weight: bold;
            color: #222;
        }
    </style>
@endpush

@section('main')
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
        <div>
            <h3 class="fw-bold mb-3">Dashboard Petugas</h3>
            <h6 class="op-7 mb-2">Ringkasan Data dan Tugas Harian</h6>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card dashboard-card text-center">
                <div class="w-100">
                    <div class="dashboard-icon text-info mb-2">
                        <i class="fas fa-recycle"></i>
                    </div>
                    <div class="dashboard-title">Total Warga</div>
                    <div class="dashboard-value">{{ $totalWarga }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card dashboard-card text-center">
                <div class="w-100">
                    <div class="dashboard-icon text-warning mb-2">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <div class="dashboard-title">Total Setoran Hari Ini</div>
                    <div class="dashboard-value">{{ $totalTransaksiHariIni }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card dashboard-card text-center">
                <div class="w-100">
                    <div class="dashboard-icon text-primary mb-2">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="dashboard-title">Jumlah Sampah Hari Ini</div>
                    <div class="dashboard-value">{{ $totalSampahHariIni }} Kg</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card dashboard-card text-center">
                <div class="w-100">
                    <div class="dashboard-icon text-success mb-2">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="dashboard-title">Saldo Tabungan Warga</div>
                    <div class="dashboard-value">Rp {{ number_format($totalOmzetHariIni, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraries -->
    <!-- Page Specific JS File -->
@endpush
