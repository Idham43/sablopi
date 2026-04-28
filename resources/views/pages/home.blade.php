@extends('layouts.app')

@section('title', 'Oddi Design - Streetwear Zine')

@section('content')

{{--
    =====================================================================
    KODE KESELURUHAN - DENGAN FONT JUDUL "JUNK DRAWER"
    =====================================================================
--}}

<style>
    /* 1. Import Font Awesome & Font Judul (Anton) */
    @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css');
    @import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');

    /* 2. Variabel Warna & Font */
    :root {
        --bg-color: #ffffff;
        --text-color: #000000;
        --dark-bg: #000000;
        --light-text: #ffffff;
        --border-color: #e0e0e0;
        
        /* --- PENYESUAIAN FONT --- */
        /* Font Judul tebal dan padat seperti "JUNK DRAWER" */
        --font-headline: 'Anton', sans-serif; 
        /* Font Body tetap menggunakan Helvetica Stack */
        --font-body: "Helvetica Neue", Helvetica, Arial, sans-serif;
    }

    html { scroll-behavior: smooth; }

    body {
        background-color: var(--bg-color);
        color: var(--text-color);
        font-family: var(--font-body);
        font-size: 15px;
        margin: 0;
        padding: 0;
        line-height: 1.5;
    }

    /* 3. Header Situs (Tidak ada perubahan) */
    .site-header {
        background-color: var(--dark-bg);
        color: var(--light-text);
        padding: 10px 20px;
        border-bottom: 1px solid #333;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 1000;
    }
    .site-header .logo-area {
        font-size: 1.5rem;
        font-weight: bold;
        letter-spacing: 0.5px;
    }
    .site-header .logo-area a {
        color: var(--light-text);
        text-decoration: none;
    }
    .main-nav {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
    }
    .main-nav li a {
        color: var(--light-text);
        text-decoration: none;
        padding: 10px 15px;
        display: block;
        font-size: 0.9rem;
        text-transform: uppercase;
        font-weight: bold;
    }
    .main-nav li a:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }
    .hamburger {
        display: none;
        background: none;
        border: none;
        color: var(--light-text);
        font-size: 22px;
        cursor: pointer;
    }
    @media (max-width: 768px) {
        .main-nav { display: none; flex-direction: column; width: 100%; position: absolute; top: 55px; left: 0; background-color: var(--dark-bg); border-top: 1px solid #333; }
        .main-nav.responsive { display: flex; }
        .hamburger { display: block; }
        .main-nav li a { padding: 15px; text-align: center; border-bottom: 1px solid #333; }
        .main-nav li:last-child a { border-bottom: none; }
    }
    
    /* 4. Banner Unggulan (dengan font judul baru) */
    .featured-banner {
        background-color: var(--bg-color);
        color: var(--text-color);
        text-align: center;
        padding: 40px 20px;
        margin-bottom: 20px;
    }
    .featured-banner h2 {
        font-family: var(--font-headline); /* Menggunakan font Anton */
        font-size: 2.8rem; /* Sedikit lebih besar untuk dampak */
        font-weight: 400; /* Anton tidak butuh bold, sudah tebal */
        margin: 0 0 10px 0;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        /* EFEK MIRING SEPERTI GAMBAR */
        transform: skewX(-6deg);
    }
    .featured-banner p {
        font-size: 1.1rem;
        margin: 0 0 20px 0;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
        color: #555;
    }
    .cta-button {
        background-color: var(--dark-bg);
        color: var(--light-text);
        padding: 12px 30px;
        text-decoration: none;
        font-size: 1rem;
        font-weight: bold;
        border: 1px solid var(--dark-bg);
        transition: all 0.3s;
        text-transform: uppercase;
    }
    .cta-button:hover {
        background-color: var(--bg-color);
        color: var(--text-color);
    }

    /* 5. STRUKTUR UTAMA GRID (Tidak ada perubahan) */
    .page-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }
    .main-content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }
    @media (max-width: 992px) {
        .main-content-grid { grid-template-columns: 1fr; }
    }
    .main-feed, .sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* 6. Styling Blok Konten / Widget (dengan font judul baru) */
    .content-block, .widget {
        border: 1px solid var(--border-color);
        padding: 15px;
        background-color: var(--bg-color);
    }
    .block-title {
        font-family: var(--font-headline); /* Menggunakan font Anton */
        font-size: 1.8rem; /* Ukuran font judul widget */
        font-weight: 400;
        text-transform: uppercase;
        border-bottom: 2px solid var(--dark-bg);
        padding-bottom: 8px;
        margin: 0 0 15px 0;
        letter-spacing: 1px;
        /* EFEK MIRING SEPERTI GAMBAR */
        transform: skewX(-6deg);
        display: inline-block; /* Diperlukan agar transform bekerja baik */
        width: auto;
    }
    
    /* 7. Galeri Desain */
    .galeri-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    .galeri-item {
        border: 1px solid var(--border-color);
        cursor: pointer;
        transition: opacity 0.2s;
    }
    .galeri-item:hover { opacity: 0.8; }
    .galeri-item img { width: 100%; display: block; }
    .galeri-item p { text-align: center; padding: 10px; margin: 0; font-size: 0.9rem; font-weight: bold; }

    /* 8. Widget di Sidebar (Tidak ada perubahan signifikan) */
    .fitur-list, .review-list, .faq-list { list-style: none; padding: 0; margin: 0; }
    .fitur-list li { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; font-size: 1rem; }
    .fitur-list svg { width: 24px; height: 24px; stroke: var(--text-color); fill: none; flex-shrink: 0; }
    .review-list li { border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 15px; }
    .review-list li:last-child { border-bottom: none; margin-bottom: 0; }
    .review-list .rating { font-size: 0.9rem; margin-bottom: 5px; color: #f5b301; }
    .review-list p { margin: 0; font-style: italic; font-size: 1rem; }
    .reviews-form { margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 15px; }
    .reviews-form label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 0.9rem; }
    .reviews-form textarea, .reviews-form input { width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid var(--border-color); box-sizing: border-box; font-family: var(--font-body); font-size: 1rem; }
    .reviews-form button { width: 100%; background-color: var(--dark-bg); color: var(--light-text); padding: 12px; border: none; cursor: pointer; transition: all 0.3s; font-weight: bold; }
    .reviews-form button:hover { background-color: #333; }
    .faq-item { border-bottom: 1px solid var(--border-color); }
    .faq-question { font-weight: bold; cursor: pointer; padding: 12px 0; display: flex; justify-content: space-between; align-items: center; }
    .faq-question::after { content: '+'; font-size: 1.5rem; transition: transform 0.3s; }
    .faq-question.active::after { transform: rotate(45deg); }
    .faq-answer { max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out; font-size: 0.95rem; color: #555; }
    .faq-answer p { margin: 0 0 15px 0; }
    .faq-answer.show { max-height: 200px; padding-bottom: 15px; }

    /* 9. Footer & Modal (Tidak ada perubahan) */
    .footer-section { background: var(--dark-bg); color: var(--light-text); padding: 30px 20px; margin-top: 30px; text-align: center; font-size: 0.9rem; }
    .modal, .modal-galeri { display: none; position: fixed; z-index: 1001; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0, 0, 0, 0.8); }
    .modal.active, .modal-galeri.active { display: flex; justify-content: center; align-items: center; padding: 15px; }
    .modal-content { background-color: var(--bg-color); color: var(--text-color); padding: 20px; border: 1px solid var(--border-color); width: 100%; max-width: 500px; position: relative; }
    .modal-close, .modal-galeri-close { color: #555; position: absolute; top: 5px; right: 15px; font-size: 28px; font-weight: bold; cursor: pointer; }
    .modal-galeri-content { margin: auto; display: block; width: auto; max-width: 90%; max-height: 80vh; position: relative; }
    #modalGaleriImg { width: auto; height: auto; max-width: 100%; max-height: 100%; display: block; border: 3px solid #fff; }
    #modalGaleriTitle { font-size: 1rem; color: var(--light-text); text-align: center; margin-top: 10px; font-weight: bold; }
</style>

<div class="page-container">
    <section class="featured-banner">
        <h2>DESAIN BAJU KREASIMU</h2>
        <p>Ekspresikan Dirimu. Bebaskan Desainmu. Kualitas Terbaik.</p>
        <a href="/produk" class="cta-button">Mulai Desain Sekarang</a>
    </section>

    <div class="main-content-grid">
        
        <main class="main-feed">
            <section id="main-gallery" class="content-block">
                <h2 class="block-title">Langsung dari Produksi</h2>
                <div class="galeri-container">
                    @php
                        $images = [
                            ['filename' => 'card1.jpeg', 'title' => 'KAOS STREETART'],
                            ['filename' => 'card2.jpeg', 'title' => 'HOODIE BOLD'],
                            ['filename' => 'card3.jpeg', 'title' => 'T-SHIRT GRAFFITI'],
                            ['filename' => 'card4.jpeg', 'title' => 'KAOS KOMUNITAS'],
                        ];
                    @endphp

                    @foreach ($images as $image)
                        <div class="galeri-item" data-image="img/{{ $image['filename'] }}" data-title="{{ $image['title'] }}">
                            <img src="img/{{ $image['filename'] }}" alt="{{ $image['title'] }}" />
                            <p>{{ $image['title'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Bagian "Tentang Kami" yang baru --}}
            <section id="about-us" class="content-block">
                <h2 class="block-title">Tentang Kami</h2>
                <p>Oddi Design adalah mitra terpercaya Anda untuk mewujudkan ide desain baju ke dalam produk berkualitas tinggi. Kami fokus pada kustomisasi, memungkinkan Anda mengekspresikan diri sepenuhnya melalui pakaian. Dengan pengalaman dan komitmen pada kepuasan pelanggan, kami siap membantu Anda menciptakan streetwear impian Anda.</p>
                <p>Baik untuk personal, komunitas, atau brand, Oddi Design menjamin hasil cetak yang tajam, bahan yang nyaman, dan proses produksi yang efisien. Mari berkreasi bersama kami!</p>
            </section>
            {{-- Akhir Bagian "Tentang Kami" --}}

        </main>

        <aside class="sidebar">
            <div class="widget">
                <h3 class="block-title">KEUNGGULAN KAMI</h3>
                <ul class="fitur-list">
                    <li><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M2.5 20.5l2.793-2.793 1.414 1.414-2.793 2.793a1 1 0 01-1.414-1.414zM14 7l3 3L7 20 4 17l7-10z"></path><path d="M18 6l-1-1a2 2 0 10-2.828 2.828l1 1"></path></svg> <span>Desain Sesuai Keinginanmu</span></li>
                    <li><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg> <span>Jaminan Kualitas Produk</span></li>
                    <li><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg> <span>Pengiriman Tepat Waktu</span></li>
                </ul>
            </div>

            
            <div id="faq" class="widget">
                <h3 class="block-title">Yang Sering Ditanyakan: </h3>
                <div class="faq-list">
                    <div class="faq-item">
                        <div class="faq-question">Gimana cara pesennya?</div>
                        <div class="faq-answer"><p>Langsung aja klik tombol "Mulai Desain Sekarang" di atas atau masuk ke menu Produk.</p></div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">Metode pembayaran apa saja yang tersedia?</div>
                        <div class="faq-answer"><p>Kami terima transfer bank, OVO, GoPay, dan kartu kredit.</p></div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">Berapa lama kaos diproses sampai dikirim?</div>
                        <div class="faq-answer"><p>Proses produksi kami biasanya memakan waktu 3-5 hari kerja setelah pembayaran dikonfirmasi. Setelah itu, kaos kerenmu langsung meluncur ke alamat tujuan!</p></div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">Apakah ada minimal pemesanan?</div>
                        <div class="faq-answer"><p>Tidak ada sama sekali! Mau pesan satu buah untuk diri sendiri atau pesan banyak untuk komunitas, kami siap melayani. Setiap pesanan sama spesialnya buat kami.</p></div>
                    </div>
                </div>
            </div>
        </aside>
    </div>    
</div>    


<div class="modal-galeri" id="modalGaleri">
    <div class="modal-galeri-content">
        <span class="modal-galeri-close" id="modalGaleriClose">&times;</span>
        <img src="" alt="Desain Besar" id="modalGaleriImg" />
        <p id="modalGaleriTitle"></p>
    </div>
</div>

<script>
    // Fungsi untuk toggle navbar di mobile
    function toggleNav() {
        var nav = document.getElementById("mainNav");
        nav.classList.toggle("responsive");
    }

    

    // Fungsi toggle FAQ
    document.querySelectorAll('.faq-question').forEach(q => {
        q.addEventListener('click', () => {
            q.classList.toggle('active');
            q.nextElementSibling.classList.toggle('show');
        });
    });

    // Fungsi untuk modal galeri
    document.querySelectorAll('.galeri-item').forEach(item => {
        item.addEventListener('click', () => {
            document.getElementById('modalGaleriImg').src = item.dataset.image;
            document.getElementById('modalGaleriTitle').textContent = item.dataset.title;
            document.getElementById('modalGaleri').classList.add('active');
        });
    });
    document.getElementById('modalGaleriClose')?.addEventListener('click', () => {
        document.getElementById('modalGaleri').classList.remove('active');
    });
    window.addEventListener('click', e => {
        if (e.target.classList.contains('modal-galeri')) {
            e.target.classList.remove('active');
        }
    });
</script>

@endsection