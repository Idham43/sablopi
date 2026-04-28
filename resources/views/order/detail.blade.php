@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->order_id_unik)

@section('content')
<div class="container py-5">
    <h2 class="mb-5 text-center text-md-start">
        <i class="fa-solid fa-file-invoice me-2"></i> Detail Pesanan <span class="text-primary">#{{ $order->order_id_unik }}</span>
    </h2>

    <div class="card shadow-lg mb-5 border-0 rounded-4">
        <div class="card-header bg-primary text-white p-4 rounded-top-4">
            <h5 class="mb-0">Informasi Umum Pesanan</h5>
        </div>
        <div class="card-body p-4 p-md-5">
            <div class="row mb-3">
                <div class="col-md-4 text-muted">Nomor Pesanan</div>
                <div class="col-md-8 fw-bold">{{ $order->order_id_unik }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4 text-muted">Tanggal Pesan</div>
                <div class="col-md-8">{{ $order->created_at->format('d F Y H:i') }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4 text-muted">Total Pembayaran</div>
                <div class="col-md-8 fs-5 fw-bold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4 text-muted">Status Pesanan</div>
                <div class="col-md-8">
                    <span class="badge rounded-pill fs-6 py-2 px-3 
                        @if($order->status == 'Menunggu Pembayaran') bg-warning text-dark 
                        @elseif($order->status == 'Diproses') bg-info text-dark
                        @elseif($order->status == 'Dikirim') bg-secondary 
                        @elseif($order->status == 'Selesai') bg-success 
                        @elseif($order->status == 'Dibatalkan') bg-danger 
                        @else bg-secondary @endif">
                        {{ $order->status }}
                    </span>
                </div>
            </div>
            {{-- Tambahkan informasi lain seperti Alamat Pengiriman, Metode Pembayaran jika ada di model Order --}}
            @if($order->shipping_address)
            <div class="row mb-3">
                <div class="col-md-4 text-muted">Alamat Pengiriman</div>
                <div class="col-md-8">{{ $order->shipping_address }}</div>
            </div>
            @endif
            @if($order->payment_method)
            <div class="row mb-3">
                <div class="col-md-4 text-muted">Metode Pembayaran</div>
                <div class="col-md-8">{{ $order->payment_method }}</div>
            </div>
            @endif
        </div>
    </div>

    <div class="card shadow-lg mb-5 border-0 rounded-4">
        <div class="card-header bg-info text-white p-4 rounded-top-4">
            <h5 class="mb-0">Produk dalam Pesanan</h5>
        </div>
        <div class="card-body p-4 p-md-5">
            @foreach($order->items as $item)
                <div class="d-flex align-items-start mb-3 pb-3 border-bottom">
                    <img src="{{ asset('storage/' . ($item->design_preview_front ?: $item->design_preview_back ?: 'img/placeholder.png')) }}" 
                         alt="{{ $item->product_name }}" 
                         class="img-fluid rounded-3 me-3 flex-shrink-0" 
                         style="width: 100px; height: 100px; object-fit: contain; border: 1px solid #eee; background-color: #fff;">
                    <div class="flex-grow-1">
                        <p class="mb-1 fw-bold text-dark fs-5">{{ $item->product_name }}</p>
                        <div class="d-flex flex-wrap gap-3 text-muted small">
                            <span>Jumlah: <span class="fw-medium">{{ $item->quantity }}</span></span>
                            <span>Ukuran: <span class="fw-medium">{{ $item->size }}</span></span>
                            <span>Warna: <span class="fw-medium">{{ $item->color }}</span></span>
                        </div>
                        <p class="mb-0 text-muted small mt-2">Harga Satuan: Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        <p class="mb-0 fw-bold mt-1">Total Item: Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                        @if($item->notes)
                            <p class="mb-0 text-muted small mt-2">Catatan: <span class="fst-italic">{{ $item->notes }}</span></p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Bagian Unggah Bukti Pembayaran (Hanya jika status 'Menunggu Pembayaran') --}}
    @if($order->status == 'Menunggu Pembayaran')
        <div class="card shadow-lg mb-5 border-0 rounded-4">
            <div class="card-header bg-warning text-dark p-4 rounded-top-4">
                <h5 class="mb-0"><i class="fa-solid fa-money-check-dollar me-2"></i> Unggah Bukti Pembayaran</h5>
            </div>
            <div class="card-body p-4 p-md-5">
                <div class="alert alert-info small" role="alert">
                    Mohon segera unggah bukti pembayaran Anda agar pesanan ini dapat segera diproses.
                </div>
                <form action="{{ route('upload.bukti', $order->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="input-group mb-3">
                        <input type="file" name="bukti_pembayaran" class="form-control @error('bukti_pembayaran') is-invalid @enderror" id="buktiPembayaranFile" required>
                        <label class="input-group-text" for="buktiPembayaranFile">Pilih File</label>
                        <button type="submit" class="btn btn-success"><i class="fa-solid fa-cloud-arrow-up me-2"></i> Unggah Bukti</button>
                    </div>
                    <small class="text-muted d-block mb-3">Format: JPG, PNG, PDF | Maksimal: 2MB</small>
                    @error('bukti_pembayaran')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </form>
            </div>
        </div>
    @endif
    
    {{-- Tampilkan bukti yang sudah diupload --}}
    @if($order->bukti_pembayaran)
        <div class="card shadow-lg mb-5 border-0 rounded-4">
            <div class="card-header bg-success text-white p-4 rounded-top-4">
                <h5 class="mb-0"><i class="fa-solid fa-receipt me-2"></i> Bukti Pembayaran Terunggah</h5>
            </div>
            <div class="card-body p-4 p-md-5 text-center">
                <p class="text-muted mb-3">Klik gambar untuk melihat lebih jelas.</p>
                <a href="#" data-bs-toggle="modal" data-bs-target="#buktiModal" data-img-src="{{ asset('storage/' . $order->bukti_pembayaran) }}">
                    <img src="{{ asset('storage/' . $order->bukti_pembayaran) }}" 
                         alt="Bukti Pembayaran" 
                         class="img-thumbnail rounded-3 shadow-sm" 
                         style="max-height: 250px; cursor: pointer;">
                </a>
                @if($order->status != 'Selesai' && $order->status != 'Dibatalkan')
                    <small class="text-muted d-block mt-3">Bukti pembayaran Anda sedang dalam proses verifikasi.</small>
                @endif
            </div>
        </div>
    @endif

    <div class="text-center text-md-end mt-4">
        @if($order->status == 'Menunggu Pembayaran')
            <form action="{{ route('cancel.order', $order->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger me-3" onclick="return confirm('Anda yakin ingin membatalkan pesanan ini? Aksi ini tidak dapat dibatalkan.')">
                    <i class="fa-solid fa-times-circle me-2"></i> Batalkan Pesanan
                </button>
            </form>
        @endif
        <a href="{{ route('riwayat') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Riwayat Pesanan
        </a>
    </div>
</div>

<div class="modal fade" id="buktiModal" tabindex="-1" aria-labelledby="buktiModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="buktiModalLabel">Bukti Pembayaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img src="" class="img-fluid" id="modalBuktiImage" alt="Bukti Pembayaran">
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const buktiModal = document.getElementById('buktiModal');
        if (buktiModal) {
            buktiModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const imgSrc = button.getAttribute('data-img-src');
                const modalImage = buktiModal.querySelector('#modalBuktiImage');
                modalImage.src = imgSrc;
            });
        }
    });
</script>
@endpush

@push('styles')
<style>
    body {
        background-color: #f0f2f5; /* Warna latar belakang yang lebih lembut */
        font-family: 'Poppins', sans-serif; /* Contoh font modern, pastikan diimpor */
    }

    .container {
        max-width: 960px; /* Batasi lebar kontainer utama */
    }

    h2 {
        font-weight: 700;
        color: #333;
    }

    .card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        border: none; /* Hilangkan border card default */
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .card-header {
        border-bottom: none;
        background: linear-gradient(to right, #007bff, #0056b3); /* Gradien untuk header primer */
    }
    .card-header.bg-info {
        background: linear-gradient(to right, #17a2b8, #138496); /* Gradien untuk header info */
    }
    .card-header.bg-warning {
        background: linear-gradient(to right, #ffc107, #e0a800); /* Gradien untuk header warning */
    }
    .card-header.bg-success {
        background: linear-gradient(to right, #28a745, #218838); /* Gradien untuk header success */
    }

    .card-header h5, .card-header strong, .card-header small {
        color: white !important;
    }

    .badge {
        font-weight: 600;
        padding: 0.6em 0.9em;
        font-size: 0.9em;
    }

    .img-fluid.rounded-3.me-3.flex-shrink-0 {
        border: 1px solid #dee2e6;
        padding: 5px;
        background-color: #fff;
    }

    /* Style untuk form upload file */
    .input-group > .form-control[type="file"] {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .input-group > .input-group-text {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
        cursor: pointer;
        background-color: #e9ecef;
        color: #495057;
    }

    .input-group > .input-group-text:hover {
        background-color: #e2e6ea;
    }

    /* Styling untuk placeholder jika tidak ada pesanan */
    .text-center.p-5.border.rounded-3.bg-light {
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
</style>
@endpush