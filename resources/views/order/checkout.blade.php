@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <h2 class="text-center mb-4">Lengkapi Pesanan Anda</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops! Ada beberapa kesalahan. Mohon periksa kembali form Anda.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Cek jika ada item dalam keranjang untuk ditampilkan --}}
    @if($cartItems->isEmpty())
        <div class="text-center p-5 border rounded-3">
            <h4>Keranjang Anda masih kosong.</h4>
            <p class="text-muted">Ayo mulai berkreasi dan wujudkan desain impian Anda!</p>
            <a href="{{ route('produk') }}" class="btn btn-primary mt-3">
                <i class="fa-solid fa-shirt"></i> Mulai Desain Sekarang
            </a>
        </div>
    @else
        <form id="checkoutForm" action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row g-4">
                {{-- KOLOM KIRI: DATA PENERIMA & PEMBAYARAN --}}
                <div class="col-lg-7">
                    {{-- Data Penerima --}}
                    <div class="card p-4 shadow-sm mb-4">
                        <h4 class="mb-3"><i class="fa-solid fa-user-pen"></i> Data Penerima</h4>
                        <div class="form-group mb-3">
                            <label for="customer_name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" value="{{ old('customer_name', Auth::user()->name ?? '') }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="customer_phone" class="form-label">Nomor WhatsApp (Aktif)</label>
                            <input type="tel" class="form-control" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', Auth::user()->telepon ?? '') }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="customer_address" class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" id="customer_address" name="customer_address" rows="3" required>{{ old('customer_address', Auth::user()->alamat ?? '') }}</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="city" class="form-label">Kota</label>
                            <select id="city" name="city" class="form-control" required>
                                <option value="" data-cost="0">Pilih Kota Tujuan...</option>
                                <option value="Jakarta" data-cost="9000" {{ old('city') == 'Jakarta' ? 'selected' : '' }}>Jakarta - Rp 9.000</option>
                                <option value="Bogor" data-cost="12000" {{ old('city') == 'Bogor' ? 'selected' : '' }}>Bogor - Rp 12.000</option>
                                {{-- Tambahkan kota lain sesuai kebutuhan Anda --}}
                            </select>
                        </div>
                    </div>

                    {{-- Metode Pembayaran --}}
                    <div class="card p-4 shadow-sm">
                        <h4 class="mb-3"><i class="fa-solid fa-money-check-dollar"></i> Metode Pembayaran</h4>
                        <div class="payment-methods">
                            {{-- Opsi BCA Transfer (Default, jika belum ada old input) --}}
                            <div class="form-check payment-option">
                                <input class="form-check-input" type="radio" name="payment_method" id="bca" value="BCA Transfer" required {{ old('payment_method', 'BCA Transfer') == 'BCA Transfer' ? 'checked' : '' }}>
                                <label class="form-check-label" for="bca">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5c/Bank_Central_Asia_logo.svg/2560px-Bank_Central_Asia_logo.svg.png" alt="BCA">
                                    <span>BCA Transfer</span>
                                </label>
                            </div>
                            {{-- Opsi GoPay --}}
                            <div class="form-check payment-option">
                                <input class="form-check-input" type="radio" name="payment_method" id="gopay" value="GoPay" required {{ old('payment_method') == 'GoPay' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gopay">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/86/Gopay_logo.svg/2560px-Gopay_logo.svg.png" alt="GoPay">
                                    <span>GoPay</span>
                                </label>
                            </div>
                            {{-- Opsi DANA --}}
                            <div class="form-check payment-option">
                                <input class="form-check-input" type="radio" name="payment_method" id="dana" value="DANA" required {{ old('payment_method') == 'DANA' ? 'checked' : '' }}>
                                <label class="form-check-label" for="dana">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/72/Logo_dana_blue.svg/2560px-Logo_dana_blue.svg.png" alt="DANA">
                                    <span>DANA</span>
                                </label>
                            </div>
                            {{-- Opsi QRIS (dengan modal) --}}
                            <div class="form-check payment-option">
                                <input class="form-check-input" type="radio" name="payment_method" id="qris" value="QRIS" required {{ old('payment_method') == 'QRIS' ? 'checked' : '' }} data-bs-toggle="modal" data-bs-target="#qrisModal">
                                <label class="form-check-label" for="qris">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/39/QRIS_logo.svg/1200px-QRIS_logo.svg.png" alt="QRIS">
                                    <span>QRIS</span>
                                </label>
                            </div>
                        </div>

                        {{-- Bagian Instruksi Pembayaran (akan muncul saat metode transfer/e-wallet dipilih) --}}
                        <div id="paymentInstructionsSection" class="mt-4 p-3 bg-light rounded" style="display: none;">
                            <h6 class="fw-bold mb-3"><i class="fa-solid fa-circle-info text-info me-2"></i>Instruksi Pembayaran</h6>
                            <div id="instructionContent">
                                {{-- Konten instruksi akan diisi oleh JavaScript --}}
                            </div>
                        </div>

                        {{-- Bagian Unggah Bukti Pembayaran (akan disembunyikan/ditampilkan oleh JS) --}}
                        <div id="uploadProofSection" class="mt-4 p-3 bg-light rounded" style="display: none;">
                            <h4 class="mb-3"><i class="fa-solid fa-cloud-arrow-up"></i> Unggah Bukti Pembayaran</h4>
                            <p class="text-muted small">Unggah bukti transfer/pembayaran Anda di sini agar pesanan dapat segera diproses.</p>
                            <div class="form-group">
                                <label for="bukti_pembayaran" class="form-label">Pilih File Bukti Pembayaran</label>
                                <input type="file" class="form-control" id="bukti_pembayaran" name="bukti_pembayaran" accept="image/jpeg,image/png,image/jpg,application/pdf"> {{-- Tambahkan PDF di accept --}}
                                <div class="form-text">Format: JPG, JPEG, PNG, PDF. Maks. 2MB.</div> {{-- Perbarui info format --}}
                                <small class="text-danger" id="buktiError" style="display:none;">Mohon unggah bukti pembayaran.</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: RINGKASAN & PENGIRIMAN --}}
                <div class="col-lg-5">
                    {{-- sticky-top-custom: Sesuaikan nilai 'top' dan 'z-index' sesuai tinggi navbar utama Anda --}}
                    {{-- z-index: 999 agar berada di bawah navbar (Bootstrap navbars biasanya punya z-index 1030+) --}}
                    <div class="card p-4 shadow-sm sticky-top-custom" style="top: 70px; z-index: 999;"> 
                        <h4 class="mb-3"><i class="fa-solid fa-box-archive"></i> Ringkasan Pesanan</h4>
                        <div class="order-summary-items mb-3">
                            {{-- Loop langsung pada $cartItems yang dilewatkan dari controller --}}
                            @foreach($cartItems as $item) 
                                @php $itemTotal = $item->price * $item->quantity; @endphp
                                <div class="d-flex mb-3 align-items-start border-bottom pb-3"> 
                                    {{-- DESAIN DEPAN/BELAKANG DENGAN GAMBAR LANGSUNG (UNTUK DEBUGGING) --}}
                                    {{-- Jika ini menampilkan gambar, maka masalahnya di CSS/struktur flip-card --}}
                                    {{-- Jika masih putih/kosong, berarti masalahnya ada pada file gambar pratinjau itu sendiri --}}
                                    <div class="item-preview-thumb-wrapper-checkout me-4"> 
                                        <a href="#" class="d-inline-block item-img-link" 
                                            data-bs-toggle="modal" data-bs-target="#itemDesignPreviewModal" 
                                            data-front-src="{{ asset('storage/' . $item->design_preview_front) }}" 
                                            data-back-src="{{ asset('storage/' . $item->design_preview_back) }}">
                                            
                                            {{-- Tampilkan gambar depan secara langsung --}}
                                            @if($item->design_preview_front)
                                                <img src="{{ asset('storage/' . $item->design_preview_front) }}" 
                                                     alt="Desain Depan" 
                                                     class="img-fluid rounded-3 checkout-item-image"
                                                     style="background-color: #f8f9fa; border: 1px solid #dee2e6; object-fit: contain;">
                                            @elseif($item->design_preview_back)
                                                {{-- Fallback ke desain belakang jika depan tidak ada --}}
                                                <img src="{{ asset('storage/' . $item->design_preview_back) }}" 
                                                     alt="Desain Belakang" 
                                                     class="img-fluid rounded-3 checkout-item-image"
                                                     style="background-color: #f8f9fa; border: 1px solid #dee2e6; object-fit: contain;">
                                            @else
                                                {{-- Fallback ke placeholder jika tidak ada desain sama sekali --}}
                                                <img src="{{ asset('img/placeholder.png') }}" 
                                                     alt="Tidak ada desain" 
                                                     class="img-fluid rounded-3 checkout-item-image"
                                                     style="background-color: #f8f9fa; border: 1px solid #dee2e6; object-fit: contain;">
                                            @endif

                                            <span class="view-detail-overlay">
                                                <i class="fa-solid fa-search-plus"></i> Lihat Detail Desain
                                            </span>
                                        </a>
                                    </div>
                                    
                                    <div class="w-100">
                                        <p class="mb-0 fw-bold">{{ $item->product_name }}</p>
                                        <p class="text-muted small mb-1">Ukuran: {{ $item->size }} / Warna: {{ $item->color }}</p>
                                        <div class="d-flex justify-content-between text-muted small">
                                            <span>Jumlah: {{ $item->quantity }}</span>
                                            <span>Rp {{ number_format($itemTotal, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <hr>
                        {{-- Hidden input untuk ongkir dan total (akan diisi JS) --}}
                        <input type="hidden" name="shipping_cost" id="shipping_cost" value="0">
                        <input type="hidden" name="total_amount" id="total_amount" value="{{ $subtotal }}">

                        <div class="d-flex justify-content-between">
                            <span>Subtotal</span>
                            <strong id="checkoutSubtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between text-muted">
                            <span>Ongkos Kirim</span>
                            <strong id="shippingCostDisplay">Rp 0</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total Akhir</span>
                            <strong id="checkoutTotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 mt-3 fs-5" id="confirmOrderBtn">
                            <i class="fa-solid fa-shield-halved"></i> Bayar Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </form>
    @endif
</div>

{{-- Modal QRIS --}}
{{-- MENGHAPUS data-bs-backdrop="static" dan data-bs-keyboard="false" agar bisa ditutup klik luar/ESC --}}
<div class="modal fade" id="qrisModal" tabindex="-1" aria-labelledby="qrisModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="qrisModalLabel">Pindai untuk Membayar QRIS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p>Gunakan aplikasi e-wallet Anda (GoPay, DANA, OVO, dll) untuk memindai kode QR di bawah ini.</p>
                <img src="https://www.qrcode-monkey.com/img/default-qrcode-scan.png" class="img-fluid" alt="QRIS Code">
                <p class="fw-bold mt-3">Total Pembayaran: <span id="qrisTotal"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL UNTUK MELIHAT GAMBAR ITEM YANG DIPESAN (DENGAN TOGGLE DEPAN/BELAKANG) --}}
{{-- Dicopy dari konfirmasi.blade.php agar bisa diakses di halaman checkout --}}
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const citySelect = document.getElementById('city');
    const subtotal = {{ $subtotal ?? 0 }}; 
    
    const shippingCostDisplayEl = document.getElementById('shippingCostDisplay');
    const totalEl = document.getElementById('checkoutTotal');
    const qrisTotalEl = document.getElementById('qrisTotal');
    const shippingCostInput = document.getElementById('shipping_cost');
    const totalAmountInput = document.getElementById('total_amount');
    const paymentMethodRadios = document.querySelectorAll('input[name="payment_method"]');
    const uploadProofSection = document.getElementById('uploadProofSection');
    const buktiPembayaranInput = document.getElementById('bukti_pembayaran');
    const buktiError = document.getElementById('buktiError');
    const checkoutForm = document.getElementById('checkoutForm');
    const instructionContent = document.getElementById('instructionContent'); 
    const paymentInstructionsSection = document.getElementById('paymentInstructionsSection'); 

    // Elemen modal pratinjau desain
    const itemDesignPreviewModal = document.getElementById('itemDesignPreviewModal');
    let modalItemDesignImage, btnShowFrontDesign, btnShowBackDesign;
    let currentFrontSrc = '';
    let currentBackSrc = '';

    if (itemDesignPreviewModal) {
        modalItemDesignImage = itemDesignPreviewModal.querySelector('#modalItemDesignImage');
        btnShowFrontDesign = itemDesignPreviewModal.querySelector('#btnShowFrontDesign');
        btnShowBackDesign = itemDesignPreviewModal.querySelector('#btnShowBackDesign');

        itemDesignPreviewModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget; // Tombol <a> yang diklik (gambar item)
            currentFrontSrc = button.getAttribute('data-front-src');
            currentBackSrc = button.getAttribute('data-back-src');

            // Tampilkan desain depan secara default saat modal terbuka
            modalItemDesignImage.src = currentFrontSrc;
            btnShowFrontDesign.classList.add('active');
            btnShowBackDesign.classList.remove('active');

            // Sembunyikan tombol 'Belakang' jika tidak ada desain belakang (atau jika sama dengan depan/placeholder)
            if (!currentBackSrc || currentBackSrc.includes('placeholder.png') || currentBackSrc === currentFrontSrc) {
                btnShowBackDesign.style.display = 'none';
            } else {
                btnShowBackDesign.style.display = 'inline-block'; // Tampilkan lagi jika ada
            }
        });

        if (btnShowFrontDesign) {
            btnShowFrontDesign.addEventListener('click', function() {
                modalItemDesignImage.src = currentFrontSrc;
                btnShowFrontDesign.classList.add('active');
                btnShowBackDesign.classList.remove('active');
            });
        }

        if (btnShowBackDesign) {
            btnShowBackDesign.addEventListener('click', function() {
                modalItemDesignImage.src = currentBackSrc;
                btnShowBackDesign.classList.add('active');
                btnShowFrontDesign.classList.remove('active');
            });
        }
    }


    const formatCurrency = amount => 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);

    function updateTotal() {
        const selectedOption = citySelect.options[citySelect.selectedIndex];
        const shippingCost = parseInt(selectedOption.dataset.cost) || 0;
        let finalTotal = subtotal + shippingCost; // Gunakan subtotal dari Blade

        shippingCostDisplayEl.textContent = formatCurrency(shippingCost);
        shippingCostInput.value = shippingCost;
        totalEl.textContent = formatCurrency(finalTotal);
        totalAmountInput.value = finalTotal;

        qrisTotalEl.textContent = formatCurrency(finalTotal); 
    }

    function updatePaymentUI() {
        const selectedPaymentMethod = document.querySelector('input[name="payment_method"]:checked');
        
        // Atur default untuk menyembunyikan semua section terlebih dahulu
        uploadProofSection.style.display = 'none';
        buktiPembayaranInput.removeAttribute('required');
        buktiPembayaranInput.value = ''; 
        buktiError.style.display = 'none'; 
        paymentInstructionsSection.style.display = 'none'; 
        instructionContent.innerHTML = ''; 

        if (selectedPaymentMethod) {
            switch (selectedPaymentMethod.value) {
                case 'BCA Transfer':
                case 'GoPay':
                case 'DANA':
                case 'QRIS': // <-- Tambahkan QRIS di sini
                    uploadProofSection.style.display = 'block';
                    buktiPembayaranInput.setAttribute('required', 'required');
                    paymentInstructionsSection.style.display = 'block';
                    // Instruksi khusus untuk QRIS bisa ditambahkan di sini
                    if (selectedPaymentMethod.value === 'QRIS') {
                        instructionContent.innerHTML = `
                            <p>Setelah memindai QRIS dan melakukan pembayaran, mohon unggah bukti screenshot pembayaran Anda di bawah.</p>
                            <p class="small text-muted">Pastikan screenshot terlihat jelas total pembayaran dan transaksi berhasil.</p>
                        `;
                    } else if (selectedPaymentMethod.value === 'BCA Transfer') {
                        instructionContent.innerHTML = `
                            <p>Transfer ke rekening berikut:</p>
                            <ul>
                                <li>Bank: <strong>BCA</strong></li>
                                <li>Nomor Rekening: <strong>1234567890</strong></li>
                                <li>Atas Nama: <strong>PT Sablon Jaya</strong></li>
                            </ul>
                            <p class="small text-muted">Mohon unggah bukti transfer setelah melakukan pembayaran.</p>
                        `;
                    } else { // GoPay atau DANA
                        instructionContent.innerHTML = `
                            <p>Lakukan pembayaran ke nomor ${selectedPaymentMethod.value} berikut:</p>
                            <ul>
                                <li>Nomor HP: <strong>081234567890</strong></li>
                                <li>Atas Nama: <strong>PT Sablon Jaya</strong></li>
                            </ul>
                            <p class="small text-muted">Mohon unggah screenshot bukti pembayaran dari aplikasi ${selectedPaymentMethod.value}.</p>
                        `;
                    }
                    // Jika QRIS dipilih, modal akan terbuka secara otomatis oleh data-bs-toggle
                    break;
                default:
                    // Untuk metode pembayaran lain yang mungkin tidak memerlukan upload
                    break;
            }
        }
        updateTotal(); 
    }

    citySelect.addEventListener('change', updateTotal);

    paymentMethodRadios.forEach(radio => {
        radio.addEventListener('change', updatePaymentUI);
    });

    // Validasi form saat submit
    checkoutForm.addEventListener('submit', function(event) {
        const selectedPaymentMethod = document.querySelector('input[name="payment_method"]:checked');
        
        // Periksa lagi validasi bukti pembayaran di sisi klien
        if (selectedPaymentMethod && 
            (selectedPaymentMethod.value === 'BCA Transfer' || selectedPaymentMethod.value === 'GoPay' || selectedPaymentMethod.value === 'DANA' || selectedPaymentMethod.value === 'QRIS')) { // <-- Tambahkan QRIS di sini
            if (!buktiPembayaranInput.files.length) {
                buktiError.style.display = 'block';
                event.preventDefault(); // Mencegah form submit
                alert('Mohon unggah bukti pembayaran untuk metode ini.');
            } else {
                buktiError.style.display = 'none';
            }
        }
    });

    // Panggil saat halaman pertama kali dimuat untuk inisialisasi
    updateTotal();
    updatePaymentUI(); // Penting untuk inisialisasi tampilan metode pembayaran saat halaman dimuat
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

    /* GAMBAR METODE PEMBAYARAN (Diperbaiki Ukuran) */
    .payment-option img {
        height: 35px; /* Kontrol tinggi gambar logo */
        max-width: 100px; /* Batasi lebar maksimal agar tidak terlalu besar */
        object-fit: contain; /* Gambar akan pas di dalam kotak tanpa terdistorsi */
        width: auto; /* Biarkan lebar mengikuti proporsi aslinya */
        flex-shrink: 0; /* Jangan biarkan gambar menyusut */
    }
    .payment-option .form-check-label {
        align-items: center;
        gap: 0.5rem; /* Kurangi gap jika ingin gambar dan teks lebih dekat */
    }
    .payment-option span {
        margin-left: 0.5rem; /* Tambah sedikit jarak antara gambar dan teks */
        flex-grow: 1; /* Biarkan teks mengisi ruang yang tersedia */
        white-space: nowrap; /* Cegah teks "BCA Transfer" pecah baris */
    }


    /* ITEM DI RINGKASAN PESANAN CHECKOUT (Diperbaiki Ukuran dan Klikability) */
    .item-preview-thumb-wrapper-checkout { 
        width: 170px; /* Ukuran lebih besar untuk gambar ringkasan */
        height: 150px; /* Ukuran lebih besar */
        position: relative;
        border: 1px solid var(--bs-gray-300);
        border-radius: 0.5rem;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fff;
        padding: 0.25rem;
        cursor: pointer;
    }

    .item-preview-thumb-wrapper-checkout .checkout-item-image {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    
    /* Overlay untuk menunjukkan gambar bisa diklik (di checkout) */
    .item-preview-thumb-wrapper-checkout .view-detail-overlay {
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
    .item-preview-thumb-wrapper-checkout .view-detail-overlay .fa-search-plus {
        font-size: 1.5rem;
        margin-bottom: 5px;
    }
    .item-preview-thumb-wrapper-checkout:hover .view-detail-overlay {
        opacity: 1; /* Tampilkan saat hover */
    }
    .item-preview-thumb-wrapper-checkout:hover .checkout-item-image {
        transform: scale(1.1); /* Zoom gambar sedikit saat hover */
        opacity: 0.8; /* Sedikit transparan */
    }

    /* Gaya untuk Flip Card di Ringkasan Pesanan Checkout */
    .flip-card-summary-checkout {
        background-color: transparent;
        width: 100%; 
        height: 100%;
        perspective: 1000px; 
        border: none; 
        border-radius: 5px; /* Match wrapper border-radius */
        overflow: hidden; 
    }

    .flip-card-inner-summary-checkout {
        position: relative;
        width: 100%;
        height: 100%;
        text-align: center;
        transition: transform 0.8s;
        transform-style: preserve-3d;
    }

    .d-flex.mb-3:hover .flip-card-inner-summary-checkout {
        transform: rotateY(180deg);
    }

    .flip-card-front-summary-checkout, .flip-card-back-summary-checkout {
        position: absolute;
        width: 100%;
        height: 100%;
        -webkit-backface-visibility: hidden; 
        backface-visibility: hidden;
    }

    .flip-card-front-summary-checkout img, .flip-card-back-summary-checkout img {
        width: 100%;
        height: 100%;
        object-fit: contain; 
        border-radius: 5px;
    }

    .flip-card-back-summary-checkout {
        transform: rotateY(180deg);
    }


    /* Umum untuk thumb di riwayat (tetap 90x90) - pastikan tidak konflik */
    .item-preview-thumb-wrapper {
        width: 90px;
        height: 90px;
    }
    .item-preview-thumb {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    /* ... (sisa CSS item-preview-thumb-wrapper dan overlay yang Anda miliki) ... */


    /* Item details vertical alignment (diperbaiki sedikit jarak) */
    .item-details-vertical p {
        margin-bottom: 0.1rem !important; /* Kurangi margin antar baris detail item */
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
    img.payment-method-icon-display { /* Style untuk gambar ikon pembayaran jika ada */
        max-height: 25px; /* Ukuran ikon pembayaran */
        vertical-align: middle;
        margin-right: 8px;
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
        .item-preview-thumb-wrapper,
        .item-preview-thumb-wrapper-checkout { /* Pastikan keduanya responsif */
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