@extends('layouts.master')

@section('title', 'Tutorial Aplikasi - Flora & Fauna Lestari')

@push('styles')
<style>
    .tutorial-header {
        background: linear-gradient(rgba(110, 53, 17, 0.85), rgba(42, 58, 18, 0.88)), 
                    url("{{ asset('images/BG1.jpg') }}") center/cover no-repeat;
        color: var(--color-cream);
        padding: 60px 0;
        text-align: center;
    }

    .step-card {
        background-color: #fff9f2;
        border-left: 5px solid var(--color-forest);
        border-radius: 4px;
        padding: 25px 30px;
        box-shadow: 0 4px 15px rgba(110, 53, 17, 0.08);
        height: 100%;
    }

    .step-number {
        display: inline-block;
        background-color: var(--color-brown);
        color: var(--color-cream);
        font-family: 'Roboto Condensed', sans-serif;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 2px;
        margin-bottom: 12px;
        letter-spacing: 1px;
    }
</style>
@endpush

@section('content')
<section class="tutorial-header">
    <div class="container">
        <h1 class="fw-bold mb-2">Tutorial Penggunaan Aplikasi</h1>
        <p class="mb-0" style="color: rgba(252, 236, 216, 0.9);">
            Panduan lengkap cara mendaftar akun, login, hingga menggunakan fitur pembelajaran AR di aplikasi Flora &amp; Fauna Lestari.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: var(--color-brown);">Cara Penggunaan Aplikasi</h3>
            <div class="section-divider"></div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="step-card">
                    <span class="step-number">1. DAFTAR AKUN &amp; LOGIN</span>
                    <h4 class="fw-bold" style="color: var(--color-brown);">Masuk Menggunakan Akun Terdaftar</h4>
                    <p class="text-muted mb-0" style="line-height: 1.7;">
                        Buat akun terlebih dahulu melalui halaman <strong>Register</strong> di website ini (atau panel akun), lalu masukkan <em>username</em> dan <em>password</em> Anda pada panel <strong>Login</strong> saat membuka aplikasi untuk menjalankan permainan.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="step-card">
                    <span class="step-number">2. START READING</span>
                    <h4 class="fw-bold" style="color: var(--color-brown);">Memulai Progress Membaca</h4>
                    <p class="text-muted mb-0" style="line-height: 1.7;">
                        Pilih menu <strong>Start Reading</strong> pada halaman utama aplikasi untuk memulai sesi dan progress membaca informasi flora dan fauna dilindungi dari awal.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="step-card">
                    <span class="step-number">3. CONTINUE (STORY LIST)</span>
                    <h4 class="fw-bold" style="color: var(--color-brown);">Melanjutkan Progress ke Daftar Spesies</h4>
                    <p class="text-muted mb-0" style="line-height: 1.7;">
                        Gunakan menu <strong>Continue</strong> untuk melanjutkan progress membaca informasi singkat dari setiap spesies yang akan mengarahkan Anda ke halaman daftar spesies (<strong>Story List</strong>).
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="step-card">
                    <span class="step-number">4. DESKRIPSI SPESIES</span>
                    <h4 class="fw-bold" style="color: var(--color-brown);">Membaca Informasi Lengkap Spesies</h4>
                    <p class="text-muted mb-0" style="line-height: 1.7;">
                        Pilih salah satu spesies flora atau fauna pada daftar untuk masuk ke halaman <strong>Deskripsi Spesies</strong>, di mana Anda dapat membaca deskripsi lengkap mengenai spesies tersebut.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="step-card">
                    <span class="step-number">5. KAMERA AR</span>
                    <h4 class="fw-bold" style="color: var(--color-brown);">Menampilkan Objek 3D Secara Langsung</h4>
                    <p class="text-muted mb-0" style="line-height: 1.7;">
                        Tekan tombol <strong>Kamera AR</strong> untuk membuka kamera dan menampilkan objek 3D spesies secara langsung di layar perangkat Anda.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="step-card">
                    <span class="step-number">6. SELESAI (RESULT)</span>
                    <h4 class="fw-bold" style="color: var(--color-brown);">Ringkasan Hasil &amp; Sinkronisasi Web</h4>
                    <p class="text-muted mb-0" style="line-height: 1.7;">
                        Setelah selesai mengeksplorasi objek 3D, tekan tombol <strong>Selesai</strong> untuk melihat ringkasan hasil pembelajaran Anda di halaman <strong>Result</strong> yang juga otomatis tersimpan ke akun Anda di website ini.
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ url('/') }}" class="btn btn-forest">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
            </a>
        </div>
    </div>
</section>
@endsection