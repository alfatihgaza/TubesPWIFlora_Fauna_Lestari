<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Flora & Fauna Dilindungi Indonesia')</title>
    
    <!-- Favicon Website -->
    <link rel="icon" type="image/png" href="{{ asset('images/LogoWeb.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/LogoWeb.png') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts ala Titan Theme -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto+Condensed:wght@400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-brown: #6E3511;
            --color-sage: #91AC67;
            --color-forest: #597928;
            --color-cream: #FCECD8;
        }

        html, body {
            overflow-x: hidden;
        }

        body {
            background-color: var(--color-cream);
            color: #2c241e;
            font-family: 'Open Sans', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, .navbar-brand, .titan-title {
            font-family: 'Roboto Condensed', sans-serif;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        /* Navbar Styling ala Titan */
        .navbar-custom {
            background-color: var(--color-brown);
            padding: 14px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .navbar-custom .navbar-brand {
            color: var(--color-cream);
            font-weight: 700;
            font-size: clamp(1.05rem, 2.5vw, 1.4rem);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand-logo {
            width: 36px;
            height: 36px;
            object-fit: contain;
            border-radius: 6px;
        }

        .navbar-custom .nav-link {
            color: rgba(252, 236, 216, 0.85);
            font-family: 'Roboto Condensed', sans-serif;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-size: 0.95rem;
            margin-left: 15px;
            transition: color 0.3s ease;
        }

        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: var(--color-sage);
        }

        /* Custom Buttons */
        .btn-forest {
            background-color: var(--color-forest);
            color: var(--color-cream);
            border: 2px solid var(--color-forest);
            font-family: 'Roboto Condensed', sans-serif;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 10px 28px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .btn-forest:hover {
            background-color: var(--color-sage);
            border-color: var(--color-sage);
            color: #1f1a14;
        }

        .btn-outline-cream {
            background-color: transparent;
            color: var(--color-cream);
            border: 2px solid var(--color-cream);
            font-family: 'Roboto Condensed', sans-serif;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 10px 28px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .btn-outline-cream:hover {
            background-color: var(--color-cream);
            color: var(--color-brown);
        }

        /* Section Divider ala Titan */
        .section-divider {
            width: 60px;
            height: 3px;
            background-color: var(--color-forest);
            margin: 15px auto 25px auto;
        }

        /* Footer Styling */
        .footer-custom {
            background-color: var(--color-brown);
            color: var(--color-cream);
            padding: 25px 0;
            margin-top: auto;
            border-top: 4px solid var(--color-forest);
        }

        /* Penyesuaian Navbar Mobile */
        @media (max-width: 991.98px) {
            .navbar-custom .navbar-collapse {
                padding-top: 12px;
                margin-top: 10px;
                border-top: 1px solid rgba(252, 236, 216, 0.15);
            }
            .navbar-custom .nav-link {
                margin-left: 0;
                padding: 8px 0;
            }
            .navbar-custom .btn-login-nav {
                width: 100%;
                margin-top: 6px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/LogoWeb.png') }}" alt="Logo Flora &amp; Fauna Lestari" class="navbar-brand-logo">
                <span>FLORA &amp; FAUNA LESTARI</span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('daftar-spesies') ? 'active' : '' }}" href="{{ url('/daftar-spesies') }}" target="_blank">Daftar Spesies</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('data-flora-fauna*') ? 'active' : '' }}" href="{{ url('/data-flora-fauna') }}">Data Flora &amp; Fauna</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Kontak</a>
                    </li>

                    @guest
                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                            <a class="btn btn-forest py-1 px-3 btn-login-nav {{ request()->is('login') ? 'active' : '' }}" href="{{ url('/login') }}" style="font-size: 0.9rem;">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>
                    @else
                        <li class="nav-item dropdown ms-lg-3 mt-2 mt-lg-0">
                            <a class="nav-link dropdown-toggle fw-bold" href="#" role="button" data-bs-toggle="dropdown" style="color: var(--color-sage);">
                                <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->username }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" style="background-color: #fff9f2; border-color: var(--color-brown);">
                                <li>
                                    <form action="{{ url('/logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger fw-semibold">
                                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-custom text-center">
        <div class="container">
            <p class="mb-1 titan-title" style="font-size: 0.95rem;">
                &copy; {{ date('Y') }} Tubes PWI - Flora &amp; Fauna Dilindungi di Indonesia
            </p>
            <small style="color: var(--color-sage);">Dikembangkan menggunakan Laravel &amp; Unity Engine</small>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>