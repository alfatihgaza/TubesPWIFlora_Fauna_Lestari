@extends('layouts.master')

@section('title', 'Beranda - Flora dan Fauna yang Dilindungi di Indonesia')

@push('styles')
<style>
    /* Hero Banner Full-Width & Full-Screen Responsif */
    .hero-section {
        background: linear-gradient(rgba(110, 53, 17, 0.72), rgba(42, 58, 18, 0.82)), 
                    url("{{ asset('images/BG1.jpg') }}") center/cover no-repeat;
        min-height: calc(100vh - 66px);
        display: flex;
        align-items: center;
        text-align: center;
        color: var(--color-cream);
        padding: 60px 0;
    }

    .hero-subtitle {
        font-family: 'Roboto Condensed', sans-serif;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--color-sage);
        font-size: clamp(0.85rem, 2vw, 1.1rem);
        margin-bottom: 12px;
    }

    .hero-title {
        font-size: clamp(1.85rem, 5vw, 3.2rem);
        font-weight: 700;
        line-height: 1.25;
        margin-bottom: 18px;
    }

    .hero-desc {
        font-size: clamp(0.95rem, 2vw, 1.2rem);
        color: rgba(252, 236, 216, 0.9);
        line-height: 1.7;
    }

    /* Section Styling */
    .section-padding {
        padding: 75px 0;
    }

    .section-heading {
        font-size: clamp(1.6rem, 3.5vw, 2.2rem);
        color: var(--color-brown);
    }

    .bg-sage-soft {
        background-color: rgba(145, 172, 103, 0.22);
    }

    /* Feature Box ala Titan */
    .feature-box {
        padding: 30px 22px;
        background-color: #fff9f2;
        border-bottom: 3px solid var(--color-forest);
        transition: transform 0.3s ease;
        height: 100%;
        border-radius: 3px;
    }

    .feature-box:hover {
        transform: translateY(-6px);
    }

    .feature-icon {
        font-size: 2.5rem;
        color: var(--color-forest);
        margin-bottom: 15px;
    }

    /* Download Box Styling */
    .download-card {
        background: linear-gradient(rgba(110, 53, 17, 0.92), rgba(89, 121, 40, 0.92)), 
                    url("{{ asset('images/BG1.jpg') }}") center/cover no-repeat;
        color: var(--color-cream);
        border-radius: 4px;
        padding: 55px 40px;
        box-shadow: 0 10px 30px rgba(110, 53, 17, 0.22);
        border-bottom: 5px solid var(--color-brown);
    }

    .download-title {
        font-size: clamp(1.5rem, 3.8vw, 2.3rem);
    }

    .download-badge {
        background-color: rgba(252, 236, 216, 0.15);
        color: var(--color-cream);
        border: 1px solid rgba(252, 236, 216, 0.4);
        font-family: 'Roboto Condensed', sans-serif;
        letter-spacing: 1.5px;
        padding: 6px 16px;
        border-radius: 2px;
        display: inline-block;
        margin-bottom: 15px;
        font-size: 0.85rem;
    }

    /* Penyesuaian Khusus Layar Smartphone */
    @media (max-width: 576px) {
        .section-padding {
            padding: 50px 0;
        }
        .hero-section {
            padding: 45px 0;
        }
        .hero-subtitle {
            letter-spacing: 1.5px;
        }
        .hero-actions .btn,
        .btn-tutorial-mobile {
            width: 100%;
        }
        .download-card {
            padding: 35px 20px;
        }
        .btn-download-gdrive {
            width: 100%;
            font-size: 1rem !important;
            padding: 12px 16px !important;
        }
    }
</style>
@endpush

@section('content')

    <!-- 1. HERO SECTION (Gaya Titan) -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <p class="hero-subtitle">Aplikasi Edukasi Interaktif Berbasis Unity</p>
                    <h1 class="hero-title">Flora dan Fauna yang Dilindungi di Indonesia</h1>
                    <p class="hero-desc mb-4">
                        Jelajahi kekayaan hayati Nusantara melalui pengalaman visual interaktif. Kenali spesies endemik yang terancam punah dan pelajari upaya pelestariannya.
                    </p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap hero-actions">
                        <a href="{{ url('/#tentang-aplikasi') }}" class="btn btn-forest">Pelajari Aplikasi</a>
                        <a href="{{ url('/daftar-spesies') }}" target="_blank" class="btn btn-outline-cream">Lihat Daftar Spesies</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. ABOUT APPLICATION SECTION -->
    <section id="tentang-aplikasi" class="section-padding">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="p-2 rounded" style="background-color: var(--color-brown);">
                        <img src="https://images.unsplash.com/photo-1549366021-9f761d450615?auto=format&fit=crop&w=900&q=80" 
                             alt="Preview Aplikasi Unity" class="img-fluid rounded w-100">
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="fw-bold section-heading">Tentang Aplikasi</h2>
                    <div class="section-divider ms-0"></div>
                    <p class="text-muted" style="line-height: 1.8;">
                        <strong>Flora dan Fauna Lestari</strong> adalah aplikasi media pembelajaran interaktif yang dikembangkan menggunakan <strong>Unity Engine</strong>. Aplikasi ini dirancang untuk memperkenalkan keanekaragaman hayati asli Indonesia yang statusnya dilindungi oleh undang-undang maupun konservasi internasional.
                    </p>
                    <p class="text-muted" style="line-height: 1.8;">
                        Sumber data flora dan fauna di dalam aplikasi ini diambil berdasarkan persebaran wilayah dari <strong>5 pulau besar yang ada di Indonesia</strong>, yaitu <strong>Jawa, Kalimantan, Sumatera, Sulawesi, dan Papua</strong>, sehingga pengguna dapat mengenali spesies endemik dari masing-masing pulau tersebut.
                    </p>
                    <p class="text-muted" style="line-height: 1.8;">
                        Melalui tampilan visual yang menarik, audio habitat alami, serta informasi habitat dan status konservasi, pengguna dapat belajar mengenai pentingnya menjaga ekosistem hutan tropis Indonesia dengan cara yang modern dan menyenangkan.
                    </p>
                    <div class="row mt-4 g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-check-circle-fill fs-4 me-2" style="color: var(--color-forest);"></i>
                                <span class="fw-semibold">Visual 3D &amp; Interaktif</span>
                            </div>
                            <a href="{{ url('/tutorial-aplikasi') }}" class="btn btn-forest btn-tutorial-mobile">
                                <i class="bi bi-play-circle-fill me-2"></i>Tutorial Aplikasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. FITUR UTAMA SECTION (Grid ala Titan) -->
    <section id="fitur" class="section-padding bg-sage-soft">
        <div class="container text-center">
            <h2 class="fw-bold section-heading">Fitur Utama Aplikasi</h2>
            <div class="section-divider"></div>
            <p class="text-muted mx-auto mb-5" style="max-width: 650px;">
                Dirancang untuk memberikan pengalaman eksplorasi satwa dan tumbuhan langka Nusantara secara mendalam langsung dari perangkat Anda.
            </p>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="bi bi-box-seam feature-icon"></i>
                        <h5 class="fw-bold" style="color: var(--color-brown);">Model 3D &amp; Animasi</h5>
                        <p class="text-muted small mb-0">
                            Menampilkan bentuk fisik flora dan fauna dilindungi secara detail menggunakan rendering real-time Unity.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="bi bi-journal-richtext feature-icon"></i>
                        <h5 class="fw-bold" style="color: var(--color-brown);">Informasi Konservasi</h5>
                        <p class="text-muted small mb-0">
                            Dilengkapi data nama ilmiah, daerah asal persebaran, habitat, hingga status kelangkaan (IUCN).
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="bi bi-mortarboard-fill feature-icon"></i>
                        <h5 class="fw-bold" style="color: var(--color-brown);">Media Pembelajaran Interaktif</h5>
                        <p class="text-muted small mb-0">
                            Sarana edukasi digital berbasis eksplorasi visual untuk mengenalkan keanekaragaman hayati Nusantara kepada pelajar dan masyarakat luas secara menarik.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. DOWNLOAD APLIKASI SECTION -->
    <section id="download-aplikasi" class="section-padding">
        <div class="container">
            <div class="download-card text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <span class="download-badge">
                            <i class="bi bi-cloud-arrow-down-fill me-2"></i>UNDUH APLIKASI UNITY
                        </span>
                        <h2 class="fw-bold mb-3 download-title">
                            Coba Langsung Aplikasi Flora &amp; Fauna Dilindungi
                        </h2>
                        <p class="mb-4" style="color: rgba(252, 236, 216, 0.9); line-height: 1.8;">
                            Unduh file instalasi aplikasi edukasi interaktif berbasis Unity melalui penyimpanan Google Drive resmi kami dan jelajahi keanekaragaman hayati dari 5 pulau besar Indonesia langsung di perangkat Anda.
                        </p>

                        <div class="d-flex justify-content-center gap-3 flex-wrap mb-4">
                            <a href="https://drive.google.com/drive/folders/1XloN2p5nxljZv870WS-J4rQixYBZxjQE?usp=sharing" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="btn btn-outline-cream btn-lg px-4 py-3 fw-bold btn-download-gdrive">
                                <i class="bi bi-google me-2"></i>Download via Google Drive
                            </a>
                        </div>

                        <div class="row justify-content-center g-2 g-md-3 pt-2" style="font-size: 0.88rem; color: rgba(252, 236, 216, 0.85);">
                            <div class="col-12 col-sm-auto">
                                <i class="bi bi-check2-circle me-1" style="color: var(--color-sage);"></i> Gratis &amp; Mudah Diinstal
                            </div>
                            <div class="col-12 col-sm-auto">
                                <i class="bi bi-check2-circle me-1" style="color: var(--color-sage);"></i> Built with Unity Engine
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection