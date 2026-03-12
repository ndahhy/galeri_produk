<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom Theme Pink & Toska - No White Version */
        :root {
            --pink: #fb80c0;
            --toska: #99ded6;
            --gradasi: linear-gradient(135deg, #fb80c0 0%, #99ded6 100%);
            --gelap-transparan: rgba(0, 0, 0, 0.15);
        }

        body {
            /* Menghilangkan warna putih dan menggantinya dengan gradasi full */
            background: var(--gradasi) fixed !important;
            color: #2c3e50; /* Warna teks gelap yang elegan di atas warna cerah */
            min-height: 100vh;
        }

        .navbar {
            /* Navbar transparan gelap agar gradasi tetap terlihat */
            background-color: var(--gelap-transparan) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            font-weight: 800;
            color: #ffffff !important;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        /* Tombol Logout */
        .btn-danger {
            background-color: rgba(220, 53, 69, 0.8);
            border: none;
            color: white;
        }

        .btn-danger:hover {
            background-color: #a63d40;
        }

        /* Alert styling - tanpa background putih */
        .alert-success {
            background-color: rgba(255, 255, 255, 0.3);
            border: 1px solid var(--toska);
            color: #1a4d46;
        }

        .alert-danger {
            background-color: rgba(255, 182, 193, 0.4);
            border: 1px solid var(--pink);
            color: #721c24;
        }

        /* Container utama transparan (Glassmorphism) */
        .main-content {
            background-color: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
        }

        .nav-link {
            color: #ffffff !important;
            font-weight: 500;
        }

        .nav-link:hover {
            opacity: 0.8;
        }

        /* Menyesuaikan teks di dalam content jika ada */
        h1, h2, h3, h4, label, strong {
            color: #2c3e50;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('products.index') }}">GALERI PRODUK</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                @auth
                    <li class="nav-item">
                        <span class="nav-link text-white me-3">Halo, <strong>{{ Auth::user()->name }}</strong> <small class="opacity-75">({{ Auth::user()->role }})</small></span>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm px-4 rounded-pill">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link ms-lg-2" href="{{ route('register') }}">Register</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success shadow-sm border-0">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger shadow-sm border-0">{{ session('error') }}</div>
    @endif

    <div class="main-content p-4 rounded-4 shadow-sm">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>