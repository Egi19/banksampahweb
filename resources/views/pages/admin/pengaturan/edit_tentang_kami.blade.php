@extends('layouts.app')

@section('title', 'Edit Tentang Kami')

@push('style')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
@endpush

@section('main')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h4>Edit Tentang Kami</h4></div>
            <div class="card-body">
                <form method="POST" action="{{ $tentangKami ? route('admin.tentang_kami.update', $tentangKami->id) : route('admin.tentang_kami.store') }}">
                    @csrf
                    @if ($tentangKami)
                        @method('PUT')
                    @endif
                    <div class="form-group">
                        <label>Isi Tentang Kami</label>
                        <textarea name="isi_tentang_kami" id="summernote" class="summernote form-control @error('isi_tentang_kami') is-invalid @enderror">{{ old('isi_tentang_kami', $tentangKami->isi_tentang_kami ?? '') }}</textarea>
                        @error('isi_tentang_kami')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="submit" class="btn btn-primary">{{ $tentangKami ? 'Update' : 'Tambah' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#summernote').summernote({
                height: 500,
                placeholder: 'Masukkan konten di sini...',
                tabsize: 2,
                toolbar: [
                    ['style', ['bold', 'italic', 'strikethrough',
                        'underline', 'fontname', 'fontsize', 'fontsizeunit', 'forecolor',
                        'backcolor', 'ul', 'ol', 'paragraph', 'height', 'undo', 'redo'
                    ]],
                ]
            });
        });
    </script>
@endpush
