@extends('layouts.app')

@section('title', 'Dashboard Kepala Desa')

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
            <h3 class="fw-bold mb-3">Dashboard Kepala Desa</h3>
            <h6 class="op-7 mb-2">Rincian Data dan Transaksi Bank Sampah Kampung Jati</h6>
        </div>
    </div>
    <div class="row g-4">
        <!-- Pie Chart Jenis Sampah -->
        <div class="col-12 col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Persentase Jenis Sampah Terbanyak</h5>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="date" id="pieDateFilter" class="form-control form-control-sm" style="width:auto;">
                        </div>
                    </div>
                    <canvas id="pieSampahChart"></canvas>
                </div>
            </div>
        </div>
        <!-- End Pie Chart -->
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let pieChartInstance;
        function renderPieChart(pieData) {
            const ctx = document.getElementById('pieSampahChart').getContext('2d');
            if (pieChartInstance) pieChartInstance.destroy();
            pieChartInstance = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: pieData.map(d => d.label),
                    datasets: [{
                        data: pieData.map(d => d.value),
                        backgroundColor: [
                            '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69', '#fd7e14', '#20c997', '#6f42c1'
                        ],
                    }]
                },
                options: {
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    const percent = pieData[context.dataIndex].percent;
                                    return `${label}: ${value} kg (${percent}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }
        // Data awal dari server
        const initialPieData = @json($pieChart);
        renderPieChart(initialPieData);
        // Event filter hanya untuk date
        document.getElementById('pieDateFilter').addEventListener('change', function() {
            const date = this.value;
            let url = `{{ route('kepala_desa.dashboard.pieData') }}`;
            if(date) url += `?pie_date=${date}`;
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    renderPieChart(data.pieChart);
                });
        });
    </script>
@endpush
