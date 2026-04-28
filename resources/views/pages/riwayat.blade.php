@extends('layouts.app')

@section('title', 'Riwayat Pesanan Anda')

@section('content')
<div class="container py-5">
    {{-- Judul Halaman --}}
    <h2 class="mb-5 text-center text-md-start animate__animated animate__fadeInDown">
        <i class="fa-solid fa-receipt me-3 text-primary-emphasis fa-lg"></i> Riwayat Pesanan Anda
    </h2>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeIn" role="alert">
            <i class="fa-solid fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Loop Melalui Setiap Pesanan --}}
    @forelse($orders as $order)
        <div class="card shadow-lg mb-5 border-0 rounded-4 animate__animated animate__fadeInUp order-card">
            {{-- Bagian Header Kartu Pesanan --}}
            <div class="card-header bg-gradient-primary text-white p-4 rounded-top-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <div class="mb-3 mb-md-0">
                    <h5 class="mb-1 text-white">
                        ORDER ID #<span class="fw-bold">{{ $order->order_id_unik }}</span>
                    </h5>
                    <small class="opacity-75 text-white-50">
                        <i class="fa-regular fa-calendar-alt me-1"></i> Tanggal Pesan: {{ $order->created_at->format('d F Y H:i') }}
                    </small>
                </div>
                <div class="text-md-end">
                    <span class="text-uppercase fw-light d-block mb-1 text-white-75">Total Pembayaran</span>
                    <strong class="fs-4 text-white">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>

            {{-- Bagian Isi Kartu Pesanan --}}
            <div class="card-body p-4 p-md-5">
                {{-- Status Pesanan --}}
                <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom-secondary">
                    <h6 class="mb-0 text-dark-emphasis"><i class="fa-solid fa-tags me-2"></i> Status Pesanan:</h6>
                    <span class="badge rounded-pill fs-6 py-2 px-3 
                        @if($order->status == 'Menunggu Pembayaran') bg-warning text-dark 
                        @elseif($order->status == 'Diproses') bg-info text-dark
                        @elseif($order->status == 'Dikirim') bg-secondary 
                        @elseif($order->status == 'Selesai') bg-success 
                        @elseif($order->status == 'Dibatalkan') bg-danger 
                        @else bg-primary @endif">
                        {{ $order->status }}
                    </span>
                </div>

                {{-- Detail Produk dalam Pesanan --}}
                <h6 class="mb-3 text-dark-emphasis"><i class="fa-solid fa-boxes-stacked me-2"></i> Item-item Pesanan:</h6>
                @foreach($order->items as $item)
                    <div class="d-flex align-items-start mb-3 pb-3 border-bottom-item">
                        <div class="item-preview-thumb-wrapper flex-shrink-0 me-3">
                            {{-- GAMBAR ITEM BISA DIKLIK UNTUK MODAL PRATINJAU DESAIN --}}
                            <a href="#" class="d-inline-block item-img-link" 
                               data-bs-toggle="modal" data-bs-target="#itemDesignPreviewModal" 
                               data-front-src="{{ asset('storage/' . $item->design_preview_front) }}" 
                               data-back-src="{{ asset('storage/' . $item->design_preview_back) }}">
                                <img src="{{ asset('storage/' . ($item->design_preview_front ?: $item->design_preview_back ?: 'img/placeholder.png')) }}"
                                     alt="Desain {{ $item->product_name }}"
                                     class="img-fluid rounded-3 item-preview-thumb"
                                     loading="lazy">
                                <span class="view-detail-overlay">
                                    <i class="fa-solid fa-search-plus"></i> Lihat Detail Desain
                                </span>
                            </a>
                        </div>
                        <div class="flex-grow-1">
                            <p class="mb-1 fw-bold text-dark fs-6">{{ $item->product_name }}</p>
                            {{-- DETAIL JUMLAH, UKURAN, WARNA KE BAWAH --}}
                            <div class="text-muted small mb-1 item-details-vertical">
                                <p class="mb-0"><i class="fa-solid fa-cube me-1"></i> Jumlah: <span class="fw-medium">{{ $item->quantity }}</span></p>
                                <p class="mb-0"><i class="fa-solid fa-ruler-combined me-1"></i> Ukuran: <span class="fw-medium">{{ $item->size }}</span></p>
                                <p class="mb-0"><i class="fa-solid fa-palette me-1"></i> Warna: <span class="fw-medium">{{ $item->color }}</span></p>
                            </div>
                            <p class="mb-0 text-muted small mt-2">Harga Satuan: <span class="fw-bold text-dark">Rp {{ number_format($item->price, 0, ',', '.') }}</span></p>
                            <p class="mb-0 fw-bold mt-1 text-success">Total Item: Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                            @if($item->notes)
                                <p class="mb-0 text-dark-emphasis small mt-2"><i class="fa-solid fa-sticky-note me-1"></i> Catatan: <span class="fst-italic">{{ $item->notes }}</span></p>
                            @endif
                        </div>
                    </div>
                @endforeach
                
                {{-- Bagian Unggah Bukti Pembayaran (Hanya jika status 'Menunggu Pembayaran') --}}
                @if($order->status == 'Menunggu Pembayaran')
                    <hr class="my-4 border-top-secondary">
                    <h6 class="mb-3 text-dark-emphasis"><i class="fa-solid fa-cloud-arrow-up me-2"></i> Unggah Bukti Pembayaran Anda:</h6>
                    <div class="alert alert-info alert-primary-subtle border-primary-subtle text-dark small" role="alert">
                        <i class="fa-solid fa-circle-info me-2"></i> Mohon segera unggah bukti pembayaran agar pesanan Anda dapat segera diproses. Pastikan file jelas.
                    </div>
                    <form action="{{ route('upload.bukti', $order->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="input-group mb-3 custom-file-upload">
                            <input type="file" name="bukti_pembayaran" class="form-control @error('bukti_pembayaran') is-invalid @enderror" id="buktiPembayaranFile-{{ $order->id }}" required>
                            <label class="input-group-text" for="buktiPembayaranFile-{{ $order->id }}"><i class="fa-solid fa-file-arrow-up me-2"></i> Pilih File</label>
                            <button type="submit" class="btn btn-success"><i class="fa-solid fa-paper-plane me-2"></i> Kirim Bukti</button>
                        </div>
                        <small class="text-muted d-block mb-3"><i class="fa-solid fa-circle-exclamation me-1"></i> Format: JPG, PNG, PDF | Maksimal: 2MB</small>
                        @error('bukti_pembayaran')
                            <div class="invalid-feedback d-block animate__animated animate__shakeX">{{ $message }}</div>
                        @enderror
                    </form>
                @endif
                
                {{-- Tampilkan bukti yang sudah diupload (Tombol -> Modal) --}}
                @if($order->bukti_pembayaran)
                    <hr class="my-4 border-top-secondary">
                    <h6 class="mb-3 text-dark-emphasis"><i class="fa-solid fa-image me-2"></i> Bukti Pembayaran Terunggah:</h6>
                    <p class="text-muted small">
                        <i class="fa-solid fa-info-circle me-1"></i> Klik tombol di bawah untuk melihat bukti pembayaran Anda.
                    </p>
                    {{-- Tombol Lihat Bukti Pembayaran yang memicu Modal --}}
                    <button class="btn btn-outline-info btn-sm action-button bukti-view-button" type="button" 
                            data-bs-toggle="modal" data-bs-target="#buktiModal" 
                            data-img-src="{{ asset('storage/' . $order->bukti_pembayaran) }}">
                        <i class="fa-solid fa-eye me-1"></i> Lihat Bukti Pembayaran
                    </button>
                    
                    @if($order->status != 'Selesai' && $order->status != 'Dibatalkan')
                        <small class="text-muted d-block mt-3"><i class="fa-solid fa-hourglass-half me-1 text-info"></i> Bukti pembayaran Anda sedang dalam proses verifikasi.</small>
                    @endif
                @endif

                {{-- Opsi Lain (Tindakan Lanjutan) --}}
                <div class="mt-4 pt-4 border-top-secondary text-end d-flex flex-wrap justify-content-end align-items-center gap-2">
                    @if($order->status == 'Menunggu Pembayaran')
                        <form action="{{ route('cancel.order', $order->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm action-button animate__animated animate__pulse" onclick="return confirm('Anda yakin ingin membatalkan pesanan ini? Aksi ini tidak dapat dibatalkan.')">
                                <i class="fa-solid fa-times-circle me-1"></i> Batalkan Pesanan
                            </button>
                        </form>
                    @endif
                    {{-- Tombol untuk menampilkan/menyembunyikan detail lengkap pesanan --}}
                    <button class="btn btn-outline-primary btn-sm action-button order-detail-toggle-btn" type="button" data-bs-toggle="collapse" data-bs-target="#orderDetailCollapse-{{ $order->id }}" aria-expanded="false" aria-controls="orderDetailCollapse-{{ $order->id }}">
                        <i class="fa-solid fa-chevron-down me-1 toggle-icon"></i> Detail Pesanan
                    </button>
                </div>

                {{-- Area Detail Pesanan yang Bisa Di-toggle (Collapse) --}}
                <div class="collapse mt-4" id="orderDetailCollapse-{{ $order->id }}">
                    <div class="card card-body bg-white border shadow-sm rounded-3 p-4">
                        <h6 class="mb-4 text-dark-emphasis border-bottom pb-2"><i class="fa-solid fa-info-circle me-2"></i> Ringkasan Detail Pesanan</h6>
                        
                        {{-- Ringkasan Pembayaran --}}
                        <div class="row mb-3 detail-row">
                            <div class="col-sm-5 text-muted fw-semibold">Subtotal Produk:</div>
                            <div class="col-sm-7 fw-bold text-dark">Rp {{ number_format($order->total_amount - $order->shipping_cost, 0, ',', '.') }}</div>
                        </div>
                        <div class="row mb-3 detail-row">
                            <div class="col-sm-5 text-muted fw-semibold">Biaya Pengiriman:</div>
                            <div class="col-sm-7 fw-bold text-dark">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</div>
                        </div>
                        <div class="row mb-4 detail-row border-top pt-2">
                            <div class="col-sm-5 text-muted fw-semibold">Total Pesanan:</div>
                            <div class="col-sm-7 fw-bold text-primary fs-5">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                        </div>

                        <h6 class="mb-3 text-dark-emphasis border-bottom pb-2"><i class="fa-solid fa-user-circle me-2"></i> Informasi Pengguna & Pengiriman</h6>
                        <div class="row mb-2 detail-row">
                            <div class="col-sm-5 text-muted fw-semibold">Nama Penerima:</div>
                            <div class="col-sm-7 fw-bold text-dark">{{ $order->customer_name }}</div>
                        </div>
                        <div class="row mb-2 detail-row">
                            <div class="col-sm-5 text-muted fw-semibold">Nomor Telepon:</div>
                            <div class="col-sm-7 text-dark">{{ $order->customer_phone }}</div>
                        </div>
                        <div class="row mb-2 detail-row">
                            <div class="col-sm-5 text-muted fw-semibold">Alamat Lengkap:</div>
                            <div class="col-sm-7 text-dark">{{ $order->customer_address }}</div>
                        </div>
                        <div class="row mb-2 detail-row">
                            <div class="col-sm-5 text-muted fw-semibold">Kota:</div>
                            <div class="col-sm-7 text-dark">{{ $order->city }}</div>
                        </div>
                        <div class="row mb-2 detail-row">
                            <div class="col-sm-5 text-muted fw-semibold">Metode Pembayaran:</div>
                            <div class="col-sm-7 text-dark fw-bold payment-method-display">
                                {{-- Menampilkan metode pembayaran berdasarkan string yang disimpan di DB --}}
                                @php
                                    $paymentMethodName = trim(strip_tags($order->payment_method)); // Ambil teksnya saja, buang tag HTML jika ada
                                    $iconClass = 'fa-solid fa-credit-card'; // Default icon
                                    if (Str::contains($paymentMethodName, 'BCA Transfer', true)) {
                                        $iconClass = 'fa-solid fa-building-columns'; // Bank icon for BCA
                                    } elseif (Str::contains($paymentMethodName, 'GoPay', true)) {
                                        $iconClass = 'fa-solid fa-wallet'; // Wallet icon for GoPay
                                    } elseif (Str::contains($paymentMethodName, 'DANA', true)) {
                                        $iconClass = 'fa-solid fa-wallet'; // Wallet icon for DANA
                                    } elseif (Str::contains($paymentMethodName, 'QRIS', true)) {
                                        $iconClass = 'fa-solid fa-qrcode'; // QR code icon for QRIS
                                    }
                                @endphp
                                <i class="{{ $iconClass }} me-1"></i> {{ $paymentMethodName }}
                            </div>
                        </div>
                        @if($order->resi_pengiriman)
                        <div class="row mb-2 detail-row">
                            <div class="col-sm-5 text-muted fw-semibold">Nomor Resi Pengiriman:</div>
                            <div class="col-sm-7 fw-bold text-success">{{ $order->resi_pengiriman }} <i class="fa-solid fa-truck-fast ms-1"></i></div>
                        </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    @empty
        {{-- Pesan Jika Tidak Ada Riwayat Pesanan --}}
        <div class="text-center p-5 border rounded-3 bg-light shadow-sm animate__animated animate__fadeIn">
            <h4 class="mb-3 text-dark"><i class="fa-solid fa-box-open me-2 text-info"></i> Anda belum memiliki riwayat pesanan.</h4>
            <p class="text-muted mb-4">Semua pesanan Anda yang telah selesai akan muncul di sini. Ayo, buat desain pertama Anda!</p>
            <a href="{{ route('produk') }}" class="btn btn-lg btn-primary animate__animated animate__pulse animate__infinite">
                <i class="fa-solid fa-plus-circle me-2"></i> Mulai Belanja Sekarang
            </a>
        </div>
    @endforelse
</div>

{{-- MODAL UNTUK MELIHAT GAMBAR ITEM YANG DIPESAN (DENGAN TOGGLE DEPAN/BELAKANG) --}}
<div class="modal fade" id="itemDesignPreviewModal" tabindex="-1" aria-labelledby="itemDesignPreviewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-3">
      <div class="modal-header bg-primary text-white rounded-top-3">
        <h5 class="modal-title" id="itemDesignPreviewModalLabel"><i class="fa-solid fa-tshirt me-2"></i> Pratinjau Desain Item</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center p-4">
        <div class="item-design-preview-container mb-3">
            <img src="" class="img-fluid rounded shadow-sm" id="modalItemDesignImage" alt="Pratinjau Desain">
        </div>
        
        {{-- Tombol Depan/Belakang di dalam modal --}}
        <div class="btn-group" role="group" aria-label="Toggle Design View">
            <button type="button" class="btn btn-outline-primary active" id="btnShowFrontDesign">Depan</button>
            <button type="button" class="btn btn-outline-primary" id="btnShowBackDesign">Belakang</button>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Modal untuk View Bukti Pembayaran (MODAL TERPISAH) --}}
<div class="modal fade" id="buktiModal" tabindex="-1" aria-labelledby="buktiModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-3">
      <div class="modal-header bg-primary text-white rounded-top-3">
        <h5 class="modal-title" id="buktiModalLabel"><i class="fa-solid fa-receipt me-2"></i> Bukti Pembayaran</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center p-4">
        <img src="" class="img-fluid rounded shadow-sm" id="modalBuktiImage" alt="Bukti Pembayaran">
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Logika untuk Modal Bukti Pembayaran
        const buktiModal = document.getElementById('buktiModal');
        if (buktiModal) {
            buktiModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget; // Tombol "Lihat Bukti Pembayaran"
                const imgSrc = button.getAttribute('data-img-src');
                const modalImage = buktiModal.querySelector('#modalBuktiImage');
                modalImage.src = imgSrc;
            });
        }

        // Logika untuk Modal Gambar Item yang Dipesan (DENGAN TOGGLE DEPAN/BELAKANG)
        const itemDesignPreviewModal = document.getElementById('itemDesignPreviewModal');
        if (itemDesignPreviewModal) {
            const modalItemDesignImage = itemDesignPreviewModal.querySelector('#modalItemDesignImage');
            const btnShowFrontDesign = itemDesignPreviewModal.querySelector('#btnShowFrontDesign');
            const btnShowBackDesign = itemDesignPreviewModal.querySelector('#btnShowBackDesign');

            let currentFrontSrc = '';
            let currentBackSrc = '';

            itemDesignPreviewModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget; // Tombol <a> yang diklik (gambar item)
                currentFrontSrc = button.getAttribute('data-front-src');
                currentBackSrc = button.getAttribute('data-back-src');

                // Tampilkan desain depan secara default saat modal terbuka
                modalItemDesignImage.src = currentFrontSrc;
                btnShowFrontDesign.classList.add('active');
                btnShowBackDesign.classList.remove('active');

                // Sembunyikan tombol 'Belakang' jika tidak ada desain belakang (atau jika sama dengan depan/placeholder)
                // Membandingkan dengan placeholder.png dan juga jika front dan back src-nya sama
                if (!currentBackSrc || currentBackSrc.includes('placeholder.png') || currentBackSrc === currentFrontSrc) {
                    btnShowBackDesign.style.display = 'none';
                } else {
                    btnShowBackDesign.style.display = 'inline-block'; // Tampilkan lagi jika ada
                }
            });

            btnShowFrontDesign.addEventListener('click', function() {
                modalItemDesignImage.src = currentFrontSrc;
                btnShowFrontDesign.classList.add('active');
                btnShowBackDesign.classList.remove('active');
            });

            btnShowBackDesign.addEventListener('click', function() {
                modalItemDesignImage.src = currentBackSrc;
                btnShowBackDesign.classList.add('active');
                btnShowFrontDesign.classList.remove('active');
            });
        }

        // Logika untuk mengelola ikon panah pada tombol "Detail Pesanan"
        document.querySelectorAll('.order-detail-toggle-btn').forEach(button => {
            const collapseTargetId = button.dataset.bsTarget;
            const collapseElement = document.querySelector(collapseTargetId);
            const toggleIcon = button.querySelector('.toggle-icon');

            if (collapseElement.classList.contains('show')) {
                toggleIcon.classList.remove('fa-chevron-down');
                toggleIcon.classList.add('fa-chevron-up');
            }

            collapseElement.addEventListener('show.bs.collapse', function () {
                toggleIcon.classList.remove('fa-chevron-down');
                toggleIcon.classList.add('fa-chevron-up');
            });

            collapseElement.addEventListener('hide.bs.collapse', function () {
                toggleIcon.classList.remove('fa-chevron-up');
                toggleIcon.classList.add('fa-chevron-down');
            });
        });
    });
</script>
@endpush

@push('styles')
<style>
    /* Import Google Font (contoh: Poppins) - tambahkan di layout.app jika global */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

    :root {
        --bs-primary: #007bff;
        --bs-primary-rgb: 0, 123, 255;
        --bs-primary-emphasis: #004085; /* Darker primary for emphasis */
        --bs-secondary: #6c757d;
        --bs-secondary-rgb: 108, 117, 125;
        --bs-dark-emphasis: #212529; /* Darker text for emphasis */
        --bs-info: #17a2b8;
        --bs-warning: #ffc107;
        --bs-success: #28a745;
        --bs-danger: #dc3545;
        --bs-light: #f0f2f5; /* Updated lighter background */
        --bs-gray-200: #e9ecef;
        --bs-gray-300: #dee2e6;
    }

    body {
        background-color: var(--bs-light); /* Warna latar belakang yang lebih lembut */
        font-family: 'Poppins', sans-serif; /* Terapkan font Poppins */
        color: #343a40; /* Warna teks default */
    }

    .container {
        max-width: 960px; /* Batasi lebar kontainer utama */
    }

    h2 {
        font-weight: 800; /* Extra bold for main titles */
        color: var(--bs-dark-emphasis);
        margin-bottom: 3.5rem !important; /* Spasi bawah lebih besar */
    }
    h6 {
        font-weight: 600;
    }

    /* Card Styling */
    .card {
        transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        border: none; /* Hilangkan border card default */
        box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.08) !important; /* Shadow lebih halus */
        border-radius: 1rem !important; /* Border radius yang lebih besar */
    }

    .card:hover.order-card {
        transform: translateY(-0.5rem); /* Efek angkat saat hover */
        box-shadow: 0 1rem 2.5rem rgba(0,0,0,0.15) !important; /* Bayangan lebih jelas saat hover */
    }

    /* Card Header Styling */
    .card-header {
        border-bottom: none;
        padding: 1.5rem 2rem !important; /* Padding yang lebih lega */
        border-radius: 1rem 1rem 0 0 !important; /* Sudut atas membulat */
    }
    .bg-gradient-primary {
        background: linear-gradient(135deg, var(--bs-primary) 0%, #0056b3 100%);
    }
    .bg-gradient-info {
        background: linear-gradient(135deg, var(--bs-info) 0%, #138496 100%);
    }
    .bg-gradient-warning {
        background: linear-gradient(135deg, var(--bs-warning) 0%, #e0a800 100%);
    }
    .bg-gradient-success {
        background: linear-gradient(135deg, var(--bs-success) 0%, #218838 100%);
    }
    .bg-gradient-danger {
        background: linear-gradient(135deg, var(--bs-danger) 0%, #bd2130 100%);
    }

    /* Pastikan teks di header tetap putih meskipun ada gradien */
    .card-header h5, .card-header strong, .card-header small, .card-header span {
        color: white !important;
    }

    /* Badge Status */
    .badge {
        font-weight: 700; /* Lebih tebal */
        padding: 0.7em 1.2em; /* Padding lebih besar */
        font-size: 0.95em; /* Ukuran teks badge sedikit lebih besar */
        min-width: 140px; /* Memberikan lebar minimum agar tidak terlalu kecil */
        text-align: center;
        text-transform: uppercase; /* Huruf kapital */
        letter-spacing: 0.5px; /* Sedikit spasi huruf */
    }

    /* Item Preview Thumbnails */
    .item-preview-thumb-wrapper {
        position: relative; /* Penting untuk overlay */
        width: 200px; /* Ukuran konsisten untuk pembungkus gambar */
        height: 200px;
        border: 5px solid var(--bs-gray-300);
        border-radius: 0.5rem;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fff;
        padding: 0.25rem;
        cursor: pointer;
    }
    .item-preview-thumb {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.2s ease, opacity 0.2s ease;
    }
    .item-img-link {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        width: 100%;
        text-decoration: none; /* Hilangkan garis bawah link */
    }

    /* Overlay untuk menunjukkan gambar bisa diklik */
    .view-detail-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.6); /* Warna overlay */
        color: white;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        opacity: 0; /* Awalnya sembunyi */
        transition: opacity 0.3s ease;
        font-size: 0.8rem;
        text-align: center;
        padding: 5px;
        border-radius: 0.5rem;
    }
    .view-detail-overlay .fa-search-plus {
        font-size: 1.5rem;
        margin-bottom: 5px;
    }
    .item-preview-thumb-wrapper:hover .view-detail-overlay {
        opacity: 1; /* Tampilkan saat hover */
    }
    .item-preview-thumb-wrapper:hover .item-preview-thumb {
        transform: scale(1.1); /* Zoom gambar sedikit saat hover */
        opacity: 0.8; /* Sedikit transparan */
    }


    /* Item details vertical alignment */
    .item-details-vertical p {
        margin-bottom: 0.2rem !important; /* Reduce margin between vertical items */
    }


    /* Custom Borders */
    .border-bottom-secondary {
        border-bottom: 1px solid var(--bs-gray-200) !important; /* Border yang lebih halus */
    }
    .border-bottom-item {
        border-bottom: 1px dashed var(--bs-gray-300) !important; /* Border putus-putus untuk item produk */
    }

    /* Custom File Upload */
    .custom-file-upload .input-group-text {
        background-color: var(--bs-primary);
        color: white;
        border: 1px solid var(--bs-primary);
        transition: background-color 0.2s ease;
    }
    .custom-file-upload .input-group-text:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }
    .custom-file-upload .form-control[type="file"] {
        border: 1px solid var(--bs-gray-300);
        border-right: none;
        border-radius: 0.375rem 0 0 0.375rem; /* Only left side rounded */
    }
    .custom-file-upload .btn-success {
        border-radius: 0 0.375rem 0.375rem 0; /* Only right side rounded */
    }

    /* Action Buttons */
    .action-button {
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        transition: all 0.2s ease-in-out;
    }
    .action-button:hover {
        filter: brightness(1.1); /* Sedikit cerah saat hover */
        transform: translateY(-2px);
    }
    .btn-danger {
        background-color: var(--bs-danger);
        border-color: var(--bs-danger);
    }
    .btn-outline-primary {
        color: var(--bs-primary);
        border-color: var(--bs-primary);
    }
    .btn-outline-primary:hover {
        background-color: var(--bs-primary);
        color: white;
    }
    .btn-outline-info {
        color: var(--bs-info);
        border-color: var(--bs-info);
    }
    .btn-outline-info:hover {
        background-color: var(--bs-info);
        color: white;
    }


    /* Detail Collapse Section */
    .collapse.show .card-body {
        border-top: 1px solid var(--bs-gray-200); /* Border atas saat terbuka */
        padding-top: 1.5rem !important;
    }
    .detail-row .col-sm-5 {
        color: var(--bs-secondary) !important;
        font-weight: 500;
    }
    .detail-row .col-sm-7 {
        color: var(--bs-dark-emphasis) !important;
        font-weight: 600;
    }
    .detail-row:not(:last-child) {
        border-bottom: 1px dashed var(--bs-gray-200); /* Border dashed antar baris detail */
        padding-bottom: 0.5rem;
        margin-bottom: 0.5rem !important;
    }
    .payment-method-display img { /* Style untuk gambar ikon pembayaran jika ada */
        max-height: 20px; /* Ukuran ikon pembayaran */
        vertical-align: middle;
        margin-right: 5px;
    }


    /* Modal Styling */
    .modal-content {
        border-radius: 1rem !important; /* Sudut membulat untuk modal */
    }
    .modal-header {
        background: linear-gradient(135deg, var(--bs-primary), #0056b3);
        color: white;
        border-bottom: none;
        border-radius: 1rem 1rem 0 0 !important;
    }
    .modal-title {
        font-weight: 600;
    }
    .btn-close-white {
        filter: invert(1) grayscale(100%) brightness(200%); /* Membuat tombol close putih */
    }

    /* Placeholder for no orders */
    .text-center.p-5.border.rounded-3.bg-light {
        box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.05);
        border: 1px solid var(--bs-gray-200) !important;
        padding: 3rem !important; /* Padding lebih besar */
        border-radius: 1rem !important;
    }
    .text-center.p-5.border.rounded-3.bg-light h4 {
        color: var(--bs-primary-emphasis);
        font-weight: 700;
    }
    .animate__animated.animate__pulse.animate__infinite {
        animation-duration: 2s; /* Durasi animasi pulse */
    }

    /* Custom classes for specific border-top colors */
    .border-top-secondary { border-top: 1px solid var(--bs-gray-200) !important; }

    /* For animation library (e.g., Animate.css) */
    .animate__animated {
        --animate-duration: 0.8s;
        --animate-delay: 0.5s;
    }

    /* Icon rotation for collapse button */
    .order-detail-toggle-btn .toggle-icon {
        transition: transform 0.3s ease;
    }
    .order-detail-toggle-btn[aria-expanded="true"] .toggle-icon {
        transform: rotate(180deg);
    }
    /* Icon for bukti toggle button is removed */


    /* Responsiveness */
    @media (max-width: 767.98px) {
        .card-header, .card-body {
            padding: 1.5rem !important;
        }
        h2 {
            font-size: 1.75rem;
            margin-bottom: 2rem !important;
        }
        .badge {
            min-width: unset; /* Hapus min-width di mobile */
            font-size: 0.8em;
        }
        .item-preview-thumb-wrapper {
            width: 70px;
            height: 70px;
        }
        .action-button {
            width: 100%; /* Tombol penuh lebar di mobile */
        }
        .d-flex.flex-wrap.justify-content-end.align-items-center.gap-2 {
            justify-content: center !important; /* Tombol di tengah */
        }
    }
</style>
@endpush