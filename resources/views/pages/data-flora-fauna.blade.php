@extends('layouts.master')

@section('title', 'Data Progres Flora & Fauna - ' . $user->name)

@push('styles')
<style>
    .progress-banner {
        background: linear-gradient(rgba(110, 53, 17, 0.85), rgba(42, 58, 18, 0.88)), 
                    url("{{ asset('images/BG1.jpg') }}") center/cover no-repeat;
        color: var(--color-cream);
        padding: 65px 0 55px 0;
        text-align: center;
    }

    .stat-card {
        background-color: #fff9f2;
        border-radius: 4px;
        border-top: 4px solid var(--color-forest);
        box-shadow: 0 5px 18px rgba(110, 53, 17, 0.12);
        padding: 22px 24px;
        height: 100%;
    }

    .stat-value {
        font-family: 'Roboto Condensed', sans-serif;
        font-size: 2rem;
        font-weight: 700;
        color: var(--color-brown);
        line-height: 1.1;
    }

    .stat-label {
        font-family: 'Roboto Condensed', sans-serif;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.82rem;
        color: var(--color-forest);
        font-weight: 700;
    }

    .progress-wrapper {
        background-color: #fffdf9;
        border-radius: 4px;
        box-shadow: 0 6px 24px rgba(110, 53, 17, 0.12);
        border-left: 5px solid var(--color-brown);
        padding: 24px 28px;
    }

    .species-progress-card {
        background-color: #fff9f2;
        border: none;
        border-radius: 4px;
        box-shadow: 0 4px 15px rgba(110, 53, 17, 0.1);
        overflow: hidden;
        height: 100%;
        transition: transform 0.25s ease;
    }

    .species-progress-card:hover {
        transform: translateY(-4px);
    }

    .species-progress-card.locked {
        opacity: 0.78;
        background-color: #f6ede1;
    }

    .thumb-box {
        height: 180px;
        background-color: #efe2d1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
        position: relative;
    }

    .thumb-box img {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
    }

    .thumb-box.locked img {
        filter: grayscale(85%);
    }

    .status-pill-done {
        position: absolute;
        top: 10px;
        right: 10px;
        background-color: var(--color-forest);
        color: var(--color-cream);
        font-family: 'Roboto Condensed', sans-serif;
        font-size: 0.76rem;
        letter-spacing: 0.8px;
        padding: 4px 10px;
        border-radius: 2px;
    }

    .status-pill-pending {
        position: absolute;
        top: 10px;
        right: 10px;
        background-color: #7d6d5f;
        color: #fff;
        font-family: 'Roboto Condensed', sans-serif;
        font-size: 0.76rem;
        letter-spacing: 0.8px;
        padding: 4px 10px;
        border-radius: 2px;
    }
</style>
@endpush

@section('content')

    <!-- Header Banner -->
    <section class="progress-banner">
        <div class="container">
            <p class="mb-2" style="font-family: 'Roboto Condensed', sans-serif; letter-spacing: 3px; color: var(--color-sage); text-transform: uppercase;">
                Rekapitulasi Hasil Belajar AR &amp; Kuis Unity
            </p>
            <h1 class="fw-bold mb-2">Data Progres Flora &amp; Fauna</h1>
            <p class="mx-auto mb-0" style="max-width: 680px; color: rgba(252, 236, 216, 0.9);">
                Menampilkan riwayat cerita yang telah diselesaikan serta perolehan poin kuis milik akun <strong>{{ $user->name }}</strong> (<code>@ {{ $user->username }}</code>).
            </p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">

            <!-- Ringkasan Statistik Pemain -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-label mb-1"><i class="bi bi-book-fill me-1"></i> Story Terbaca</div>
                        <div class="stat-value">{{ $totalSelesai }} <span class="fs-5 text-muted fw-normal">/ {{ $totalSpesies }} Spesies</span></div>
                        <small class="text-muted">Disinkronkan dari Scene Result Unity</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card" style="border-top-color: var(--color-brown);">
                        <div class="stat-label mb-1"><i class="bi bi-trophy-fill me-1"></i> Total Poin Kuis</div>
                        <div class="stat-value">{{ number_format($totalPoin) }} <span class="fs-5 text-muted fw-normal">Poin</span></div>
                        <small class="text-muted">Akumulasi poin jawaban benar</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-label mb-1"><i class="bi bi-graph-up-arrow me-1"></i> Tingkat Ketuntasan</div>
                        <div class="stat-value">{{ $persentase }}%</div>
                        <small class="text-muted">{{ $persentase == 100 ? 'Seluruh ensiklopedia telah dituntaskan!' : 'Selesaikan semua story di aplikasi AR' }}</small>
                    </div>
                </div>
            </div>

            <!-- Progress Bar Keseluruhan -->
            <div class="progress-wrapper mb-5">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold" style="color: var(--color-brown);">Progres Eksplorasi Nusantara</span>
                    <span class="fw-bold" style="color: var(--color-forest);">{{ $totalSelesai }} dari {{ $totalSpesies }} Story Selesai ({{ $persentase }}%)</span>
                </div>
                <div class="progress" style="height: 16px; background-color: #eadbc8;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                         role="progressbar" 
                         style="width: {{ $persentase }}%; background-color: var(--color-forest);" 
                         aria-valuenow="{{ $persentase }}" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                    </div>
                </div>
            </div>

            <!-- Daftar Kartu Progres 10 Spesies -->
            <h3 class="fw-bold mb-4" style="border-left: 4px solid var(--color-forest); padding-left: 14px; color: var(--color-brown);">
                Rincian Story &amp; Skor Kuis Per Spesies
            </h3>

            <div class="row g-4">
                @foreach ($daftarProgres as $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="card species-progress-card {{ $item['is_completed'] ? '' : 'locked' }}">
                            <div class="thumb-box {{ $item['is_completed'] ? '' : 'locked' }}">
                                <img src="{{ asset($item['gambar']) }}" alt="{{ $item['nama'] }}">
                                @if ($item['is_completed'])
                                    <span class="status-pill-done"><i class="bi bi-check-circle-fill me-1"></i>SELESAI DIBACA</span>
                                @else
                                    <span class="status-pill-pending"><i class="bi bi-lock-fill me-1"></i>BELUM DIBACA</span>
                                @endif
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-2">
                                    <span class="badge" style="background-color: var(--color-brown);">{{ strtoupper($item['pulau']) }}</span>
                                    <span class="badge" style="background-color: {{ $item['kategori'] === 'FAUNA' ? 'var(--color-forest)' : 'var(--color-sage)' }}; color: {{ $item['kategori'] === 'FAUNA' ? '#FCECD8' : '#1f1a14' }};">
                                        {{ $item['kategori'] }}
                                    </span>
                                </div>

                                <h5 class="fw-bold mb-3" style="color: var(--color-brown);">{{ $item['nama'] }}</h5>

                                @if ($item['is_completed'])
                                    <div class="p-3 rounded mb-3" style="background-color: #fcf5ec; border-left: 3px solid var(--color-forest);">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span class="text-muted">Skor Kuis:</span>
                                            <strong style="color: var(--color-brown);">{{ $item['quiz_score'] }} Poin</strong>
                                        </div>
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span class="text-muted">Jawaban Benar:</span>
                                            <strong>{{ $item['correct_answers'] }} / {{ $item['total_questions'] }} Soal</strong>
                                        </div>
                                        <div class="d-flex justify-content-between small">
                                            <span class="text-muted">Terakhir Diselesaikan:</span>
                                            <span>{{ $item['updated_at'] }}</span>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-muted small mb-3">
                                        Baca cerita dan selesaikan kuis <strong>{{ $item['nama'] }}</strong> pada aplikasi Unity AR untuk membuka catatan progres ini.
                                    </p>
                                @endif

                                <a href="{{ url('/spesies/' . $item['slug']) }}" class="btn btn-sm btn-forest w-100">
                                    <i class="bi bi-book-half me-1"></i>Baca Monograf Spesies
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

@endsection