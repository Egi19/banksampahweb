@extends('layouts.app')

@section('title', 'Edit Lokasi Kami')

@section('main')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h4>Edit Lokasi Kami</h4></div>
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
    </div>
</div>
@endsection
