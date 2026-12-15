@extends('layouts.master')

@section('title', 'Kontak & Tim Pengembang - Flora & Fauna Lestari')

@push('styles')
<style>
    .contact-banner {
        background: linear-gradient(rgba(110, 53, 17, 0.85), rgba(42, 58, 18, 0.88)), 
                    url("{{ asset('images/BG1.jpg') }}") center/cover no-repeat;
        color: var(--color-cream);
        padding: 70px 0 60px 0;
        text-align: center;
    }

    .section-heading {
        border-left: 4px solid var(--color-forest);
        padding-left: 14px;
        color: var(--color-brown);
        margin-bottom: 28px;
    }

    /* Kartu Biodata Anggota Kelompok */
    .member-card {
        background-color: #fff9f2;
        border: none;
        border-radius: 4px;
        border-top: 5px solid var(--color-forest);
        box-shadow: 0 6px 22px rgba(110, 53, 17, 0.12);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        overflow: hidden;
    }

    .member-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(110, 53, 17, 0.2);
    }

    .member-photo-box {
        background-color: #efe2d1;
        padding: 28px 20px 20px 20px;
        text-align: center;
        border-bottom: 1px solid rgba(110, 53, 17, 0.12);
    }

    .member-photo {
        width: 135px;
        height: 135px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid var(--color-brown);
        box-shadow: 0 4px 12px rgba(42, 58, 18, 0.2);
        background-color: #fffdf9;
    }

    .badge-role {
        background-color: var(--color-brown);
        color: var(--color-cream);
        font-family: 'Roboto Condensed', sans-serif;
        letter-spacing: 0.8px;
        font-size: 0.78rem;
        padding: 5px 12px;
        border-radius: 2px;
        text-transform: uppercase;
    }

    .bio-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .bio-list li {
        padding: 9px 0;
        border-bottom: 1px dashed rgba(110, 53, 17, 0.18);
        font-size: 0.92rem;
        color: #2c241e;
    }

    .bio-list li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .bio-label {
        font-family: 'Roboto Condensed', sans-serif;
        text-transform: uppercase;
        font-size: 0.78rem;
        letter-spacing: 0.8px;
        color: var(--color-forest);
        font-weight: 700;
        display: block;
        margin-bottom: 2px;
    }

    .email-link {
        color: var(--color-brown);
        text-decoration: none;
        font-weight: 600;
        word-break: break-all;
        transition: color 0.2s ease;
    }

    .email-link:hover {
        color: var(--color-forest);
        text-decoration: underline;
    }

    /* Kolom Besar Sumber Rujukan */
    .reference-box {
        background-color: #fffdf9;
        border-radius: 4px;
        border-top: 5px solid var(--color-brown);
        box-shadow: 0 8px 28px rgba(110, 53, 17, 0.14);
        padding: 38px 42px;
    }

    .reference-item {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 16px 0;
        border-bottom: 1px dashed rgba(110, 53, 17, 0.22);
    }

    .reference-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .ref-number {
        flex-shrink: 0;
        width: 32px;
        height: 32px;
        background-color: var(--color-forest);
        color: var(--color-cream);
        font-family: 'Roboto Condensed', sans-serif;
        font-weight: 700;
        border-radius: 3px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        margin-top: 2px;
    }

    .ref-text {
        color: #352c25;
        font-size: 0.95rem;
        line-height: 1.75;
        margin: 0;
    }

    @media (max-width: 576px) {
        .reference-box {
            padding: 25px 20px;
        }
    }
</style>
@endpush

@section('content')

    <!-- Header Banner -->
    <section class="contact-banner">
        <div class="container">
            <p class="mb-2" style="font-family: 'Roboto Condensed', sans-serif; letter-spacing: 3px; color: var(--color-sage); text-transform: uppercase;">
                Tubes PWI — Flora &amp; Fauna Dilindungi di Indonesia
            </p>
            <h1 class="fw-bold mb-3">Kontak Tim Pengembang &amp; Sumber Rujukan</h1>
            <p class="mx-auto mb-0" style="max-width: 680px; color: rgba(252, 236, 216, 0.9);">
                Profil tim penyusun proyek aplikasi web dan referensi ilmiah yang digunakan dalam penyusunan ensiklopedia flora dan fauna Nusantara.
            </p>
        </div>
    </section>

    <!-- Konten Utama -->
    <section class="py-5">
        <div class="container">

            <!-- BAGIAN 1: BIODATA TIM PENGEMBANG (3 ANGGOTA) -->
            <div class="mb-5">
                <h3 class="fw-bold section-heading">Tim Pengembang Proyek (3 Anggota)</h3>

                @php
                    // Silakan sesuaikan data nama file foto, nama, NIM, jobdesk, dan email anggota di bawah ini
                    $anggotaKelompok = [
                        [
                            'foto'    => 'images/anggota1.jpg',
                            'nama'    => 'Gaza Orluq Al Fatih',
                            'nim'     => '707082400095',
                            'kelas'   => 'D4SM-48-04',
                            'jobdesk' => 'Web Developer (Laravel, Routing & UI Ensiklopedia)',
                            'email'   => 'gazaorluqalfatih@student.telkomuniversity.ac.id',
                        ],
                        [
                            'foto'    => 'images/anggota2.jpg',
                            'nama'    => 'Muhammad Rifki Nawawi',
                            'nim'     => '7070824500112',
                            'kelas'   => 'D4SM-48-04',
                            'jobdesk' => 'Unity AR Developer',
                            'email'   => 'muhammadrifkinawawi@student.telkomuniversity.ac.id',
                        ],
                        [
                            'foto'    => 'images/anggota3.jpg',
                            'nama'    => 'Raihan Muhammad JIryan',
                            'nim'     => '707082400009',
                            'kelas'   => 'D4SM-48-04',
                            'jobdesk' => 'Asset 3D Flora Fauna Designer',
                            'email'   => 'raihanmuhammadjiryandata-flora-fauna.blade.php@student.telkomuniversity.ac.id',
                        ],
                    ];
                @endphp

                <div class="row g-4">
                    @foreach ($anggotaKelompok as $index => $anggota)
                        <div class="col-lg-4 col-md-6">
                            <div class="card member-card">
                                <div class="member-photo-box">
                                    <img 
                                        src="{{ asset($anggota['foto']) }}" 
                                        alt="Foto {{ $anggota['nama'] }}" 
                                        class="member-photo mb-3"
                                        onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($anggota['nama']) }}&background=6E3511&color=FCECD8&size=256&bold=true';"
                                    >
                                    <div>
                                        <span class="badge-role">Anggota {{ $index + 1 }}</span>
                                    </div>
                                    <h4 class="fw-bold mt-2 mb-0" style="color: var(--color-brown);">
                                        {{ $anggota['nama'] }}
                                    </h4>
                                </div>

                                <div class="card-body p-4">
                                    <ul class="bio-list">
                                        <li>
                                            <span class="bio-label"><i class="bi bi-person-badge-fill me-1"></i> NIM</span>
                                            {{ $anggota['nim'] }}
                                        </li>
                                        <li>
                                            <span class="bio-label"><i class="bi bi-mortarboard-fill me-1"></i> Kelas</span>
                                            {{ $anggota['kelas'] }}
                                        </li>
                                        <li>
                                            <span class="bio-label"><i class="bi bi-briefcase-fill me-1"></i> Jobdesk</span>
                                            {{ $anggota['jobdesk'] }}
                                        </li>
                                        <li>
                                            <span class="bio-label"><i class="bi bi-envelope-at-fill me-1"></i> Email Universitas</span>
                                            <a href="mailto:{{ $anggota['email'] }}" class="email-link">
                                                {{ $anggota['email'] }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- BAGIAN 2: SATU KOLOM BESAR SUMBER RUJUKAN -->
            <div class="mt-5">
                <h3 class="fw-bold section-heading">Daftar Sumber Rujukan Naskah Deskripsi Spesies</h3>
                
                <div class="reference-box">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pb-3 mb-3" style="border-bottom: 2px solid rgba(110, 53, 17, 0.15);">
                        <div>
                            <small class="text-uppercase fw-bold" style="color: var(--color-forest); letter-spacing: 1.5px;">
                                Referensi &amp; Kepustakaan Ilmiah
                            </small>
                            <h4 class="fw-bold mb-0" style="color: var(--color-brown);">
                                Sumber Data Ensiklopedia Flora &amp; Fauna Nusantara
                            </h4>
                        </div>
                        <span class="badge px-3 py-2" style="background-color: rgba(145, 172, 103, 0.25); color: #2c241e; border: 1px solid var(--color-forest);">
                            <i class="bi bi-journal-check me-1" style="color: var(--color-brown);"></i>5 Sumber Utama
                        </span>
                    </div>

                    <div class="reference-item">
                        <div class="ref-number">1</div>
                        <p class="ref-text">
                            <strong>Wikipedia Bahasa Indonesia &amp; Wikipedia Bahasa Inggris</strong> — Artikel taksonomi, morfologi, dan persebaran untuk <em>Panthera tigris sumatrae</em>, <em>Rafflesia arnoldii</em>, <em>Rhinoceros sondaicus</em>, <em>Anaphalis javanica</em>, <em>Orcaella brevirostris</em>, <em>Coelogyne pandurata</em>, <em>Bubalus depressicornis</em>, <em>Bubalus quarlesi</em>, <em>Diospyros celebica</em>, <em>Paradisaeidae</em>, dan <em>Pandanus conoideus</em>.
                        </p>
                    </div>

                    <div class="reference-item">
                        <div class="ref-number">2</div>
                        <p class="ref-text">
                            <strong>IUCN Red List of Threatened Species</strong> — Data status keterancaman global (<em>Critically Endangered</em>, <em>Endangered</em>, <em>Vulnerable</em>) dan tren populasi alami satwa serta tumbuhan dilindungi.
                        </p>
                    </div>

                    <div class="reference-item">
                        <div class="ref-number">3</div>
                        <p class="ref-text">
                            <strong>Kementerian Lingkungan Hidup dan Kehutanan (KLHK) RI</strong> — Peraturan Menteri LHK Nomor P.106/MENLHK/SETJEN/KUM.1/12/2018 tentang Jenis Tumbuhan dan Satwa yang Dilindungi serta profil taman nasional Indonesia (TN Ujung Kulon, TN Gunung Leuser, TN Kerinci Seblat, TN Lore Lindu, dan CA Kersik Luway).
                        </p>
                    </div>

                    <div class="reference-item">
                        <div class="ref-number">4</div>
                        <p class="ref-text">
                            <strong>Yayasan Konservasi RASI (Rare Aquatic Species of Indonesia)</strong> — Data ekologi, populasi, dan ancaman konservasi Pesut Mahakam (<em>Orcaella brevirostris</em>) di Sungai Mahakam, Kalimantan Timur.
                        </p>
                    </div>

                    <div class="reference-item">
                        <div class="ref-number">5</div>
                        <p class="ref-text">
                            <strong>Balai Penelitian dan Pengembangan Lingkungan Hidup dan Kehutanan (BP2LHK) &amp; LIPI (BRIN)</strong> — Publikasi botani mengenai ekologi <em>Rafflesia arnoldii</em>, <em>Diospyros celebica</em> (Eboni Sulawesi), serta kandungan fitokimia <em>Pandanus conoideus</em> (Buah Merah Papua).
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tombol Kembali -->
            <div class="text-center mt-5">
                <a href="{{ url('/') }}" class="btn btn-forest">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
                </a>
            </div>

        </div>
    </section>

@endsection