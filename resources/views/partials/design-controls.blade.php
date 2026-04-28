<form id="design-form" method="POST" action="{{ route('order.store') }}">
    @csrf

    <div class="control-buttons">
        <button type="button" class="btn btn-outline-primary" id="uploadBtnTrigger"><i class="fas fa-image"></i> Upload Gambar</button>
        <button type="button" class="btn btn-outline-primary" id="textBtnTrigger"><i class="fas fa-font"></i> Tambah Teks</button>
        <button type="button" class="btn btn-outline-danger" id="deleteElementBtn" style="display: none;"><i class="fas fa-trash-alt"></i> Hapus Elemen</button>
    </div>

    <hr>

    <div class="product-options-panel">
        <div class="form-group">
            <label for="productSizeSelect" class="font-weight-bold">Ukuran Kaos</label>
            <select id="productSizeSelect" class="form-control">
                {{-- Opsi akan diisi oleh JavaScript --}}
            </select>
        </div>

        <div class="form-group">
            <label class="font-weight-bold">Warna Kaos</label>
            <div id="productColorOptions" class="d-flex align-items-center" style="gap: 8px;">
                {{-- Warna kaos akan diisi JS --}}
            </div>
        </div>

        <details class="mt-2">
            <summary style="cursor: pointer; font-weight: bold; color: #007bff; font-size: 0.9rem;">Lihat Panduan Ukuran</summary>
            <div class="mt-2 p-3 small" style="border: 1px solid #eee; border-radius: 5px;">
                <p class="mb-1"><strong>Panduan Ukuran (Lebar x Panjang):</strong></p>
                <ul>
                    <li><strong>S:</strong> 47 cm x 67 cm</li>
                    <li><strong>M:</strong> 50 cm x 70 cm</li>
                    <li><strong>L:</strong> 53 cm x 73 cm</li>
                    <li><strong>XL:</strong> 56 cm x 75 cm</li>
                </ul>
            </div>
        </details>
    </div>

    <hr>

       <input type="hidden" name="redirect_to" id="redirect_to" value="keranjang">

    {{-- Tombol-tombol --}}
    <button type="button" class="btn btn-custom-primary w-100 mt-3" id="addToCartBtn">
        <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
    </button>
    <button type="button" class="btn btn-custom-secondary w-100 mt-2" id="orderNowBtn">
        <i class="fas fa-money-bill-wave"></i> Pesan Sekarang
    </button>
</form>

