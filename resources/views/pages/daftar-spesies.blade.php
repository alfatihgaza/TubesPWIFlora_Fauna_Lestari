@extends('layouts.master')

@section('title', 'Daftar Spesies - Flora & Fauna Dilindungi di Indonesia')

@push('styles')
<style>
    .page-header-banner {
        background: linear-gradient(rgba(110, 53, 17, 0.85), rgba(42, 58, 18, 0.88)), 
                    url("{{ asset('images/BG1.jpg') }}") center/cover no-repeat;
        color: var(--color-cream);
        padding: 70px 0 60px 0;
        text-align: center;
    }

    /* Styling Tab Filter Pulau */
    .nav-pills-custom .nav-link {
        color: var(--color-brown);
        background-color: #fff9f2;
        border: 1px solid rgba(110, 53, 17, 0.25);
        font-family: 'Roboto Condensed', sans-serif;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin: 4px;
        padding: 8px 20px;
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    .nav-pills-custom .nav-link:hover {
        background-color: var(--color-sage);
        color: #1f1a14;
        border-color: var(--color-sage);
    }

    .nav-pills-custom .nav-link.active {
        background-color: var(--color-forest);
        color: var(--color-cream);
        border-color: var(--color-forest);
    }

    /* Card Spesies */
    .species-card {
        border: none;
        border-radius: 3px;
        overflow: hidden;
        background-color: #fff9f2;
        box-shadow: 0 4px 15px rgba(110, 53, 17, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }

    .species-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(110, 53, 17, 0.18);
    }

    /* Bingkai Gambar Klikable Agar Tidak Terpotong */
    .species-img-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 310px;
        background-color: #efe2d1;
        overflow: hidden;
        border-bottom: 2px solid rgba(110, 53, 17, 0.1);
        cursor: pointer;
        text-decoration: none;
    }

    .species-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 8px;
        transition: transform 0.35s ease;
    }

    .species-card:hover .species-img-wrapper img {
        transform: scale(1.04);
    }

    .click-hint {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background-color: rgba(110, 53, 17, 0.88);
        color: var(--color-cream);
        font-size: 0.75rem;
        padding: 4px 10px;
        border-radius: 2px;
        font-family: 'Roboto Condensed', sans-serif;
        letter-spacing: 0.5px;
    }

    .species-title-link {
        color: var(--color-brown);
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .species-title-link:hover {
        color: var(--color-forest);
    }

    .badge-island {
        background-color: var(--color-brown);
        color: var(--color-cream);
        font-family: 'Roboto Condensed', sans-serif;
        letter-spacing: 1px;
    }

    .badge-fauna {
        background-color: var(--color-forest);
        color: var(--color-cream);
        font-family: 'Roboto Condensed', sans-serif;
        letter-spacing: 1px;
    }

    .badge-flora {
        background-color: var(--color-sage);
        color: #1f1a14;
        font-family: 'Roboto Condensed', sans-serif;
        letter-spacing: 1px;
        font-weight: 700;
    }

    .scientific-name {
        font-style: italic;
        color: var(--color-forest);
        font-size: 0.9rem;
        margin-bottom: 10px;
    }

    .island-heading {
        border-left: 4px solid var(--color-forest);
        padding-left: 14px;
        color: var(--color-brown);
        margin-bottom: 25px;
    }
</style>
@endpush

@section('content')

    <!-- Header Banner -->
    <section class="page-header-banner">
        <div class="container">
            <p class="mb-2" style="font-family: 'Roboto Condensed', sans-serif; letter-spacing: 3px; color: var(--color-sage); text-transform: uppercase;">
                Ensiklopedia 5 Pulau Besar Nusantara
            </p>
            <h1 class="fw-bold mb-3">Daftar Flora &amp; Fauna Dilindungi</h1>
            <p class="mx-auto mb-0" style="max-width: 680px; color: rgba(252, 236, 216, 0.9);">
                Klik gambar pada masing-masing spesies untuk membaca deskripsi lengkap, ciri fisik, habitat, dan status konservasinya.
            </p>
        </div>
    </section>

    <!-- Konten Daftar Spesies -->
    <section class="py-5">
        <div class="container">

            <!-- Navigasi Tab Pulau -->
            <ul class="nav nav-pills nav-pills-custom justify-content-center mb-5" id="islandTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#semua" type="button">Semua Pulau (10)</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#sumatera" type="button">1. Sumatera</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#jawa" type="button">2. Jawa</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#kalimantan" type="button">3. Kalimantan</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#sulawesi" type="button">4. Sulawesi</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#papua" type="button">5. Papua</button>
                </li>
            </ul>

            <div class="tab-content" id="islandTabsContent">

                <!-- TAB: SEMUA PULAU -->
                <div class="tab-pane fade show active" id="semua" role="tabpanel">
                    
                    <!-- 1. SUMATERA -->
                    <div class="mb-5">
                        <h3 class="fw-bold island-heading">1. Pulau Sumatera</h3>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card species-card">
                                    <a href="{{ url('/spesies/harimau-sumatera') }}" class="species-img-wrapper">
                                        <img src="{{ asset('images/HarimauSumateraBG1.jpg') }}" alt="Harimau Sumatera">
                                        <span class="click-hint"><i class="bi bi-search me-1"></i>Lihat Detail</span>
                                    </a>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="badge badge-island me-1">SUMATERA</span>
                                            <span class="badge badge-fauna">FAUNA</span>
                                        </div>
                                        <h4 class="fw-bold mb-1">
                                            <a href="{{ url('/spesies/harimau-sumatera') }}" class="species-title-link">Harimau Sumatera</a>
                                        </h4>
                                        <p class="scientific-name">Panthera tigris sumatrae</p>
                                        <p class="text-muted small mb-0">
                                            Subspesies harimau terkecil yang masih bertahan hidup di Indonesia dan menjadi predator puncak endemik di hutan hujan Pulau Sumatera.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card species-card">
                                    <a href="{{ url('/spesies/padma-raksasa') }}" class="species-img-wrapper">
                                        <img src="{{ asset('images/RaflessiaBG1.jpg') }}" alt="Padma Raksasa">
                                        <span class="click-hint"><i class="bi bi-search me-1"></i>Lihat Detail</span>
                                    </a>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="badge badge-island me-1">SUMATERA</span>
                                            <span class="badge badge-flora">FLORA</span>
                                        </div>
                                        <h4 class="fw-bold mb-1">
                                            <a href="{{ url('/spesies/padma-raksasa') }}" class="species-title-link">Padma Raksasa</a>
                                        </h4>
                                        <p class="scientific-name">Rafflesia arnoldii / jenis Rafflesia</p>
                                        <p class="text-muted small mb-0">
                                            Tumbuhan parasit obligat yang terkenal memiliki bunga tunggal terbesar di dunia dan tumbuh di hutan hujan tropis Sumatera.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. JAWA -->
                    <div class="mb-5">
                        <h3 class="fw-bold island-heading">2. Pulau Jawa</h3>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card species-card">
                                    <a href="{{ url('/spesies/badak-jawa') }}" class="species-img-wrapper">
                                        <img src="{{ asset('images/BadakJawaBG1.jpg') }}" alt="Badak Jawa">
                                        <span class="click-hint"><i class="bi bi-search me-1"></i>Lihat Detail</span>
                                    </a>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="badge badge-island me-1">JAWA</span>
                                            <span class="badge badge-fauna">FAUNA</span>
                                        </div>
                                        <h4 class="fw-bold mb-1">
                                            <a href="{{ url('/spesies/badak-jawa') }}" class="species-title-link">Badak Jawa</a>
                                        </h4>
                                        <p class="scientific-name">Rhinoceros sondaicus</p>
                                        <p class="text-muted small mb-0">
                                            Badak bercula satu yang menjadi salah satu mamalia terlangka di dunia, dengan populasi alami yang dilindungi di Taman Nasional Ujung Kulon.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card species-card">
                                    <a href="{{ url('/spesies/edelweis-jawa') }}" class="species-img-wrapper">
                                        <img src="{{ asset('images/EdelweissBG1.jpg') }}" alt="Edelweis Jawa">
                                        <span class="click-hint"><i class="bi bi-search me-1"></i>Lihat Detail</span>
                                    </a>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="badge badge-island me-1">JAWA</span>
                                            <span class="badge badge-flora">FLORA</span>
                                        </div>
                                        <h4 class="fw-bold mb-1">
                                            <a href="{{ url('/spesies/edelweis-jawa') }}" class="species-title-link">Edelweis Jawa</a>
                                        </h4>
                                        <p class="scientific-name">Anaphalis javanica</p>
                                        <p class="text-muted small mb-0">
                                            Tumbuhan endemik zona alpina pegunungan tinggi di Jawa yang dijuluki sebagai bunga abadi dan dilarang keras untuk dipetik.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. KALIMANTAN -->
                    <div class="mb-5">
                        <h3 class="fw-bold island-heading">3. Pulau Kalimantan</h3>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card species-card">
                                    <a href="{{ url('/spesies/pesut-mahakam') }}" class="species-img-wrapper">
                                        <img src="{{ asset('images/PesutBG1.jpg') }}" alt="Pesut Mahakam">
                                        <span class="click-hint"><i class="bi bi-search me-1"></i>Lihat Detail</span>
                                    </a>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="badge badge-island me-1">KALIMANTAN</span>
                                            <span class="badge badge-fauna">FAUNA</span>
                                        </div>
                                        <h4 class="fw-bold mb-1">
                                            <a href="{{ url('/spesies/pesut-mahakam') }}" class="species-title-link">Pesut Mahakam</a>
                                        </h4>
                                        <p class="scientific-name">Orcaella brevirostris</p>
                                        <p class="text-muted small mb-0">
                                            Mamalia air tawar langka sejenis lumba-lumba yang hidup di perairan Sungai Mahakam, Kalimantan Timur, dan berstatus kritis.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card species-card">
                                    <a href="{{ url('/spesies/anggrek-hitam-kalimantan') }}" class="species-img-wrapper">
                                        <img src="{{ asset('images/AnggrekHitamBG1.jpg') }}" alt="Anggrek Hitam Kalimantan">
                                        <span class="click-hint"><i class="bi bi-search me-1"></i>Lihat Detail</span>
                                    </a>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="badge badge-island me-1">KALIMANTAN</span>
                                            <span class="badge badge-flora">FLORA</span>
                                        </div>
                                        <h4 class="fw-bold mb-1">
                                            <a href="{{ url('/spesies/anggrek-hitam-kalimantan') }}" class="species-title-link">Anggrek Hitam Kalimantan</a>
                                        </h4>
                                        <p class="scientific-name">Coelogyne pandurata</p>
                                        <p class="text-muted small mb-0">
                                            Spesies anggrek langka dengan ciri khas lidah bunga berwarna hitam pekat yang merupakan maskot flora Provinsi Kalimantan Timur.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. SULAWESI -->
                    <div class="mb-5">
                        <h3 class="fw-bold island-heading">4. Pulau Sulawesi</h3>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card species-card">
                                    <a href="{{ url('/spesies/anoa') }}" class="species-img-wrapper">
                                        <img src="{{ asset('images/AnoaBG1.jpg') }}" alt="Anoa">
                                        <span class="click-hint"><i class="bi bi-search me-1"></i>Lihat Detail</span>
                                    </a>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="badge badge-island me-1">SULAWESI</span>
                                            <span class="badge badge-fauna">FAUNA</span>
                                        </div>
                                        <h4 class="fw-bold mb-1">
                                            <a href="{{ url('/spesies/anoa') }}" class="species-title-link">Anoa</a>
                                        </h4>
                                        <p class="scientific-name">Bubalus depressicornis &amp; Bubalus quarlesi</p>
                                        <p class="text-muted small mb-0">
                                            Satwa endemik Sulawesi yang dikenal sebagai kerbau kerdil, terdiri dari Anoa Dataran Rendah dan Anoa Pegunungan.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card species-card">
                                    <a href="{{ url('/spesies/eboni-sulawesi') }}" class="species-img-wrapper">
                                        <img src="{{ asset('images/PohonEboniSulawesiBG1.jpg') }}" alt="Eboni Sulawesi">
                                        <span class="click-hint"><i class="bi bi-search me-1"></i>Lihat Detail</span>
                                    </a>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="badge badge-island me-1">SULAWESI</span>
                                            <span class="badge badge-flora">FLORA</span>
                                        </div>
                                        <h4 class="fw-bold mb-1">
                                            <a href="{{ url('/spesies/eboni-sulawesi') }}" class="species-title-link">Eboni Sulawesi</a>
                                        </h4>
                                        <p class="scientific-name">Diospyros celebica</p>
                                        <p class="text-muted small mb-0">
                                            Pohon penghasil kayu hitam bernilai tinggi yang menjadi flora identitas Sulawesi Tengah dan dilindungi dari penebangan liar.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 5. PAPUA -->
                    <div class="mb-4">
                        <h3 class="fw-bold island-heading">5. Pulau Papua</h3>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card species-card">
                                    <a href="{{ url('/spesies/burung-cenderawasih') }}" class="species-img-wrapper">
                                        <img src="{{ asset('images/CendrawasihBG1.jpg') }}" alt="Burung Cenderawasih">
                                        <span class="click-hint"><i class="bi bi-search me-1"></i>Lihat Detail</span>
                                    </a>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="badge badge-island me-1">PAPUA</span>
                                            <span class="badge badge-fauna">FAUNA</span>
                                        </div>
                                        <h4 class="fw-bold mb-1">
                                            <a href="{{ url('/spesies/burung-cenderawasih') }}" class="species-title-link">Burung Cenderawasih</a>
                                        </h4>
                                        <p class="scientific-name">Paradisaeidae (Paradisaea apoda &amp; Paradisaea rubra)</p>
                                        <p class="text-muted small mb-0">
                                            Dijuluki sebagai <em>Bird of Paradise</em> karena keindahan bulu pejantannya yang memukau dan menjadi ikon satwa endemik Papua.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card species-card">
                                    <a href="{{ url('/spesies/buah-merah') }}" class="species-img-wrapper">
                                        <img src="{{ asset('images/BuahMerahBG1.jpg') }}" alt="Buah Merah">
                                        <span class="click-hint"><i class="bi bi-search me-1"></i>Lihat Detail</span>
                                    </a>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="badge badge-island me-1">PAPUA</span>
                                            <span class="badge badge-flora">FLORA</span>
                                        </div>
                                        <h4 class="fw-bold mb-1">
                                            <a href="{{ url('/spesies/buah-merah') }}" class="species-title-link">Buah Merah</a>
                                        </h4>
                                        <p class="scientific-name">Pandanus conoideus</p>
                                        <p class="text-muted small mb-0">
                                            Tumbuhan endemik keluarga pandan-pandanan yang tumbuh di dataran tinggi Papua dan kaya akan kandungan antioksidan alami.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- TAB INDIVIDUAL PER PULAU (Otomatis terisi via JavaScript) -->
                <div class="tab-pane fade" id="sumatera" role="tabpanel"></div>
                <div class="tab-pane fade" id="jawa" role="tabpanel"></div>
                <div class="tab-pane fade" id="kalimantan" role="tabpanel"></div>
                <div class="tab-pane fade" id="sulawesi" role="tabpanel"></div>
                <div class="tab-pane fade" id="papua" role="tabpanel"></div>

            </div>

            <!-- Tombol Kembali -->
            <div class="text-center mt-5">
                <a href="{{ url('/') }}" class="btn btn-forest">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sections = document.querySelectorAll('#semua > div');
            const tabIds = ['sumatera', 'jawa', 'kalimantan', 'sulawesi', 'papua'];
            
            tabIds.forEach((id, index) => {
                const targetPane = document.getElementById(id);
                if (targetPane && sections[index]) {
                    targetPane.innerHTML = sections[index].innerHTML;
                }
            });
        });
    </script>

@endsection