@extends('layouts.admin')
@section('title', 'Detail Pesanan: ' . $order->order_id_unik)
@section('content')
<div class="container-fluid py-4">
    <h2 class="h4 mb-4">Detail Pesanan #{{ $order->order_id_unik }}</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- CARD INFORMASI UMUM --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Informasi Umum</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID Pesanan Unik:</strong> {{ $order->order_id_unik }}</p>
                    <p><strong>Tanggal Pesanan:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                    <p><strong>Status:</strong> <span class="badge
                        @if($order->status == 'Menunggu Pembayaran') bg-secondary
                        @elseif($order->status == 'Menunggu Konfirmasi Pembayaran') bg-warning text-dark
                        @elseif($order->status == 'Dibayar') bg-info text-dark
                        @elseif($order->status == 'Diproses') bg-primary
                        @elseif($order->status == 'Dikirim') bg-success
                        @elseif($order->status == 'Selesai') bg-success
                        @elseif($order->status == 'Dibatalkan') bg-danger
                        @else bg-light text-dark @endif
                        ">{{ $order->status }}</span></p>
                    <p><strong>Metode Pembayaran:</strong> {{ $order->payment_method }}</p>

                    {{-- BAGIAN BUKTI PEMBAYARAN --}}
                    <div class="mb-3">
                        <strong>Bukti Pembayaran:</strong>
                        @if($order->bukti_pembayaran)
                            <div class="mt-2">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bukti-thumbnail"
                                         style="width: 120px; height: 80px; border: 2px solid #dee2e6; border-radius: 8px; overflow: hidden; position: relative; cursor: pointer;"
                                         data-bs-toggle="modal"
                                         data-bs-target="#buktiPembayaranModal">
                                        <img src="{{ asset('storage/bukti_pembayaran/' . basename($order->bukti_pembayaran)) }}"
                                             alt="Preview Bukti Pembayaran"
                                             class="img-fluid w-100 h-100"
                                             style="object-fit: cover;"
                                             onerror="this.src='{{ asset('images/no-image.png') }}'; this.alt='Gambar tidak ditemukan';">
                                    </div>
                                    <div>
                                        <div class="btn-group-vertical" role="group">
                                            <button type="button"
                                                    class="btn btn-primary btn-sm mb-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#buktiPembayaranModal">
                                                <i class="fas fa-eye me-1"></i>Lihat Detail
                                            </button>
                                            <a href="{{ asset('storage/bukti_pembayaran/' . basename($order->bukti_pembayaran)) }}"
                                               download
                                               class="btn btn-success btn-sm">
                                                <i class="fas fa-download me-1"></i>Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="mt-2">
                                <div class="alert alert-warning d-flex align-items-center" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <div>Belum ada bukti pembayaran yang diunggah</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <p><strong>Pelanggan:</strong> {{ $order->user->name ?? $order->customer_name }}</p>
                    <p><strong>Email:</strong> {{ $order->user->email ?? '-' }}</p>
                    <p><strong>Telepon:</strong> {{ $order->customer_phone }}</p>
                    <p><strong>Alamat Pengiriman:</strong> {{ $order->customer_address }}, {{ $order->city }}</p>
                    <p><strong>Biaya Pengiriman:</strong> Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</p>
                    <p><strong>Total Pembayaran:</strong> <span class="text-success fs-5">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span></p>
                    <p><strong>Resi Pengiriman:</strong> {{ $order->resi_pengiriman ?? '-' }}</p>
                </div>
            </div>
            <hr>
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label for="status" class="form-label">Ubah Status Pesanan</label>
                        <select name="status" id="status" class="form-select">
                            <option value="Menunggu Konfirmasi Pembayaran" {{ $order->status == 'Menunggu Konfirmasi Pembayaran' ? 'selected' : '' }}>Menunggu Konfirmasi Pembayaran</option>
                            <option value="Diproses" {{ $order->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Dikirim" {{ $order->status == 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                            <option value="Selesai" {{ $order->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Dibatalkan" {{ $order->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- CARD ITEM PESANAN --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Item Pesanan</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th width="300">Preview Produk & Aksi</th>
                            <th>Detail Produk</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->items as $item)
                        <tr>
                            <td>
                                @php
                                    $hasDesign = $item->design_preview_front || $item->design_preview_back;
                                    $designOverlayFrontImage = null;
                                    if ($item->design_preview_front) {
                                        $designOverlayFrontImage = str_starts_with($item->design_preview_front, 'storage/')
                                            ? asset($item->design_preview_front)
                                            : asset('storage/' . $item->design_preview_front);
                                    }
                                    $designOverlayBackImage = null;
                                    if ($item->design_preview_back) {
                                        $designOverlayBackImage = str_starts_with($item->design_preview_back, 'storage/')
                                            ? asset($item->design_preview_back)
                                            : asset('storage/' . $item->design_preview_back);
                                    }
                                @endphp

                                @if($hasDesign)
                                <div class="d-flex align-items-center gap-2">
                                    {{-- THUMBNAIL GAMBAR --}}
                                    <div style="width: 120px; height: 120px; border: 1px solid #dee2e6; border-radius: 8px; flex-shrink: 0;">
                                        <img src="{{ $designOverlayFrontImage ?? asset('images/no-image.png') }}"
                                             alt="Preview Desain Depan"
                                             class="img-fluid w-100 h-100"
                                             style="object-fit: contain;">
                                    </div>

                                    {{-- GRUP TOMBOL --}}
                                    <div class="btn-group-vertical" role="group">
                                        @if($designOverlayFrontImage)
                                            <button type="button" class="btn btn-primary btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#productPreviewFrontModal-{{ $item->id }}">
                                                <i class="fas fa-eye me-1"></i>Depan
                                            </button>
                                            <a href="{{ $designOverlayFrontImage }}" download="desain_depan_{{ $order->order_id_unik }}.png" class="btn btn-success btn-sm mb-1">
                                                <i class="fas fa-download me-1"></i>Unduh
                                            </a>
                                        @endif
                                        @if($designOverlayBackImage)
                                            <button type="button" class="btn btn-info btn-sm text-dark mb-1" data-bs-toggle="modal" data-bs-target="#productPreviewBackModal-{{ $item->id }}">
                                                <i class="fas fa-eye me-1"></i>Belakang
                                            </button>
                                            <a href="{{ $designOverlayBackImage }}" download="desain_belakang_{{ $order->order_id_unik }}.png" class="btn btn-success btn-sm">
                                                <i class="fas fa-download me-1"></i>Unduh
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                @else
                                <div class="text-center text-muted p-3">
                                    <i class="fas fa-tshirt fa-2x"></i>
                                    <p class="mb-0 small mt-1">Produk Polos</p>
                                </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $item->product->name ?? $item->product_name }}</strong>
                                <div><span class="fw-bold">Ukuran:</span> {{ $item->size }}</div>
                                <div><span class="fw-bold">Warna:</span> <span class="badge" style="background-color: {{ strtolower($item->color) }}; color: {{ strtolower($item->color) === 'white' ? '#000000ff' : '#000000ff' }}; border: 1px solid #000000ff;">{{ ucfirst($item->color) }}</span></div>
                            </td>
                            <td><span class="fw-bold">{{ $item->quantity }}</span></td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td><strong class="text-success">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong></td>
                            <td>
                                @if($item->notes)
                                    <small class="text-muted">{{ $item->notes }}</small>
                                @else
                                    <small class="text-muted">-</small>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Tidak ada item dalam pesanan ini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar Pesanan
    </a>
</div>

{{-- == KUMPULAN MODAL UNTUK SETIAP ITEM == --}}
@foreach($order->items as $item)
    @php
        // ... Logika untuk mendapatkan URL gambar ...
        $designOverlayFrontImage = null;
        if ($item->design_preview_front) {
            $designOverlayFrontImage = str_starts_with($item->design_preview_front, 'storage/') ? asset($item->design_preview_front) : asset('storage/' . $item->design_preview_front);
        }
        $designOverlayBackImage = null;
        if ($item->design_preview_back) {
            $designOverlayBackImage = str_starts_with($item->design_preview_back, 'storage/') ? asset($item->design_preview_back) : asset('storage/' . $item->design_preview_back);
        }
    @endphp

    {{-- MODAL UNTUK PREVIEW DEPAN --}}
    @if($designOverlayFrontImage)
    <div class="modal fade" id="productPreviewFrontModal-{{ $item->id }}" tabindex="-1" aria-labelledby="productPreviewFrontModalLabel-{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productPreviewFrontModalLabel-{{ $item->id }}"><i class="fas fa-image me-2"></i>Preview Desain Depan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ $designOverlayFrontImage }}" alt="Preview Desain Depan" class="img-fluid rounded shadow" style="max-height: 70vh; width: auto;" onerror="this.src='{{ asset('images/no-image.png') }}';">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i>Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- MODAL UNTUK PREVIEW BELAKANG --}}
    @if($designOverlayBackImage)
    <div class="modal fade" id="productPreviewBackModal-{{ $item->id }}" tabindex="-1" aria-labelledby="productPreviewBackModalLabel-{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productPreviewBackModalLabel-{{ $item->id }}"><i class="fas fa-image me-2"></i>Preview Desain Belakang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ $designOverlayBackImage }}" alt="Preview Desain Belakang" class="img-fluid rounded shadow" style="max-height: 70vh; width: auto;" onerror="this.src='{{ asset('images/no-image.png') }}';">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i>Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach

{{-- MODAL UNTUK BUKTI PEMBAYARAN --}}
<div class="modal fade" id="buktiPembayaranModal" tabindex="-1" aria-labelledby="buktiPembayaranModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="buktiPembayaranModalLabel"><i class="fas fa-receipt me-2"></i>Bukti Pembayaran - Order #{{ $order->order_id_unik }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                @if($order->bukti_pembayaran)
                    <img src="{{ asset('storage/bukti_pembayaran/' . basename($order->bukti_pembayaran)) }}" alt="Bukti Pembayaran" class="img-fluid rounded shadow" style="max-height: 70vh; width: auto;" onerror="this.src='{{ asset('images/no-image.png') }}';">
                @else
                    <p class="text-muted">Tidak ada bukti pembayaran</p>
                @endif
            </div>
            <div class="modal-footer">
                @if($order->bukti_pembayaran)
                    <a href="{{ asset('storage/bukti_pembayaran/' . basename($order->bukti_pembayaran)) }}" download class="btn btn-success"><i class="fas fa-download me-1"></i>Download</a>
                @endif
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i>Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.table > tbody > tr > td {
    vertical-align: middle;
}
</style>
@endpush

@push('scripts')
{{-- Tidak ada javascript tambahan yang diperlukan --}}
@endpush