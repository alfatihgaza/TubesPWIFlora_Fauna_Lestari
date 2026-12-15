@extends('layouts.master')

@section('title', 'Login Akun - Flora & Fauna Lestari')

@push('styles')
<style>
    .auth-section {
        background: linear-gradient(rgba(110, 53, 17, 0.78), rgba(42, 58, 18, 0.85)), 
                    url("{{ asset('images/BG1.jpg') }}") center/cover no-repeat;
        min-height: calc(100vh - 66px);
        display: flex;
        align-items: center;
        padding: 60px 0;
    }

    .auth-card {
        background-color: #fff9f2;
        border-radius: 4px;
        border-top: 5px solid var(--color-forest);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
        padding: 40px 35px;
    }

    .form-control-custom {
        background-color: #fcf5ec;
        border: 1px solid rgba(110, 53, 17, 0.3);
        border-radius: 2px;
        padding: 10px 14px;
    }

    .form-control-custom:focus {
        background-color: #ffffff;
        border-color: var(--color-forest);
        box-shadow: 0 0 0 0.2rem rgba(89, 121, 40, 0.25);
    }
</style>
@endpush

@section('content')
<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <i class="bi bi-tree-fill fs-1" style="color: var(--color-forest);"></i>
                        <h2 class="fw-bold mt-2 mb-1" style="color: var(--color-brown);">Login Akun</h2>
                        <p class="text-muted small mb-0">
                            Masuk menggunakan akun yang terhubung dengan aplikasi Unity Flora &amp; Fauna
                        </p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success small">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger small mb-3">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ url('/login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold small" style="color: var(--color-brown);">USERNAME</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background-color: var(--color-brown); color: var(--color-cream); border: none;">
                                    <i class="bi bi-person-fill"></i>
                                </span>
                                <input type="text" name="username" id="username" value="{{ old('username') }}" 
                                       class="form-control form-control-custom" placeholder="Masukkan username Anda" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold small" style="color: var(--color-brown);">PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background-color: var(--color-brown); color: var(--color-cream); border: none;">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input type="password" name="password" id="password" 
                                       class="form-control form-control-custom" placeholder="Masukkan password Anda" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-forest w-100 py-2 fw-bold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sekarang
                        </button>
                    </form>

                    <hr class="my-4" style="border-color: rgba(110, 53, 17, 0.2);">

                    <p class="text-center small text-muted mb-0">
                        Belum punya akun? 
                        <a href="{{ url('/register') }}" class="fw-bold text-decoration-none" style="color: var(--color-forest);">
                            Daftar Akun Baru
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection