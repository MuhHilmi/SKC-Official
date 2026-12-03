<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="{{ asset('/pic/favicon.png') }}">

    {{-- Local Style --}}
    <link rel="stylesheet" href="{{ asset('css/navbarstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/skcofficialstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partner-carousel.css') }}">

    {{-- style css bootstrap --}}
    <link href="{{ asset('dist/css/bootstrap.min.css') }}" rel="stylesheet">

    {{-- @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif --}}
    <title>SMK Kesehatan Cianjur</title>
</head>

<body>
    <main>
        <header class="container-fluid navigasi">
            @include('layout.navbar2')
        </header>

        {{-- isi dari website --}}
        <section class="main">

            <div>

                {{-- logo sekolah SMK Kesehatan Cianjur --}}
                <div class="logoskc">
                    <img src="pic/LOGO_SKC.png" alt="Logo Seklolah">
                </div>

                {{-- nama sekolah --}}
                <div class="jdl">
                    <p>SMK Kesehatan Cianjur</p>
                </div>

                {{-- logo jurusan --}}
                <div class="logo-jurusan">
                    <a href="https://smkkesehatancianjur.sch.id/informasi/askep">
                        <img src="pic/LOGO_ASKEP.png" alt="Logo Jurusan">
                    </a>
                    <a href="https://smkkesehatancianjur.sch.id/informasi/farmasi">
                        <img src="pic/LOGO_FARMASI.png" alt="Logo Jurusan">
                    </a>
                    <a href="https://smkkesehatancianjur.sch.id/informasi/tlm">
                        <img src="pic/LOGO_TLM.png" alt="Logo Jurusan">
                    </a>
                </div>

                {{-- pencarian --}}
                <div class="btn-daftar">
                    <a href="#">Daftar Sekarang</a>
                </div>
            </div>

            <section class="coming-soon-section py-5">
                <div class="container">
                    <!-- Logo Card -->
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6 col-sm-8">
                            <div class="coming-soon-card">

                                <div class="card-label">
                                    <span>NEW PROGRAM</span>
                                </div>

                                <h5 class="logo-name">Asisten Keperawatan Gigi</h5>

                                <div class="logo-wrapper">
                                    <img
                                        src="pic/LOGO_AKG.png"
                                        alt="Asisten Keperawatan Gigi Logo"
                                        class="school-logo"
                                    >
                                </div>

                                <div class="coming-soon-status">
                                    <span class="status-line"></span>
                                    <h4>COMING SOON</h4>
                                    <span class="status-line"></span>
                                </div>

                                <p class="card-description">
                                    Stay tuned for something exciting!
                                </p>

                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </section>

        <section class="video-profile">
            <div class="video-profile-overlay"></div>

            <div class="video-profile-container">

                <!-- Heading -->
                <div class="video-profile-heading">
                    <h3>[ SMK KESEHATAN CIANJUR - SEKOLAH KESEHATAN ]</h3>

                    <h2>Video Profile</h2>

                    <div class="video-profile-divider"></div>
                </div>

                <!-- Video -->
                <div class="video-profile-video">
                    <video controls playsinline preload="metadata" poster="/pic/bg2.jpg">
                        <source src="/vid/video-profile.mp4" type="video/mp4">
                        Browser Anda tidak mendukung pemutaran video.
                    </video>
                </div>

                <!-- Description -->
                <div class="video-profile-content">
                    <p class="video-profile-welcome">
                        <strong>
                            Selamat datang di Sekolah Kesehatan di Cianjur!
                        </strong>
                    </p>

                    <p>
                        Kami dengan bangga memperkenalkan Sekolah Kesehatan,
                        sebuah lembaga pendidikan yang berkomitmen untuk memberikan
                        pendidikan berkualitas tinggi dan menciptakan lingkungan
                        belajar yang inspiratif bagi siswa di Cianjur.
                    </p>

                    <p>
                        Sebagai Sekolah Kesehatan, kami berkomitmen untuk
                        memberikan pendidikan yang inspiratif dan memberdayakan siswa
                        untuk menjadi pemimpin masa depan yang berpikiran kritis,
                        kreatif, dan berintegritas.
                    </p>
                </div>

            </div>

            <!-- Curve -->
            {{-- <div class="video-profile-curve">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 1000 100"
                    preserveAspectRatio="none"
                >
                    <path
                        d="M1000,4.3V0H0v4.3C0.9,23.1,126.7,99.2,500,100S1000,22.7,1000,4.3z">
                    </path>
                </svg>
            </div> --}}
        </section>

        {{-- Berita Terbaru dari halaman berita --}}
        <section class="blog-section py-5">
            <div class="container">
                <div class="blog-section-heading">
                    <span class="blog-section-eyebrow">Berita Sekolah</span>
                    <h2>Berita Terbaru</h2>
                    <p>Ikuti informasi dan kegiatan terbaru dari SMK Kesehatan Cianjur</p>
                </div>

                @if ($latestPost)
                    <article class="blog-highlight-card">
                        <div class="blog-highlight-media">
                            @if ($latestPost->gambar_sampul)
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::url($latestPost->gambar_sampul) }}"
                                    alt="{{ $latestPost->judul }}"
                                >
                            @else
                                <div class="blog-highlight-placeholder">
                                    <img src="{{ asset('pic/LOGO_SKC.png') }}" alt="SMK Kesehatan Cianjur">
                                </div>
                            @endif
                        </div>

                        <div class="blog-highlight-body">
                            <span class="blog-highlight-date">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                                    <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                                </svg>
                                {{ $latestPost->published_at?->locale('id')->translatedFormat('d F Y') }}
                            </span>

                            <h3 class="blog-highlight-title">{{ $latestPost->judul }}</h3>

                            <p class="blog-highlight-excerpt">
                                {{ \Illuminate\Support\Str::limit(strip_tags($latestPost->konten), 200) }}
                            </p>

                            <div class="blog-highlight-actions">
                                <a href="{{ route('blog.show', $latestPost->slug) }}" class="btn-blog-primary">
                                    Baca Selengkapnya
                                </a>
                                <a href="{{ route('blog.index') }}" class="btn-blog-outline">
                                    Lihat Semua Berita
                                </a>
                            </div>
                        </div>
                    </article>
                @else
                    <p class="blog-section-empty">Belum ada artikel yang dipublikasikan.</p>
                @endif
            </div>
        </section>

        {{-- Galeri Kegiatan --}}
        <section class="galeri-section py-5">
            <div class="container">
                <div class="galeri-section-heading">
                    <span class="galeri-section-eyebrow">Galeri Kegiatan</span>
                    <h2>Kegiatan Kami</h2>
                    <p>Momen kegiatan dan prestasi SMK Kesehatan Cianjur</p>
                </div>

                @if ($latestGaleri->isEmpty())
                    <p class="galeri-section-empty">Belum ada foto di galeri.</p>
                @else
                    <div class="row g-4 justify-content-center">
                        @foreach ($latestGaleri as $item)
                            <div class="col-sm-6 col-lg-4">
                                @include('partials.galeri-card', ['item' => $item])
                            </div>
                        @endforeach
                    </div>

                    <div class="galeri-section-actions">
                        <a href="{{ route('galeri.index') }}" class="btn-galeri">
                            Lihat Semua Galeri
                        </a>
                    </div>
                @endif
            </div>
        </section>

        {{-- Logo-logo Mitra Kerjasama --}}
        <section class="partner-section py-5">
            <div class="container">
                <div class="text-center mb-4">
                    <h3>Mitra Kerjasama Kami</h3>
                    <p class="text-muted">
                        Bersama mitra terpercaya untuk berkembang
                    </p>
                </div>
                <div class="logo-carousel">
                    <div class="logo-track">
                        <!-- Logo Original -->
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/AsuransiUmumBUMIDA.png') }}" alt="Logo Asuransi Umum BUMIDA">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/BPBD.png') }}" alt="Logo BPBD">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/KimiaFarma.svg') }}" alt="Logo Kimia Farma">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/KodimCianjur.png') }}" alt="Logo Kodim Cianjur">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/PrimaHigienaSarana.png') }}" alt="Logo Prima Higiena Sarana">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/RSBhayangkaraCianjur.png') }}" alt="Logo RS Bhayangkara">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/RSEdelweiss.png') }}" alt="Logo RS Edelweiss">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/RSUDCimacan.png') }}" alt="Logo RSUD Cimacan">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/RSUDSayangCianjur.png') }}" alt="Logo RSUD Sayang Cianjur">
                        </div>

                        <!-- Duplikasi Logo untuk Infinite Loop -->
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/AsuransiUmumBUMIDA.png') }}" alt="Logo Asuransi Umum BUMIDA">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/BPBD.png') }}" alt="Logo BPBD">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/KimiaFarma.svg') }}" alt="Logo Kimia Farma">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/KodimCianjur.png') }}" alt="Logo Kodim Cianjur">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/PrimaHigienaSarana.png') }}" alt="Logo Prima Higiena Sarana">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/RSBhayangkaraCianjur.png') }}" alt="Logo RS Bhayangkara">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/RSEdelweiss.png') }}" alt="Logo RS Edelweiss">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/RSUDCimacan.png') }}" alt="Logo RSUD Cimacan">
                        </div>
                        <div class="logo-item">
                            <img src="{{ asset('pic/Logo/RSUDSayangCianjur.png') }}" alt="Logo RSUD Sayang Cianjur">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @include('layout.footer2')

    </main>

    {{-- script js bootstrap --}}
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('dist/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
