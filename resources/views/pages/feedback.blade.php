@extends('layouts.frontend')

@section('title', 'Kirim Feedback')

@section('main')
<div class="container px-5 py-5" style="max-width:600px;margin:3rem auto 2rem auto;">
    <h2 class="text-center fw-bold mb-4" style="color:#166534;font-family:'Kanit',sans-serif;">Kirim Feedback</h2>
    <form method="POST" action="{{ route('feedback.store') }}" class="bg-white p-4 rounded-4 shadow-sm">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label fw-semibold text-success">Nama</label>
            <input type="text" id="nama" name="nama" class="form-control border-success rounded-3" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold text-success">Email</label>
            <input type="email" id="email" name="email" class="form-control border-success rounded-3" required>
        </div>
        <div class="mb-3">
            <label for="pesan" class="form-label fw-semibold text-success">Pesan</label>
            <textarea id="pesan" name="pesan" class="form-control border-success rounded-3" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-success w-100 fw-semibold"
            style="background: linear-gradient(90deg, #43ea7a 0%, #ffd600 100%); color: #166534; border: none;">Kirim
            Feedback</button>
    </form>
</div>
@endsection
