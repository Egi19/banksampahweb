@extends('layouts.app')

@section('title', 'Data Feedback')

@section('main')
<div class="container mt-4">
    <h1>Data Feedback</h1>
    <div class="mb-3">
        <form method="GET" class="d-flex" action="">
            <input type="text" name="q" class="form-control me-2" placeholder="Cari nama/email/pesan..." value="{{ request('q') }}">
            <button class="btn btn-outline-primary" type="submit">Cari</button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Pesan</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($feedback as $item)
                <tr>
                    <td>{{ $loop->iteration + ($feedback->currentPage() - 1) * $feedback->perPage() }}</td>
                    <td>{{ $item->nama ?? '-' }}</td>
                    <td>{{ $item->email ?? '-' }}</td>
                    <td>{{ $item->pesan }}</td>
                    <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <form action="{{ route('admin.feedback.destroy', $item->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus feedback ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada feedback.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $feedback->links() }}
    </div>
</div>
@endsection
