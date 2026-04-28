<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Oddi Design - Kustomisasi Produk')</title>
    
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{-- CSS Utama --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    @stack('styles')

<style>
    .hamburger {
        display: none; /* Sembunyikan di layar besar */
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
    }

    /* Aturan untuk layar kecil (mobile) */
    @media (max-width: 768px) {
        .main-nav {
            display: none; /* Sembunyikan menu utama */
            flex-direction: column;
            position: absolute;
            top: 70px; /* Sesuaikan dengan tinggi header */
            left: 0;
            width: 100%;
            background-color: #000000ff;
        }
        .main-nav.nav-active {
            display: flex; /* Tampilkan menu jika class 'nav-active' ada */
        }
        .main-nav li {
            margin: 10px 20px;
            text-align: center;
        }
        .hamburger {
            display: block; /* Tampilkan tombol hamburger */
        }
    }
</style>
</head>
<body>

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    {{-- JavaScript Bootstrap (diperlukan untuk komponen lain) --}}
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- JavaScript untuk fungsi toggleNav() kustom Anda --}}
    <script>
        function toggleNav() {
            var nav = document.getElementById('mainNav');
            nav.classList.toggle('nav-active');
        }
    </script>

    @stack('scripts')
</body>
</html>