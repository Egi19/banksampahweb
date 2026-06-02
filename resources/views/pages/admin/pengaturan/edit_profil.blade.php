@extends('layouts.app')

@section('title', 'Edit Profil')

@section('main')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h4>Edit Profil</h4></div>
            <div class="card-body">
                @include('sweetalert::alert')
                <form action="{{ route('admin.pengaturan.update_profil') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group text-center">
                        <label for="foto">Foto Profil</label><br>
                        <img id="preview-foto" src="{{ asset('storage/' . auth()->user()->foto) }}" class="rounded-circle mb-2" width="120" height="120" style="object-fit:cover;">
                        <input type="file" name="foto" id="foto" class="form-control mt-2" accept="image/*" onchange="previewFoto(event)">
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', auth()->user()->nama) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" name="username" class="form-control" value="{{ old('username', auth()->user()->username) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password Baru <small>(Kosongkan jika tidak ingin ganti)</small></label>
                        <input type="password" name="password" class="form-control" autocomplete="new-password">
                    </div>
                    <div class="form-group text-right">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewFoto(event) {
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('preview-foto').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endpush
