<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Dashboard | @yield('title', 'Oddi Design')</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome (untuk ikon) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    {{-- Google Fonts - Poppins (sesuaikan jika Anda punya font lain) --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
        }
        #sidebar {
            min-height: 100vh;
            background-color: #343a40; /* Dark background */
            color: #ffffff;
            padding-top: 20px;
            width: 250px; /* Lebar sidebar */
            position: fixed;
            top: 0;
            left: 0;
            transition: all 0.3s;
            z-index: 1030; /* Di atas konten, di bawah navbar fixed jika ada */
        }
        #sidebar.collapsed { /* Kelas untuk sidebar saat diciutkan */
            width: 80px;
        }
        #sidebar.collapsed .list-group-item span {
            display: none;
        }
        #sidebar.collapsed .list-group-item {
            justify-content: center;
        }
        #sidebar .list-group-item {
            background-color: transparent;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        #sidebar .list-group-item:hover,
        #sidebar .list-group-item.active {
            background-color: #007bff; /* Primary color for active/hover */
            color: #ffffff;
            border-radius: 5px;
        }
        #sidebar .list-group-item i {
            width: 20px; /* Lebar ikon tetap */
        }
        #content {
            margin-left: 250px; /* Sesuaikan dengan lebar sidebar */
            padding: 20px;
            padding-top: 80px; /* PENTING: Padding atas untuk menghindari navbar menutupi konten */
        }
        #content.collapsed { /* Margin konten saat sidebar diciutkan */
            margin-left: 80px;
        }
        #navbar-admin {
            margin-left: 0px; /* Sesuaikan dengan lebar sidebar */
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
            z-index: 1020; /* Di bawah sidebar */
            position: fixed; /* Jadikan navbar tetap di atas */
            width: calc(100% - 250px); /* Lebar navbar disesuaikan dengan sidebar */
            top: 0;
            left: 250px;
            transition: all 0.3s;
        }
        #navbar-admin.collapsed {
            width: calc(100% - 80px);
            left: 80px;
        }
        .navbar-brand {
            font-weight: 700;
            color: #343a40 !important;
        }
        .navbar-admin .nav-link {
            color: #343a40 !important;
        }
        .card-header {
            font-weight: 600;
        }
        .card-text-white .card-header, .card-text-white .card-body {
            color: white !important;
        }
        .hamburger-btn { /* Gaya untuk tombol hamburger */
            background-color: transparent;
            border: none;
            color: #343a40;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0 15px;
        }

        /* Responsif untuk sidebar dan konten */
        @media (max-width: 768px) {
            #sidebar {
                left: -250px; /* Sembunyikan sidebar di luar layar secara default di mobile */
                width: 250px; /* Lebar penuh saat dibuka */
            }
            #sidebar.show { /* Tampilkan sidebar saat aktif */
                left: 0;
            }
            #sidebar.collapsed { /* Untuk mobile, perkecil saat diciutkan */
                width: 80px;
                left: 0; /* Tetap terlihat saat diciutkan di mobile */
            }
            #sidebar.collapsed .list-group-item span {
                display: none;
            }
            #sidebar.collapsed .list-group-item {
                justify-content: center;
            }

            #content {
                margin-left: 0; /* Content mengisi penuh di mobile */
                padding-top: 60px; /* Sesuaikan padding untuk navbar mobile */
            }
            #content.collapsed {
                margin-left: 0; /* Tidak ada perubahan margin di mobile saat diciutkan */
            }

            #navbar-admin {
                margin-left: 0; /* Navbar mengisi penuh di mobile */
                width: 100%;
                left: 0;
            }
            #navbar-admin .navbar-brand {
                font-size: 1.2rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Navbar Admin (Header) --}}
    <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="navbar-admin">
        <div class="container-fluid">
            <button class="hamburger-btn d-lg-none" id="sidebarToggleMobile"> {{-- Tombol Hamburger untuk Mobile --}}
                <i class="fas fa-bars"></i>
            </button>
            <button class="hamburger-btn d-none d-lg-inline-block" id="sidebarToggleDesktop"> {{-- Tombol Hamburger untuk Desktop --}}
                <i class="fas fa-bars"></i>
            </button>
            <a class="navbar-brand me-auto" href="{{ route('admin.dashboard') }}">Oddi Design Admin</a> {{-- me-auto untuk push ke kiri --}}
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name ?? 'Admin' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            {{-- Link ke profil admin jika ada --}}
                            {{-- <li><a class="dropdown-item" href="{{ route('profil') }}">Profil Saya</a></li> --}}
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Sidebar Navigasi --}}
    <div id="sidebar">
        <div class="d-flex flex-column align-items-center mb-4">
            <h4 class="text-white">Admin Panel</h4>
            <hr class="w-75 bg-light">
        </div>
        <div class="list-group list-group-flush">
            <a href="{{ route('admin.dashboard') }}" class="list-group-item {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="list-group-item {{ Request::routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="fas fa-receipt"></i> <span>Pesanan</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="list-group-item {{ Request::routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="fas fa-tshirt"></i> <span>Produk</span>
            </a>
            {{-- Tambahkan link untuk manajemen desain jika sudah siap --}}
            {{-- <a href="{{ route('admin.designs.index') }}" class="list-group-item {{ Request::routeIs('admin.designs.*') ? 'active' : '' }}">
                <i class="fas fa-paint-brush"></i> <span>Desain</span>
            </a> --}}
            {{-- Tambahkan link untuk manajemen pengguna jika diperlukan --}}
            {{-- <a href="{{ route('admin.users.index') }}" class="list-group-item {{ Request::routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> <span>Pengguna</span>
            </a> --}}
        </div>
    </div>

    {{-- Konten Utama --}}
    <div id="content">
        @yield('content')
    </div>

    {{-- Bootstrap JS Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            const navbarAdmin = document.getElementById('navbar-admin');
            const sidebarToggleDesktop = document.getElementById('sidebarToggleDesktop');
            const sidebarToggleMobile = document.getElementById('sidebarToggleMobile');

            // Fungsi untuk toggle sidebar
            function toggleSidebar() {
                sidebar.classList.toggle('collapsed');
                content.classList.toggle('collapsed');
                navbarAdmin.classList.toggle('collapsed');
            }

            // Event listener untuk tombol desktop
            if (sidebarToggleDesktop) {
                sidebarToggleDesktop.addEventListener('click', toggleSidebar);
            }

            // Event listener untuk tombol mobile
            if (sidebarToggleMobile) {
                sidebarToggleMobile.addEventListener('click', function() {
                    sidebar.classList.toggle('show'); // Gunakan kelas 'show' untuk tampilan mobile
                });
            }

            // Tutup sidebar mobile jika diklik di luar (opsional, bisa ditambah overlay)
            // document.addEventListener('click', function(e) {
            //     if (!sidebar.contains(e.target) && !sidebarToggleMobile.contains(e.target) && sidebar.classList.contains('show')) {
            //         sidebar.classList.remove('show');
            //     }
            // });

            // Inisialisasi status sidebar berdasarkan lebar layar
            function initSidebarStatus() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.add('collapsed'); // Default perkecil di mobile
                    content.classList.remove('collapsed'); // Pastikan content mengisi penuh
                    navbarAdmin.classList.remove('collapsed');
                } else {
                    sidebar.classList.remove('collapsed'); // Default normal di desktop
                    content.classList.remove('collapsed');
                    navbarAdmin.classList.remove('collapsed');
                }
            }
            initSidebarStatus();
            window.addEventListener('resize', initSidebarStatus); // Sesuaikan saat resize
        });
    </script>
    @stack('scripts')
</body>
</html>