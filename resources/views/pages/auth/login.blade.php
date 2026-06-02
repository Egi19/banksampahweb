@extends('layouts.auth')

@section('title', 'Login')

@push('style')
    <style>
        body {
            background: url('{{ asset('assets/img/bg-sampah.png') }}') no-repeat center center fixed !important;
            background-size: cover !important;
        }
    </style>
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('asset/library/bootstrap-social/bootstrap-social.css') }}">
@endpush

@section('main')
    <div class="wrapper wrapper-login">
        <div class="container container-login animated fadeIn">
            <h3 class="text-center">Sistem Informasi Manajemen Bank Sampah Kampung Jati</h3>
            <div class="login-form">
                <div class="form-sub">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('login.post') }}" class="needs-validation" novalidate="">
                        @csrf
                        <div class="form-floating form-floating-custom mb-3">
                            <input id="username" type="text" class="form-control" name="username" tabindex="1"
                                required autofocus value="{{ old('username') }}">
                            <label for="username">Username</label>
                            <div class="invalid-feedback">
                                Username wajib diisi
                            </div>
                        </div>
                        <div class="form-floating form-floating-custom mb-3">
                            <input id="password" type="password" class="form-control" name="password" tabindex="2"
                                required minlength="8" placeholder="Password minimal 8 karakter">
                            <label for="password">Password</label>
                            <div class="show-password">
                                <i class="icon-eye"></i>
                            </div>
                            <div class="invalid-feedback">
                                Password wajib diisi dan minimal 8 karakter
                            </div>
                        </div>
                        <div class="form-action mb-3">
                            <button type="submit" class="btn btn-primary w-100">Masuk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Bootstrap validation
        (function () {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
        })();
    </script>
@endpush
