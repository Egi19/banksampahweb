@extends('layouts.app')

@section('title', 'Detail Warga')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
        <div>
            <h3 class="fw-bold mb-3">Detail Warga</h3>
            <h6 class="op-7 mb-2">Lihat detail data warga di bawah ini.</h6>
        </div>
        <div class="ms-md-auto mt-3 mt-md-0">
            <a href="{{ route('petugas.warga.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Data Warga</div>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Nama Warga</strong></td>
                            <td>:</td>
                            <td>{{ $warga->nama_lengkap }}</td>
                        </tr>
                        <tr>
                            <td><strong>NIK</strong></td>
                            <td>:</td>
                            <td>{{ $warga->nik }}</td>
                        </tr>
                        <tr>
                            <td><strong>No. HP</strong></td>
                            <td>:</td>
                            <td>{{ $warga->no_hp }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email</strong></td>
                            <td>:</td>
                            <td>{{ $warga->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Alamat</strong></td>
                            <td>:</td>
                            <td>{{ $warga->alamat_lengkap }}</td>
                        </tr>
                        <tr>
                            <td><strong>Status</strong></td>
                            <td>:</td>
                            <td>
                                <span class="badge {{ $warga->status == 'aktif' ? 'badge-success' : 'badge-danger' }}">
                                    {{ ucfirst($warga->status) }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header text-center">
                    <div class="card-title">Riwayat Setoran</div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis Sampah</th>
                                    <th>Berat (kg)</th>
                                    <th>Total (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($riwayatSetoran as $transaksi)
                                    @foreach ($transaksi->detailTransaksi as $detail)
                                        <tr>
                                            <td>{{ $transaksi->tanggal_transaksi }}</td>
                                            <td>{{ $detail->sampah->nama ?? '-' }}</td>
                                            <td>{{ $detail->berat_kg }}</td>
                                            <td>Rp{{ number_format($detail->harga_total, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Belum ada riwayat setoran.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
