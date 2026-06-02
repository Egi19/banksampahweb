@extends('layouts.frontend')

@section('title', 'Artikel')

@section('main')
<div class="container mt-4">
    <h1>Artikel</h1>
    @if($artikels->count())
        <div class="list-group">
            @foreach($artikels as $artikel)
                <a href="{{ route('artikel.show', $artikel->id) }}" class="list-group-item list-group-item-action flex-column align-items-start mb-3" style="padding: 0; border: none;">
                    <div class="d-flex align-items-center" style="gap: 16px;">
                        @if($artikel->thumbnail)
                            <img src="{{ asset('storage/thumbnail/' . $artikel->thumbnail) }}" alt="Thumbnail" style="width: 120px; height: 80px; object-fit: cover; border-radius: 8px;">
                        @endif
                        <div class="flex-grow-1">
                            <h5 class="mb-1" style="font-weight: bold;">{{ $artikel->judul_postingan }}</h5>
                            <small>{{ $artikel->created_at->format('d M Y') }}</small>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        {{ $artikels->links() }}
    @else
        <p>Tidak ada artikel untuk ditampilkan.</p>
    @endif
</div>
@endsection
