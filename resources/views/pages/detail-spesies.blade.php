@extends('layouts.master')

@section('title', $spesies['nama'] . ' - Ensiklopedia Flora & Fauna Lestari')

@push('styles')
<style>
    .detail-banner {
        background: linear-gradient(rgba(110, 53, 17, 0.85), rgba(42, 58, 18, 0.88)), 
                    url("{{ asset('images/BG1.jpg') }}") center/cover no-repeat;
        color: var(--color-cream);
        padding: 50px 0;
    }

    /* Panel Kiri (Sampul & Klasifikasi Ilmiah ala E-Book) */
    .ebook-sidebar {
        background-color: #fff9f2;
        border-radius: 4px;
        box-shadow: 0 8px 28px rgba(110, 53, 17, 0.14);
        border-top: 5px solid var(--color-brown);
        overflow: hidden;
    }

    .detail-img-box {
        background-color: #efe2d1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        min-height: 320px;
        border-bottom: 2px solid rgba(110, 53, 17, 0.12);
    }

    .detail-img-box img {
        max-height: 360px;
        width: 100%;
        object-fit: contain;
        border-radius: 3px;
    }

    .taxonomy-table th {
        color: var(--color-brown);
        font-family: 'Roboto Condensed', sans-serif;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        font-size: 0.82rem;
        width: 38%;
        background-color: #fcf5ec;
        border-color: rgba(110, 53, 17, 0.12);
    }

    .taxonomy-table td {
        color: #2c241e;
        font-size: 0.88rem;
        background-color: #fff9f2;
        border-color: rgba(110, 53, 17, 0.12);
    }

    /* Panel Kanan (Halaman Pembaca E-Book) */
    .ebook-reader {
        background-color: #fffdf9;
        border-radius: 4px;
        box-shadow: 0 8px 28px rgba(110, 53, 17, 0.14);
        border-top: 5px solid var(--color-forest);
        padding: 40px 45px;
    }

    .ebook-chapter {
        margin-bottom: 32px;
        padding-bottom: 24px;
        border-bottom: 1px dashed rgba(110, 53, 17, 0.25);
    }

    .ebook-chapter:last-of-type {
        border-bottom: none;
        margin-bottom: 15px;
        padding-bottom: 0;
    }

    .ebook-chapter-title {
        color: var(--color-brown);
        font-weight: 700;
        font-size: 1.25rem;
        border-left: 4px solid var(--color-forest);
        padding-left: 12px;
        margin-bottom: 14px;
    }

    .ebook-paragraph {
        color: #352c25;
        font-size: 0.98rem;
        line-height: 1.9;
        text-align: justify;
        margin-bottom: 14px;
    }

    .ebook-paragraph:last-child {
        margin-bottom: 0;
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

    @media (max-width: 576px) {
        .ebook-reader {
            padding: 25px 20px;
        }
        .ebook-paragraph {
            text-align: left;
        }
    }
</style>
@endpush

@section('content')
<section class="detail-banner">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2" style="font-size: 0.9rem;">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--color-sage);">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/daftar-spesies') }}" class="text-decoration-none" style="color: var(--color-sage);">Daftar Spesies</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $spesies['nama'] }}</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge" style="background-color: rgba(252, 236, 216, 0.18); color: var(--color-cream); letter-spacing: 1.5px;">
                <i class="bi bi-book-half me-1"></i>ENSIKLOPEDIA DIGITAL
            </span>
        </div>
        <h1 class="fw-bold mb-1">{{ $spesies['nama'] }}</h1>
        <p class="fst-italic mb-0" style="color: var(--color-sage); font-size: 1.1rem;">{{ $spesies['ilmiah'] }}</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-start">
            
            <!-- Kolom Kiri: Gambar Spesies & Tabel Klasifikasi Ilmiah -->
            <div class="col-lg-4">
                <div class="ebook-sidebar">
                    <div class="detail-img-box">
                        <img src="{{ asset($spesies['gambar']) }}" alt="{{ $spesies['nama'] }}">
                    </div>
                    <div class="p-4">
                        <div class="mb-3">
                            <span class="badge badge-island me-1">PULAU {{ strtoupper($spesies['pulau']) }}</span>
                            @if ($spesies['kategori'] === 'FAUNA')
                                <span class="badge badge-fauna">FAUNA</span>
                            @else
                                <span class="badge badge-flora">FLORA</span>
                            @endif
                        </div>

                        <h5 class="fw-bold mb-3" style="color: var(--color-brown); font-size: 1rem;">
                            <i class="bi bi-diagram-3-fill me-2" style="color: var(--color-forest);"></i>Klasifikasi Ilmiah
                        </h5>

                        <table class="table table-bordered table-sm taxonomy-table mb-0">
                            <tbody>
                                @foreach ($spesies['taksonomi'] as $tingkat => $nilai)
                                    <tr>
                                        <th>{{ $tingkat }}</th>
                                        <td class="{{ in_array($tingkat, ['Genus', 'Spesies']) ? 'fst-italic' : '' }}">{{ $nilai }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Halaman E-Book Deskripsi Lengkap -->
            <div class="col-lg-8">
                <div class="ebook-reader">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pb-3 mb-4" style="border-bottom: 2px solid var(--color-brown);">
                        <div>
                            <small class="text-uppercase fw-bold" style="color: var(--color-forest); letter-spacing: 1.5px;">
                                Lembar Monograf Spesies Nusantara
                            </small>
                            <h2 class="fw-bold mb-0" style="color: var(--color-brown);">{{ $spesies['nama'] }}</h2>
                        </div>
                        <span class="badge bg-secondary-subtle text-dark border px-3 py-2">
                            <i class="bi bi-journal-bookmark-fill me-1" style="color: var(--color-brown);"></i>4 Bab Pembahasan
                        </span>
                    </div>

                    <div class="alert py-2 px-3 small fw-semibold mb-4" style="background-color: rgba(145, 172, 103, 0.25); border-left: 4px solid var(--color-forest); color: #2c241e;">
                        <i class="bi bi-shield-fill-exclamation me-2" style="color: var(--color-brown);"></i>Status Konservasi: {{ $spesies['status'] }}
                    </div>

                    <!-- Isi Bab E-Book -->
                    @foreach ($spesies['bab'] as $bab)
                        <div class="ebook-chapter">
                            <h3 class="ebook-chapter-title">{{ $bab['judul'] }}</h3>
                            @foreach ($bab['isi'] as $paragraf)
                                <p class="ebook-paragraph">{{ $paragraf }}</p>
                            @endforeach
                        </div>
                    @endforeach

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-4 mt-4" style="border-top: 2px solid rgba(110, 53, 17, 0.15);">
                        <a href="{{ url('/daftar-spesies') }}" class="btn btn-forest">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Spesies
                        </a>
                        <small class="text-muted fst-italic">Ensiklopedia Flora &amp; Fauna Lestari</small>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection