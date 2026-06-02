@extends('layouts.frontend')

@section('title', $artikel->judul_postingan)

@section('main')
<div class="container mt-4">
    <div class="card mb-4">
        @if($artikel->thumbnail)
            <img src="{{ asset('storage/thumbnail/' . $artikel->thumbnail) }}" class="card-img-top" alt="Thumbnail Artikel" style="max-width: 480px; height: auto; border-radius: 12px; display: block; margin: 0 auto;">
        @endif
        <div class="card-body">
            <h1 class="card-title">{{ $artikel->judul_postingan }}</h1>
            <p class="text-muted">{{ $artikel->created_at->format('d M Y') }}</p>
            @if(isset($artikel->media) && $artikel->media->isNotEmpty())
                <div class="mb-3 mt-3">
                    <label><b>Media Artikel:</b></label>
                    <div class="row g-3">
                        @foreach ($artikel->media as $media)
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="card h-100 shadow-sm border-0 gallery-item d-flex flex-column align-items-center justify-content-center" style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#mediaModal{{ $media->id }}">
                                    <img src="{{ asset('storage/media/' . $media->file_gambar) }}" alt="Media" class="card-img-top rounded" style="object-fit:cover; width:100%; height:180px; transition: transform 0.3s;">
                                    <div class="w-100 d-flex flex-column justify-content-center align-items-center p-2">
                                        <small class="text-muted d-block text-center">{{ $media->caption ?? 'Media Artikel' }}</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal for image preview -->
                            <div class="modal fade" id="mediaModal{{ $media->id }}" tabindex="-1" aria-labelledby="mediaModalLabel{{ $media->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="mediaModalLabel{{ $media->id }}">Media Artikel</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <img src="{{ asset('storage/media/' . $media->file_gambar) }}" alt="Media" class="img-fluid rounded mb-2" style="max-height: 70vh;">
                                            <div><small class="text-muted">{{ $media->caption ?? 'Media Artikel' }}</small></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <style>
                .gallery-item:hover img {
                    transform: scale(1.05);
                    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
                }
                </style>
            @endif
            <div class="card-text">
                {!! $artikel->isi_postingan !!}
            </div>
        </div>
    </div>
    <a href="{{ route('artikel.index') }}" class="btn btn-secondary">Kembali ke Daftar Artikel</a>
</div>
@endsection
