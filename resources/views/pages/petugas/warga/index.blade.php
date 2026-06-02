@extends('layouts.app')

@section('title', 'Data Warga')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
        <div>
            <h3 class="fw-bold mb-3">Data Warga</h3>
            <h6 class="op-7 mb-2">Anda dapat mengelola semua warga, seperti mengedit, menghapus, dan lainnya.</h6>
        </div>
        <div class="ms-md-auto py-2 py-md-0">
            <div class="section-header-button">
                <a href="{{ route('petugas.warga.create') }}" class="btn btn-primary btn-round">Tambah Data Warga Baru</a>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <form method="GET" action="{{ route('petugas.warga.index') }}">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Cari Nama" name="nama_warga" value="{{ request('nama_warga') }}">
                                <div class="input-group-append">
                                    <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="clearfix mb-3"></div>
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-head-bg-primary">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama</th>
                                    <th>No. Registrasi</th>
                                    <th>No. HP</th>
                                    <th>Saldo</th>
                                    <th>Status</th>
                                    <th style="width: 250px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($wargas as $index => $warga)
                                    <tr>
                                        <td>{{ $wargas->firstItem() + $index }}</td>
                                        <td>{{ $warga->nama_lengkap }}</td>
                                        <td>{{ $warga->no_registrasi }}</td>
                                        <td>{{ $warga->no_hp }}</td>
                                        <td>
                                            @if($warga->saldo)
                                                Rp{{ number_format($warga->saldo->saldo, 0, ',', '.') }}
                                            @else
                                                Rp0
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $warga->status == 'aktif' ? 'badge-success' : 'badge-danger' }}">
                                                {{ ucfirst($warga->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('petugas.warga.show', $warga->id) }}" class="btn btn-info btn-sm">Detail</a>
                                            <a href="{{ route('petugas.warga.edit', $warga->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('petugas.warga.destroy', $warga->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus warga ini?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data warga.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-end">
                            {{ $wargas->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
