<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Bank Sampah Kampung Jati</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;700&family=Mulish:wght@400;700&display=swap"
        rel="stylesheet">
    <link href="{{ asset('assets/web/css/styles.css') }}" rel="stylesheet" />
</head>

<body>
    <!-- Navbar Floating -->
    <nav class="navbar-custom" >
        <div class="container-navbar" style="gap: 2.5rem;">
            <a href="#hero" class="brand-logo"><i class="bi bi-recycle"></i> Bank Sampah
                Kampung Jati</a>
            <ul class="nav-links">
                <li><a href="#hero">Beranda</a></li>
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="#lokasi">Lokasi</a></li>
                <li><a href="#artikel">Artikel</a></li>
                <li><a href="/feedback" class="btn-feedback">Ulasan</a></li>
                <li><a href="{{ route('login') }}" class="btn-login">Login</a></li>
            </ul>
        </div>
    </nav>
    <!-- Feedback Success Message -->
    @if(session('feedback_success'))
    <script>
    window.addEventListener('DOMContentLoaded', function() {
        // Buat elemen notifikasi floating
        let notif = document.createElement('div');
        notif.innerHTML = '<div style="position:fixed;top:32px;left:50%;transform:translateX(-50%);z-index:9999;min-width:280px;max-width:90vw;background:#43ea7a;color:#166534;font-family:Kanit,sans-serif;font-weight:700;font-size:1.1rem;padding:1rem 2.2rem;border-radius:1.2rem;box-shadow:0 4px 24px 0 rgba(22,101,52,0.13);text-align:center;display:flex;align-items:center;gap:0.7rem;">' +
            '<i class="bi bi-emoji-smile" style="font-size:1.5rem;"></i> Terima kasih atas ulasannya!' +
            '<button id="closeNotif" style="margin-left:1rem;background:none;border:none;font-size:1.3rem;color:#166534;cursor:pointer;">&times;</button>' +
            '</div>';
        document.body.appendChild(notif);
        // Hilangkan notif jika klik tombol close atau klik di luar notif
        document.getElementById('closeNotif').onclick = function() {
            notif.remove();
        };
        setTimeout(() => notif.remove(), 6000); // auto close after 6s
        document.addEventListener('click', function(e) {
            if (!notif.contains(e.target)) notif.remove();
        }, {
            once: true
        });
    });
    </script>
    @endif
    <!-- Hero Section -->
    <section id="hero" class="hero-section">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Jadikan Sampahmu <span class="highlight">Berkah</span> untuk Bumi</h1>
                <p> Setorkan sampahmu untuk lingkungan yang lebih bersih, sehat, dan bernilai ekonomi!</p>
                <a href="#tentang" class="cta-btn">Siapakah kami? </a>
            </div>
            <div class="hero-img">
                <img src="{{ asset('assets/web/img/sampah.png') }}" alt="Ilustrasi Bank Sampah">
            </div>
        </div>
        <div class="hero-wave"></div>
    </section>
    <!-- Tentang Kami Zigzag -->
    <section id="tentang" class="zigzag-section bg-white">
        <div class="zigzag-container">
            <div class="zigzag-img">
                <img src="{{ asset('assets/web/img/who.png') }}" alt="Tentang Kami">
            </div>
            <div class="zigzag-text">
                <h2>Tentang Kami</h2>
                @php $tentangKami = \App\Models\TentangKami::first(); @endphp
                <p>{!! $tentangKami ? nl2br($tentangKami->isi_tentang_kami) :
'Bank Sampah Kampung Jati adalah inisiatif lingkungan yang berfokus pada pengelolaan sampah dan pemberdayaan masyarakat. Kami mengedukasi pentingnya memilah dan mengelola sampah, serta memberikan nilai tambah melalui program tabungan sampah. Dengan sistem transparan dan partisipatif, kami mengajak warga untuk menjaga kebersihan lingkungan dan menciptakan kampung yang asri.' !!}</p>
            </div>
        </div>
    </section>
    <!-- Lokasi Kami Zigzag (reverse) -->
    <section id="lokasi" class="zigzag-section bg-green">
        <div class="zigzag-container reverse">
            <div class="zigzag-img">
                <img src="{{ asset('assets/web/img/location.png') }}" alt="Lokasi Kami">
            </div>
            <div class="zigzag-text">
                @php $lokasiKami = \App\Models\LokasiKami::first(); @endphp
                <h2>Lokasi Kami</h2>
                <p>{{ $lokasiKami ? $lokasiKami->alamat :
'Jl. Kampung Jati RT 01 RW 07, Desa Parung, Kecamatan Parung, Kabupaten Bogor, Jawa Barat 16330. Hubungi untuk info lebih lanjut.' }}</p>
            </div>
        </div>
    </section>
    <!-- Artikel Terbaru -->
    <section id="artikel" class="artikel-section">
        <div class="container-artikel">
            <h2>Artikel Terbaru</h2>
            @php
                $artikels = \App\Models\Artikel::orderBy('created_at', 'desc')->limit(3)->get();
            @endphp
            @if($artikels && $artikels->count())
            <div class="artikel-cards">
                @foreach($artikels as $artikel)
                <a href="{{ route('artikel.show', $artikel->id) }}" class="artikel-card">
                    @if($artikel->thumbnail)
                    <img src="{{ asset('storage/thumbnail/' . $artikel->thumbnail) }}" alt="Thumbnail Artikel" style="width:100%;height:180px;object-fit:cover;display:block;" onerror="this.onerror=null;this.src='{{ asset('assets/web/img/no-image.png') }}';">
                    @endif
                    <div class="artikel-card-body">
                        <h3>{{ $artikel->judul_postingan }}</h3>
                        <p>{!! \Illuminate\Support\Str::limit(strip_tags($artikel->isi_postingan), 90) !!}</p>
                        <span class="artikel-date">{{ $artikel->created_at->format('d M Y') }}</span>
                    </div>
                </a>
                @endforeach
            </div>
            <div class="artikel-more">
                <a href="/artikel" class="btn-more">Lihat Semua Artikel</a>
            </div>
            @else
            <div class="artikel-empty">Tidak ada artikel untuk ditampilkan.</div>
            @endif
        </div>
    </section>
    <!-- Footer -->
    <footer class="footer-section">
        <div class="footer-content">
            <div class="footer-logo"><i class="bi bi-recycle"></i> Bank Sampah Kampung Jati</div>
            <div class="footer-desc">&copy; {{ date('Y') }}. Bersama kita jaga bumi, satu aksi kecil untuk perubahan besar.
            </div>
        </div>
    </footer>
</body>

</html>
