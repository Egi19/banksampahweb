<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>@yield('title') - Bank Sampah Kampung Jati</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon.ico') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;700&family=Mulish:wght@400;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/web/css/styles.css') }}" rel="stylesheet" />
    @stack('style')
</head>
<body>
    <!-- Navbar Floating ala Beranda Utama -->
    <nav class="navbar-custom" style="margin-top:18px;">
        <div class="container-navbar" style="gap: 2.5rem;">
            <a href="#hero" class="brand-logo"><i class="bi bi-recycle"></i> Bank Sampah Kampung Jati</a>
            <ul class="nav-links">
                <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="/#tentang" class="{{ request()->is('tentang*') ? 'active' : '' }}">Tentang</a></li>
                <li><a href="/#lokasi" class="{{ request()->is('lokasi*') ? 'active' : '' }}">Lokasi</a></li>
                <li><a href="/artikel" class="{{ request()->is('artikel*') ? 'active' : '' }}">Artikel</a></li>
                <li><a href="/feedback" class="btn-feedback {{ request()->is('feedback*') ? 'active' : '' }}">Ulasan</a></li>
                <li><a href="{{ route('login') }}" class="btn-login">Login</a></li>
            </ul>
        </div>
    </nav>
    <main style="margin-top: 90px; min-height: 70vh;">
        @yield('main')
    </main>
    <footer class="footer-section">
        <div class="footer-content">
            <div class="footer-logo"><i class="bi bi-recycle"></i> Bank Sampah Kampung Jati</div>
            <div class="footer-desc">&copy; {{ date('Y') }}. Bersama kita jaga bumi, satu aksi kecil untuk perubahan besar.</div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
    @stack('scripts')
</body>
</html>
