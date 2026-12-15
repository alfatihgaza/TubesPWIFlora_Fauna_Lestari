@extends('layouts.master')

@section('title', 'Daftar Akun - Flora & Fauna Lestari')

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
            <div class="col-md-7 col-lg-5">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold mb-1" style="color: var(--color-brown);">Buat Akun Baru</h2>
                        <p class="text-muted small mb-0">
                            Satu akun untuk mengakses Web &amp; Aplikasi Game Unity
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger small mb-3">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ url('/register') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small" style="color: var(--color-brown);">NAMA PENGGUNA</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control form-control-custom" placeholder="Masukkan nama pengguna" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small" style="color: var(--color-brown);">USERNAME</label>
                            <input type="text" name="username" value="{{ old('username') }}" class="form-control form-control-custom" placeholder="Masukkan username tanpa spasi" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small" style="color: var(--color-brown);">PASSWORD</label>
                            <input type="password" name="password" class="form-control form-control-custom" placeholder="Minimal 6 karakter" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold small" style="color: var(--color-brown);">KONFIRMASI PASSWORD</label>
                            <input type="password" name="password_confirmation" class="form-control form-control-custom" placeholder="Ulangi password" required>
                        </div>

                        <button type="submit" class="btn btn-forest w-100 py-2 fw-bold">
                            <i class="bi bi-person-plus-fill me-2"></i>Daftar Sekarang
                        </button>
                    </form>

                    <hr class="my-4" style="border-color: rgba(110, 53, 17, 0.2);">

                    <p class="text-center small text-muted mb-0">
                        Sudah memiliki akun? 
                        <a href="{{ url('/login') }}" class="fw-bold text-decoration-none" style="color: var(--color-forest);">
                            Login di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection