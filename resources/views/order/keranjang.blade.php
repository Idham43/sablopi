@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fa-solid fa-cart-shopping"></i> Keranjang Belanja Anda</h2>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    
    @if($cartItems->isEmpty()) 
        <div class="text-center p-5 border rounded-3">
            <h4>Keranjang Anda masih kosong.</h4>
            <p class="text-muted">Ayo mulai berkreasi dan wujudkan desain impian Anda!</p>
            <a href="{{ route('produk') }}" class="btn btn-primary mt-3">
                <i class="fa-solid fa-shirt"></i> Mulai Desain Sekarang
            </a>
        </div>
    @else
        <div class="row">
            <div class="col-lg-8" id="cart-items-container">
                @php $subtotal = 0; $totalQuantity = 0; @endphp 
                @foreach ($cartItems as $item) 
                    @php 
                        $subtotal += $item->price * $item->quantity; 
                        $totalQuantity += $item->quantity; 
                    @endphp
                    <div class="card shadow-sm mb-3 cart-item" data-item-id="{{ $item->id }}"> 
                        <div class="card-body">
                            <div class="row g-3 align-items-start"> {{-- g-3 for consistent spacing --}}
                                <div class="col-md-4 col-sm-6 text-center d-flex flex-column align-items-center justify-content-center"> 
                                    <div class="image-preview-wrapper"> {{-- Pembungkus untuk kontrol ukuran --}}
                                        {{-- GAMBAR ITEM BISA DIKLIK UNTUK MODAL PRATINJAU DESAIN --}}
                                        <a href="#" class="d-inline-block item-img-link-keranjang" 
                                            data-bs-toggle="modal" data-bs-target="#itemDesignPreviewModal" 
                                            data-front-src="{{ asset('storage/' . $item->design_preview_front) }}" 
                                            data-back-src="{{ $item->design_preview_back ? asset('storage/' . $item->design_preview_back) : '' }}">
                                            
                                            @if($item->design_preview_front)
                                                <img src="{{ asset('storage/' . $item->design_preview_front) }}" alt="Desain Depan" class="img-fluid current-design-image"> 
                                            @elseif($item->design_preview_back)
                                                <img src="{{ asset('storage/' . $item->design_preview_back) }}" alt="Desain Belakang" class="img-fluid current-design-image"> 
                                            @else
                                                <img src="{{ asset('img/placeholder.png') }}" alt="No Design" class="img-fluid current-design-image">
                                            @endif
                                            
                                            <span class="view-detail-overlay">
                                                <i class="fa-solid fa-search-plus"></i> Lihat Detail Desain
                                            </span>
                                        </a>
                                    </div>
                                    
                                    {{-- Tombol Depan/Belakang DIHAPUS karena modal akan menanganinya --}}
                                    {{-- @if($item->design_preview_front && $item->design_preview_back)
                                    <div class="btn-group mt-2 view-toggle-group" role="group" aria-label="Lihat Desain">
                                        <button type="button" class="btn btn-sm btn-outline-primary active view-toggle-btn" data-view="front" data-item-id="{{ $item->id }}">Depan</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary view-toggle-btn" data-view="back" data-item-id="{{ $item->id }}">Belakang</button>
                                    </div>
                                    @endif --}}
                                </div>
                                <div class="col-md-8 col-sm-6"> 
                                    <h5>{{ $item->product_name }}</h5>
                                    <p class="text-muted mb-2">Ukuran: {{ $item->size }} / Warna: {{ $item->color }}</p>
                                    <h6 class="mb-1">Rp {{ number_format($item->price, 0, ',', '.') }}</h6>
                                    <p class="fw-bold mb-3">
                                        Total: 
                                        <span class="item-total-price">
                                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                        </span>
                                    </p>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Jumlah:</label>
                                        <div class="input-group quantity-control"> 
                                            <button class="btn btn-outline-secondary quantity-change" type="button" data-action="decrease">-</button>
                                            <input type="number" class="form-control text-center quantity-input" value="{{ $item->quantity }}" min="1" max="100"> 
                                            <button class="btn btn-outline-secondary quantity-change" type="button" data-action="increase">+</button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Catatan untuk Penjual (Opsional):</label>
                                        <textarea class="form-control notes-input" rows="2" placeholder="Contoh: Tolong posisi tulisan sedikit ke atas.">{{ $item->notes }}</textarea>
                                    </div>
                                    <div class="d-flex justify-content-end gap-2"> 
                                        {{-- Tombol Edit Desain (Dihapus untuk saat ini, sesuai permintaan) --}}
                                        {{-- <a href="{{ route('product.show', ['product' => $item->product_id, 'edit_cart_item_id' => $item->id]) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fa-solid fa-edit"></i> Edit Desain
                                        </a> --}}
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-item-btn">
                                            <i class="fa-solid fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm sticky-top-custom"> 
                    <div class="card-body">
                        <h5 class="card-title mb-3">Ringkasan</h5>
                        <div class="d-flex justify-content-between">
                            <span>Subtotal Produk</span> 
                            <strong id="cart-subtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Total Barang</span>
                            <strong id="cart-total-quantity">{{ $totalQuantity }} Produk</strong> 
                        </div>
                        <hr>
                        <div class="d-grid gap-2">
                            <a href="{{ route('checkout') }}" class="btn btn-primary"><i class="fa-solid fa-cash-register"></i> Lanjut ke Checkout</a>
                            <a href="{{ route('produk') }}" class="btn btn-outline-secondary"><i class="fa-solid fa-plus"></i> Tambah Produk Lain</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- MODAL UNTUK MELIHAT GAMBAR ITEM YANG DIPESAN (DENGAN TOGGLE DEPAN/BELAKANG) --}}
{{-- Dicopy dari halaman checkout/riwayat karena dibutuhkan di sini --}}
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
@endsection

@push('styles')
<style>
/* Gaya Umum */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif; /* Menggunakan font Poppins */
    background-color: #f8f9fa;
}

/* Kontainer utama */
.container {
    max-width: 960px;
}

h2 {
    font-weight: 800; /* Extra bold */
    color: #343a40;
}

/* Kartu Item Keranjang */
.cart-item {
    border-radius: 0.75rem;
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.08) !important;
}

/* Pembungkus Gambar Desain di Keranjang */
.image-preview-wrapper {
    width: 150px; /* Ukuran gambar yang konsisten */
    height: 150px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f8f9fa; /* Latar belakang terang untuk desain putih */
    border: 1px solid #e9ecef;
    border-radius: 0.5rem;
    position: relative; /* Penting untuk overlay */
}

/* Gambar di dalam wrapper */
.image-preview-wrapper img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain; /* Memastikan gambar pas di dalam wadah tanpa terpotong */
    border-radius: 0.5rem;
    transition: transform 0.2s ease, opacity 0.2s ease; /* Transisi untuk hover */
}

/* Link pembungkus gambar untuk modal dan overlay */
.item-img-link-keranjang {
    display: flex; /* Memastikan overlay dan gambar berada di tengah */
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    text-decoration: none;
    position: relative; /* Penting untuk overlay */
}

/* Overlay "Lihat Detail Desain" */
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
    font-size: 0.9rem;
    text-align: center;
    padding: 5px;
    border-radius: 0.5rem;
}
.view-detail-overlay .fa-search-plus {
    font-size: 1.8rem;
    margin-bottom: 5px;
}
.item-img-link-keranjang:hover .view-detail-overlay {
    opacity: 1; /* Tampilkan saat hover */
}
.item-img-link-keranjang:hover .current-design-image {
    transform: scale(1.1); /* Zoom gambar sedikit saat hover */
    opacity: 0.8; /* Sedikit transparan */
}


/* Styling untuk input jumlah */
.quantity-control .form-control {
    width: 60px; /* Lebar input angka */
}
.quantity-control .btn {
    width: 30px; /* Lebar tombol +/- */
}

/* Sticky Summary Card */
.sticky-top-custom {
    position: sticky;
    top: 70px; /* Sesuaikan dengan tinggi navbar Anda + sedikit padding */
    z-index: 999; /* Pastikan di bawah navbar utama */
    align-self: flex-start; /* Untuk flex container */
}

/* Responsiveness */
@media (max-width: 767.98px) {
    .image-preview-wrapper {
        width: 120px;
        height: 120px;
        margin-bottom: 1rem; /* Tambah jarak di mobile */
    }
    .quantity-control {
        justify-content: center;
    }
    .d-flex.justify-content-end.gap-2 {
        justify-content: center !important;
    }
    .sticky-top-custom {
        margin-top: 1.5rem; /* Tambah jarak di atas sticky card di mobile */
    }
}
</style>
@endpush


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const cartContainer = document.getElementById('cart-items-container');
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
    const cartSubtotalEl = document.getElementById('cart-subtotal');
    const cartTotalQuantityEl = document.getElementById('cart-total-quantity');

    // =========================
    // Utility: Update Cart Badge
    // =========================
    function updateCartBadge(count) {
        const badge = document.getElementById('cartBadge');
        if (!badge) return;
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
    }

    // Ambil count awal dari server (route: cart.count)
    function loadCartCount() {
        fetch("{{ route('cart.count') }}")
            .then(res => res.json())
            .then(data => {
                updateCartBadge(data.count ?? 0);
            })
            .catch(err => {
                console.error('Error loading cart count:', err);
            });
    }
    loadCartCount();

    // Debounce helper
    function debounce(func, delay = 800) {
        let timeout;
        return function(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), delay);
        };
    }

    // =========================
    // AJAX: Update item quantity/notes
    // =========================
    async function updateCartItem(cartItemId, quantity, notes) {
        try {
            const response = await fetch("{{ route('keranjang.update') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    order_item_id: cartItemId,
                    quantity: quantity,
                    notes: notes
                })
            });

            if (!response.ok) {
                const err = await response.json().catch(()=>({message:'Unknown error'}));
                throw new Error(err.message || 'Server error');
            }
            const result = await response.json();

            if (result.success) {
                if (cartSubtotalEl && result.new_subtotal_formatted) cartSubtotalEl.innerText = result.new_subtotal_formatted;
                const itemTotalPriceEl = document.querySelector(`.cart-item[data-item-id="${cartItemId}"] .item-total-price`);
                if (itemTotalPriceEl && result.new_item_total_formatted) itemTotalPriceEl.innerText = result.new_item_total_formatted;
                if (cartTotalQuantityEl && typeof result.new_total_quantity !== 'undefined') cartTotalQuantityEl.innerText = result.new_total_quantity + ' Produk';
                if (typeof result.new_total_quantity !== 'undefined') updateCartBadge(result.new_total_quantity);
            } else {
                alert(result.message || 'Gagal memperbarui item.');
            }
        } catch (error) {
            console.error('Update Cart Error:', error);
            alert('Tidak dapat memperbarui keranjang: ' + (error.message || 'Terjadi kesalahan'));
        }
    }

    const debouncedUpdate = debounce(updateCartItem, 900);

    // =========================
    // AJAX: Remove item
    // =========================
    async function removeCartItem(cartItemId) {
        if (!confirm('Anda yakin ingin menghapus item ini dari keranjang?')) return;
        try {
            const response = await fetch("{{ route('keranjang.remove') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ order_item_id: cartItemId })
            });

            if (!response.ok) {
                const err = await response.json().catch(()=>({message:'Unknown error'}));
                throw new Error(err.message || 'Server error');
            }
            const result = await response.json();

            if (result.success) {
                const itemElement = document.querySelector(`.cart-item[data-item-id="${cartItemId}"]`);
                if (itemElement) itemElement.remove();
                if (cartSubtotalEl && result.new_subtotal_formatted) cartSubtotalEl.innerText = result.new_subtotal_formatted;
                if (cartTotalQuantityEl && typeof result.new_total_quantity !== 'undefined') cartTotalQuantityEl.innerText = result.new_total_quantity + ' Produk';
                if (typeof result.new_total_quantity !== 'undefined') updateCartBadge(result.new_total_quantity);

                alert(result.message || 'Item dihapus.');
                if (result.cart_empty) {
                    // full reload supaya tampil kondisi "keranjang kosong"
                    window.location.reload();
                }
            } else {
                alert(result.message || 'Gagal menghapus item.');
            }
        } catch (error) {
            console.error('Remove Cart Error:', error);
            alert('Tidak dapat menghapus item: ' + (error.message || 'Terjadi kesalahan'));
        }
    }

    // =========================
    // Event Delegation (click)
    // =========================
    if (cartContainer) {
        cartContainer.addEventListener('click', function(event) {
            // tombol +/- (gunakan closest agar klik ikon juga ter-handle)
            const qtyBtn = event.target.closest('.quantity-change');
            if (qtyBtn) {
                const cartItem = qtyBtn.closest('.cart-item');
                if (!cartItem) return;
                const quantityInput = cartItem.querySelector('.quantity-input');
                const notesInput = cartItem.querySelector('.notes-input');
                const cartItemId = cartItem.dataset.itemId;
                const action = qtyBtn.dataset.action;
                let currentValue = parseInt(quantityInput.value) || 1;

                if (action === 'increase') currentValue = Math.min(99, currentValue + 1);
                else if (action === 'decrease') currentValue = Math.max(1, currentValue - 1);

                quantityInput.value = currentValue;

                // immediate update untuk +/- (bukan debounced)
                updateCartItem(cartItemId, currentValue, notesInput ? notesInput.value : '');
                return;
            }

            // tombol remove (klik icon di dalam tombol akan ter-handle karena closest)
            const removeBtn = event.target.closest('.remove-item-btn');
            if (removeBtn) {
                const cartItem = removeBtn.closest('.cart-item');
                if (!cartItem) return;
                const cartItemId = cartItem.dataset.itemId;
                removeCartItem(cartItemId);
                return;
            }
        });

        // change event untuk input jumlah (manual typing) -> debounce update
        cartContainer.addEventListener('change', function(event) {
            if (event.target.classList.contains('quantity-input')) {
                const input = event.target;
                const cartItem = input.closest('.cart-item');
                if (!cartItem) return;
                const notesInput = cartItem.querySelector('.notes-input');
                const cartItemId = cartItem.dataset.itemId;

                let value = parseInt(input.value);
                if (isNaN(value) || value < 1) value = 1;
                if (value > 99) value = 99;
                input.value = value;

                debouncedUpdate(cartItemId, value, notesInput ? notesInput.value : '');
            }
        });

        // input event untuk notes -> debounce update
        cartContainer.addEventListener('input', function(event) {
            if (event.target.classList.contains('notes-input')) {
                const input = event.target;
                const cartItem = input.closest('.cart-item');
                if (!cartItem) return;
                const qtyInput = cartItem.querySelector('.quantity-input');
                const cartItemId = cartItem.dataset.itemId;
                const qtyValue = qtyInput ? qtyInput.value : 1;
                debouncedUpdate(cartItemId, qtyValue, input.value);
            }
        });
    }

    // =========================
    // Modal preview logic (tetap seperti semula, dengan safety checks)
    // =========================
    const itemDesignPreviewModal = document.getElementById('itemDesignPreviewModal');
    if (itemDesignPreviewModal) {
        const modalItemDesignImage = itemDesignPreviewModal.querySelector('#modalItemDesignImage');
        const btnShowFrontDesign = itemDesignPreviewModal.querySelector('#btnShowFrontDesign');
        const btnShowBackDesign = itemDesignPreviewModal.querySelector('#btnShowBackDesign');

        let currentFrontSrc = '';
        let currentBackSrc = '';

        itemDesignPreviewModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;
            currentFrontSrc = button.getAttribute('data-front-src') || '';
            currentBackSrc = button.getAttribute('data-back-src') || '';

            if (modalItemDesignImage) modalItemDesignImage.src = currentFrontSrc || currentBackSrc || '{{ asset("img/placeholder.png") }}';
            if (btnShowFrontDesign) btnShowFrontDesign.classList.add('active');
            if (btnShowBackDesign) btnShowBackDesign.classList.remove('active');

            if (!currentBackSrc || currentBackSrc.includes('placeholder.png') || currentBackSrc === currentFrontSrc) {
                if (btnShowBackDesign) btnShowBackDesign.style.display = 'none';
            } else {
                if (btnShowBackDesign) btnShowBackDesign.style.display = 'inline-block';
            }
        });

        if (btnShowFrontDesign) {
            btnShowFrontDesign.addEventListener('click', function() {
                if (modalItemDesignImage) modalItemDesignImage.src = currentFrontSrc;
                btnShowFrontDesign.classList.add('active');
                if (btnShowBackDesign) btnShowBackDesign.classList.remove('active');
            });
        }
        if (btnShowBackDesign) {
            btnShowBackDesign.addEventListener('click', function() {
                if (modalItemDesignImage) modalItemDesignImage.src = currentBackSrc;
                btnShowBackDesign.classList.add('active');
                if (btnShowFrontDesign) btnShowFrontDesign.classList.remove('active');
            });
        }
    }
});
</script>
@endpush
