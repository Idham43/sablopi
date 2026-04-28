@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 mb-0">Daftar Pesanan</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Metode Bayar</th>
                            <th>Status</th>
                            <th>Bukti Bayar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->order_id_unik }}</td>
                            <td>{{ $order->user->name ?? $order->customer_name }}</td>
                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td>{{ $order->payment_method }}</td>
                            <td><span class="badge 
                                @if($order->status == 'Menunggu Pembayaran') bg-secondary 
                                @elseif($order->status == 'Menunggu Konfirmasi Pembayaran') bg-warning text-dark
                                @elseif($order->status == 'Dibayar') bg-info text-dark
                                @elseif($order->status == 'Diproses') bg-primary
                                @elseif($order->status == 'Dikirim') bg-success
                                @elseif($order->status == 'Selesai') bg-success
                                @elseif($order->status == 'Dibatalkan') bg-danger
                                @else bg-light text-dark @endif
                                ">{{ $order->status }}</span>
                            </td>
                            <td>
                                @if($order->bukti_pembayaran)
                                    @php
                                        $imagePath = storage_path('app/public/' . $order->bukti_pembayaran);
                                        $imageUrl = asset('storage/' . $order->bukti_pembayaran);
                                        $fileExists = file_exists($imagePath);
                                    @endphp
                                    
                                    @if($fileExists)
                                        <a href="#" 
                                           class="btn btn-sm btn-outline-info"
                                           data-bs-toggle="modal" 
                                           data-bs-target="#buktiPembayaranModal" 
                                           data-img-src="{{ $imageUrl }}"
                                           data-order-id="{{ $order->order_id_unik }}"
                                           title="Klik untuk melihat bukti pembayaran">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                    @else
                                        <small class="text-warning">
                                            <i class="fas fa-exclamation-triangle"></i> File tidak ditemukan
                                        </small>
                                    @endif
                                @else
                                    <small class="text-muted">-</small>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada pesanan ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $orders->links() }}
        </div>
    </div>
</div>

{{-- MODAL UNTUK BUKTI PEMBAYARAN YANG DIPERBAIKI --}}
<div class="modal fade" id="buktiPembayaranModal" tabindex="-1" aria-labelledby="buktiPembayaranModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="buktiPembayaranModalLabel">
                    <i class="fas fa-receipt"></i> Bukti Pembayaran
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div id="imageLoadingSpinner" class="mb-3">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuat gambar...</p>
                </div>
                <img id="modalBuktiImage" 
                     src="" 
                     alt="Bukti Pembayaran" 
                     class="img-fluid rounded shadow-sm d-none" 
                     style="max-width: 100%; height: auto; max-height: 70vh; object-fit: contain;">
                <div id="imageErrorMessage" class="d-none">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        Gambar tidak dapat dimuat. Silakan periksa file atau hubungi administrator.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
                <a id="downloadBuktiLink" href="#" class="btn btn-primary d-none" download>
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const buktiPembayaranModal = document.getElementById('buktiPembayaranModal');
    
    if (buktiPembayaranModal) {
        buktiPembayaranModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const imgSrc = button.getAttribute('data-img-src');
            const orderId = button.getAttribute('data-order-id');
            
            const modalImage = document.getElementById('modalBuktiImage');
            const downloadLink = document.getElementById('downloadBuktiLink');
            const loadingSpinner = document.getElementById('imageLoadingSpinner');
            const errorMessage = document.getElementById('imageErrorMessage');
            const modalTitle = document.getElementById('buktiPembayaranModalLabel');
            
            console.log('=== DEBUGGING BUKTI PEMBAYARAN ===');
            console.log('Order ID:', orderId);
            console.log('Image URL:', imgSrc);
            console.log('Modal Image Element:', modalImage);
            
            // Update title modal
            if (orderId) {
                modalTitle.innerHTML = `<i class="fas fa-receipt"></i> Bukti Pembayaran - ${orderId}`;
            }
            
            // Reset tampilan
            loadingSpinner.classList.remove('d-none');
            errorMessage.classList.add('d-none');
            modalImage.classList.add('d-none');
            downloadLink.classList.add('d-none');
            
            if (modalImage && imgSrc) {
                // Set src gambar
                modalImage.src = imgSrc;
                
                // Set download link
                downloadLink.href = imgSrc;
                downloadLink.download = `bukti-pembayaran-${orderId || 'unknown'}.jpg`;
                
                // Handle ketika gambar berhasil dimuat
                modalImage.onload = function() {
                    console.log('✅ Gambar berhasil dimuat:', imgSrc);
                    loadingSpinner.classList.add('d-none');
                    modalImage.classList.remove('d-none');
                    downloadLink.classList.remove('d-none');
                };
                
                // Handle ketika gambar gagal dimuat
                modalImage.onerror = function() {
                    console.error('❌ Gambar gagal dimuat:', imgSrc);
                    loadingSpinner.classList.add('d-none');
                    errorMessage.classList.remove('d-none');
                    modalImage.classList.add('d-none');
                    
                    // Tampilkan detail error di modal
                    const errorDetail = errorMessage.querySelector('.alert');
                    errorDetail.innerHTML = `
                        <i class="fas fa-exclamation-triangle"></i>
                        Gambar tidak dapat dimuat.<br>
                        <small class="text-muted">URL: ${imgSrc}</small><br>
                        <small class="text-muted">Silakan periksa file atau hubungi administrator.</small>
                    `;
                };
                
                // Trigger loading dengan delay kecil
                setTimeout(() => {
                    if (modalImage.complete && modalImage.naturalHeight !== 0) {
                        modalImage.onload();
                    }
                }, 100);
                
            } else {
                console.error('❌ Element image atau URL tidak ditemukan');
                loadingSpinner.classList.add('d-none');
                errorMessage.classList.remove('d-none');
            }
        });
        
        // Reset ketika modal ditutup
        buktiPembayaranModal.addEventListener('hidden.bs.modal', function () {
            const modalImage = document.getElementById('modalBuktiImage');
            const loadingSpinner = document.getElementById('imageLoadingSpinner');
            const errorMessage = document.getElementById('imageErrorMessage');
            const downloadLink = document.getElementById('downloadBuktiLink');
            const modalTitle = document.getElementById('buktiPembayaranModalLabel');
            
            // Reset semua element
            if (modalImage) {
                modalImage.src = '';
                modalImage.classList.add('d-none');
            }
            
            loadingSpinner.classList.remove('d-none');
            errorMessage.classList.add('d-none');
            downloadLink.classList.add('d-none');
            modalTitle.innerHTML = '<i class="fas fa-receipt"></i> Bukti Pembayaran';
            
            console.log('🔄 Modal reset');
        });
    }
});
</script>
@endpush