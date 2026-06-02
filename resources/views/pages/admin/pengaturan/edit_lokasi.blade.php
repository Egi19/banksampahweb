@extends('layouts.app')

@section('title', 'Lokasi Kami')

@section('main')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Edit Lokasi Kami</h3>
        <h6 class="op-7 mb-2">Halaman ini digunakan untuk mengubah informasi lokasi Bank Sampah Kampung Jati.</h6>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.pengaturan.update_lokasi') }}">
            @csrf
            @method('PUT')
            <div class="form-group mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul', $lokasi->judul ?? 'Lokasi Kami') }}" required>
            </div>
            <div class="form-group mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="4" required>{{ old('alamat', $lokasi->alamat ?? '') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
