@extends('layouts.app')

@section('title', 'Desain ' . $product['name'])

@section('content')
<section class="design-editor-section active" id="designEditor"> {{-- Mengganti class 'design-editor' agar tidak konflik jika ada style global lain --}}
    <div class="container">
        <a href="{{ route('produk') }}" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Kembali Pilih Produk</a>
        <div class="product-info">
            <h2 class="product-title" id="productTitle">{{ $product['name'] }}</h2>
            <div class="product-price" id="productPrice">{{ 'Rp ' . number_format($product['price'], 0, ',', '.') }}</div>
            <p class="text-muted small">(harga dapat berubah sesuai ukuran desain)</p>
        </div>

        <div class="row">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <div class="product-display-container">
                    <div class="product-display" id="productDisplay">
                        <img id="productImage" src="{{ $product['images']['front'] }}" alt="Product" class="product-image">
                        <div class="design-canvas" id="designCanvas"></div>
                    </div>
                    <p class="text-muted text-center mt-3" id="productDescription">{{ $product['description'] }}</p>
                    <div class="view-tabs">
                        <div class="view-tab active" data-view="front">Depan</div>
                        <div class="view-tab" data-view="back">Belakang</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                {{-- Bagian Kontrol dan Opsi Produk --}}
                @include('partials.design-controls') {{-- Pastikan partial ini ada --}}
            </div>
        </div>
    </div>

    {{-- Modal-modal --}}
@include('partials.design-modals') {{-- Pastikan partial ini ada --}}
</section>
@endsection


@push('styles')
<style>
    /* === Gaya Spesifik Halaman Produk/Editor Desain === */

    /* Variabel CSS untuk kursor */
    :root {
        --cursor-grab: grab;
        --cursor-grabbing: grabbing;
        --handle-size: 16px; /* Ukuran handle yang lebih besar */
        --handle-border-size: 2px;
        --handle-color: #007bff; /* Warna handle */
        --handle-rotate-color: #28a745; /* Warna handle putar */
        --selection-border-color: #f0ff00; /* Kuning neon */
        --selection-shadow-color: rgba(240, 255, 0, 0.4);
    }

    /* Efek transisi antar section pada halaman produk */
    section {
        display: none;
        animation: fadeIn 0.5s ease;
    }
    section.active {
        display: block;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideDown { 
        from { transform: translateY(-30px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* Gaya Tombol Kustom (Digunakan di halaman ini) */
    .btn-custom-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        border: none;
        padding: 12px 25px;
        font-size: 1.1rem;
        font-weight: bold;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .btn-custom-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        color: white;
    }
    .btn-custom-secondary { /* Gunakan class btn-secondary Bootstrap langsung jika tidak ada kustomisasi signifikan */
        background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%); /* Warna Bootstrap secondary */
        color: white;
        border: none;
        padding: 12px 25px;
        font-size: 1.1rem;
        font-weight: bold;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .btn-custom-secondary:hover { 
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
        color: white;
    }

    /* Bagian Pemilihan Produk */
    .produk-section {
        padding: 40px 20px;
        text-align: center;
    }
    .section-title {
        font-size: 28px;
        margin-bottom: 30px;
        color: #333;
    }
    .produk-grid {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .produk-item {
        width: 200px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        padding: 16px;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        border: 2px solid transparent;
    }
    .produk-item:hover, .produk-item.selected {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 74, 153, 0.2);
        border-color: #004a99;
    }
    .produk-item img {
        width: 100%;
        border-radius: 12px;
        object-fit: cover;
        aspect-ratio: 1/1;
    }
    .produk-item h3 {
        margin-top: 10px;
        font-size: 18px;
        color: #333;
    }

    /* Bagian Editor Desain Utama */
    .design-editor-section { /* Mengganti nama class utama */
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        padding: 2rem;
        margin: 2rem auto;
        max-width: 960px;
        position: relative;
    }
    #backToSelectBtn { /* Jika tombol ini ada di partial lain, biarkan stylenya tetap */
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 10;
    }
    .product-info {
        margin-bottom: 1rem;
        padding-top: 35px;
        text-align: center;
    }
    .product-title {
        color: #004a99;
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }
    .product-price {
        color: #e74c3c;
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 1rem;
    }

    /* FIX: product-display dan design-canvas positioning dan ukuran */
    .product-display-container { /* Tambahkan ini jika belum ada */
        position: relative;
        width: 100%;
        max-width: 600px;
        margin: auto;
        display: flex;
        flex-direction: column; /* Mengatur item agar di bawah satu sama lain */
        align-items: center; /* Memusatkan gambar dan kanvas */
    }

    .product-display {
        position: relative;
        width: 100%;
        height: auto; /* Memungkinkan tinggi gambar menyesuaikan lebar */
        display: flex;
        justify-content: center;
        align-items: center;
        padding-bottom: 10px;
    }
    .product-image {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        position: relative;
        z-index: 1;
    }
    .design-canvas {
        position: absolute;
        top: 22%; 
        left: 50%;
        transform: translateX(-50%);
        width: 50%; 
        height: 60%;
        border: 2px dashed transparent;
        border-radius: 8px;
        overflow: hidden;
        transition: border-color 0.3s ease;
        z-index: 2;
    }
    .design-canvas:hover {
        border-color: rgba(0, 38, 255, 0.5);
    }

    /* Elemen Desain (Gambar/Teks) yang Diperbaiki */
    .design-element {
        position: absolute;
        cursor: var(--cursor-grab); /* Menggunakan variabel kursor */
        user-select: none;
        box-sizing: border-box;
        border: 2px solid transparent; /* Border default transparan */
        transition: box-shadow 0.2s ease, border-color 0.2s ease; /* Transisi untuk seleksi */
    }
    .design-element:hover {
        box-shadow: 0 0 8px rgba(0,0,0,0.2); /* Sedikit bayangan saat hover */
    }
    .design-element svg { 
        width: 100%;
        height: 100%;
        pointer-events: none; 
    }
    .design-element.selected {
        border: 2px solid var(--selection-border-color); /* Border kuning neon saat terpilih */
        box-shadow: 0 0 15px var(--selection-shadow-color), 0 0 5px rgba(0,0,0,0.3); /* Bayangan lebih menonjol */
        z-index: 15;
    }

    /* Resize Handles (pegangan untuk mengubah ukuran) yang Diperbesar dan Diperjelas */
    .resize-handle {
        position: absolute;
        background: var(--handle-color); /* Warna biru */
        border: var(--handle-border-size) solid white;
        width: var(--handle-size); /* Ukuran lebih besar */
        height: var(--handle-size);
        opacity: 0; /* Sembunyikan secara default */
        transition: opacity 0.2s;
        z-index: 10;
        border-radius: 50%; /* Default bulat */
        box-shadow: 0 0 5px rgba(0,0,0,0.3);
    }
    .resize-handle.n, .resize-handle.s, .resize-handle.w, .resize-handle.e {
        border-radius: 2px; /* Handle tengah kotak */
    }
    .resize-handle.nw { top: calc(var(--handle-size) / -2); left: calc(var(--handle-size) / -2); cursor: nw-resize; }
    .resize-handle.ne { top: calc(var(--handle-size) / -2); right: calc(var(--handle-size) / -2); cursor: ne-resize; }
    .resize-handle.sw { bottom: calc(var(--handle-size) / -2); left: calc(var(--handle-size) / -2); cursor: sw-resize; }
    .resize-handle.se { bottom: calc(var(--handle-size) / -2); right: calc(var(--handle-size) / -2); cursor: se-resize; }
    .resize-handle.n { top: calc(var(--handle-size) / -2); left: 50%; transform: translateX(-50%); cursor: n-resize; }
    .resize-handle.s { bottom: calc(var(--handle-size) / -2); left: 50%; transform: translateX(-50%); cursor: s-resize; }
    .resize-handle.w { left: calc(var(--handle-size) / -2); top: 50%; transform: translateY(-50%); cursor: w-resize; }
    .resize-handle.e { right: calc(var(--handle-size) / -2); top: 50%; transform: translateY(-50%); cursor: e-resize; }

    /* Rotate Handle (pegangan untuk memutar) yang Diperbesar dan Diperjelas */
    .rotate-handle {
        position: absolute;
        background: var(--handle-rotate-color); /* Warna hijau */
        border: var(--handle-border-size) solid white;
        border-radius: 50%;
        width: var(--handle-size) + 4px; /* Sedikit lebih besar dari resize handle */
        height: var(--handle-size) + 4px;
        top: calc(var(--handle-size) * -2); /* Di atas elemen, jarak lebih jauh */
        left: 50%;
        transform: translateX(-50%);
        cursor: var(--cursor-grab); /* Kursor grab saat bisa diputar */
        opacity: 0; /* Sembunyikan secara default */
        transition: opacity 0.2s;
        z-index: 10;
        box-shadow: 0 0 5px rgba(0,0,0,0.3);
    }
    .design-element.selected .resize-handle,
    .design-element.selected .rotate-handle {
        opacity: 1; /* Tampilkan handle saat elemen terpilih */
    }

    /* Tab Tampilan (Depan/Belakang) */
    .view-tabs {
        display: flex;
        justify-content: center;
        margin-top: 1rem;
        gap: 10px;
    }
    .view-tab {
        background: #f8f9fa;
        border: 2px solid #dee2e6;
        padding: 8px 20px;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
        color: #333;
    }
    .view-tab.active {
        background: #004a99;
        border-color: #004a99;
        color: white;
    }

    /* Panel Kontrol */
    .control-buttons {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 1.5rem;
    }
    .product-options-panel {
        background-color: #f8f9fa;
        padding: 1.5rem;
        border-radius: 20px;
        box-shadow: inset 0 1px 5px rgba(0,0,0,0.05);
    }
    .form-group label {
        margin-bottom: 1.5rem;
    }

    /* Pilihan Warna */
    .color-options {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin: 10px 0;
    }
    .color-option {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        cursor: pointer;
        border: 3px solid transparent;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2); 
        transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
    }
    .color-option:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }
    .color-option.selected {
        border-color: #004a99; 
        transform: scale(1.1);
        box-shadow: 0 4px 10px rgba(0, 74, 153, 0.4);
    }
    /* Khusus untuk warna putih agar terlihat border saat tidak terpilih */
    .color-option[style*="background-color: white;"] {
        border: 1px solid #ccc; 
    }
    .color-option.selected[style*="background-color: white;"] {
        border-color: #004a99; 
    }

    /* FIX: Modal Umum (termasuk close-modal-btn dan gaya font) */
    .modal-overlay { /* Ini untuk modal custom yang Anda buat manual */
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.6);
        z-index: 1050;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease;
        visibility: hidden;
        opacity: 0;
        transition: opacity 0.3s ease, visibility 0.3s ease;
    }
    .modal-overlay.active {
        visibility: visible;
        opacity: 1;
    }
    .modal-content { /* Ini untuk modal custom Anda */
        background: white;
        padding: 2rem;
        border-radius: 10px;
        width: 90%;
        max-width: 500px;
        position: relative;
        animation: slideDown 0.4s ease forwards;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        overflow-y: auto;
        max-height: 90vh;
    }
    .close-modal-btn {
        position: absolute !important;
        top: 8px !important;
        right: 10px !important;
        width: 28px !important;
        height: 28px !important;
        background-color: rgb(31, 62, 236) !important;
        color: #fff !important;
        font-size: 18px !important;
        font-weight: bold !important;
        border: none !important;
        border-radius: 50% !important;
        line-height: 1 !important;
        padding: 0 !important;
        margin: 0 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer !important;
        z-index: 9999 !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        transition: background-color 0.3s ease;
    }
    .close-modal-btn:hover {
        background-color: #c82333 !important;
    }

    /* FIX: Gaya Font di modal (textModal) */
    #fontFamilySelect {
        width: 100%;
        box-sizing: border-box;
        padding: .375rem .75rem;
        height: auto;
    }

    /* Responsiveness */
    @media screen and (max-width: 768px) {
        .design-editor-section {
            padding: 1rem;
        }
        .product-info {
            padding-top: 15px;
        }
        .design-canvas {
            /* Sesuaikan ukuran dan posisi kanvas untuk mobile jika diperlukan */
            top: 24%;
            width: 55%;
            height: 60%;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ===================================
    // FUNGSI PEMBANTU: asset() di JavaScript
    
    function asset(path) {
        return `{{ asset('') }}${path}`; 
    }

    // ===================================
    // INISIALISASI DATA DARI CONTROLLER
    // ===================================
    const productDetails = @json($product); 
    let currentProduct = { 
        id: productDetails.id, 
        name: productDetails.name,
        price: productDetails.price, 
        description: productDetails.description,
        initial_images: productDetails.images, 
        colors_images: productDetails.colors_images,
        sizes_available: productDetails.sizes_available || [], 
        stock: productDetails.stock || 0 
        
    };
    
    // ===================================
    // KONFIGURASI & VARIABEL EDITOR
    // ===================================
    const baseDesignFee = 7000;
    const incrementalDesignFee = 4000;
    const areaPerStep = 25000; // Area per langkah untuk biaya tambahan. Contoh: 25000 piksel persegi.

    const designColorList = ['#000000', '#FFFFFF', '#e74c3c', '#3498db', '#2ecc71', '#f1c40f', '#9b59b6']; 
    
    const productColors = [
        { name: 'Putih', code: 'white', hex: '#FFFFFF' },
        { name: 'Hitam', code: 'black', hex: '#000000' },
    ];
    let selectedProductColor = productColors[0].code; 
    
    let currentView = 'front'; 
    let selectedElement = null;
    let textColor = designColorList[0]; 
    let designState = { front: '', back: '' }; 
    let isGeneratingPreview = false;
    
    // DOM Elements
    const deleteElementBtn = document.getElementById('deleteElementBtn');
    const designCanvas = document.getElementById('designCanvas');
    const productImage = document.getElementById('productImage'); 
    const uploadBtnTrigger = document.getElementById('uploadBtnTrigger');
    const textBtnTrigger = document.getElementById('textBtnTrigger');
    const allModals = document.querySelectorAll('.modal-overlay');
    const closeModalBtns = document.querySelectorAll('.close-modal-btn');
    const addToCartBtn = document.getElementById('addToCartBtn');
    const orderNowBtn = document.getElementById('orderNowBtn');

    const productColorOptionsContainer = document.getElementById('productColorOptions');
    const textColorOptionsContainer = document.getElementById('textColorOptions'); 
    
    // Konfigurasi HTML2Canvas
    const CANVAS_CONFIG = {
        scale: 2, 
        useCORS: true,
        backgroundColor: null,
        allowTaint: true,
        letterRendering: true,
        logging: false,
        width: 1200, 
        height: 1200, 
        pixelRatio: window.devicePixelRatio || 1
    };

    // Helper -- ambil koordinat clientX/clientY dari event mouse atau touch
    function getClientXY(evt) {
        if (!evt) return { clientX: 0, clientY: 0 };
        if (evt.touches && evt.touches[0]) {
            return { clientX: evt.touches[0].clientX, clientY: evt.touches[0].clientY };
        }
        if (evt.changedTouches && evt.changedTouches[0]) {
            return { clientX: evt.changedTouches[0].clientX, clientY: evt.changedTouches[0].clientY };
        }
        return { clientX: evt.clientX, clientY: evt.clientY };
    }

    // ===================================
    // FUNGSI UTILITAS GAMBAR & DESAIN
    // ===================================
    function preloadImage(src) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.crossOrigin = 'anonymous'; 
            img.onload = () => resolve(img);
            img.onerror = reject;
            img.src = src;
        });
    }
    
    function optimizeImageElement(element) {
        if (element.dataset.type === 'image') {
            const bgImage = element.style.backgroundImage;
            if (bgImage) {
                const src = bgImage.slice(5, -2); 
                preloadImage(src).then(img => {
                    element.style.backgroundImage = `url(${src})`;
                    element.style.backgroundSize = 'cover';
                    element.style.backgroundRepeat = 'no-repeat';
                    element.style.backgroundPosition = 'center';
                    element.style.imageRendering = 'high-quality';
                }).catch(err => {
                    console.warn('Failed to preload image:', err);
                });
            }
        }
    }
    
    function enhanceTextRendering(element) {
        if (element.dataset.type === 'text') {
            const svg = element.querySelector('svg');
            const text = element.querySelector('text');
            
            if (svg && text) {
                svg.style.shapeRendering = 'geometricPrecision';
                svg.style.textRendering = 'optimizeLegibility';
                text.style.fontSmooth = 'always';
                text.style.webkitFontSmoothing = 'antialiased';
                text.style.mozOsxFontSmoothing = 'grayscale';
                
                const bbox = text.getBBox();
                const padding = 10;
                svg.setAttribute('viewBox', `${bbox.x - padding} ${bbox.y - padding} ${bbox.width + 2*padding} ${bbox.height + 2*padding}`);
            }
        }
    }
    
    // ===================================
    // FUNGSI UTAMA UNTUK INISIALISASI APLIKASI
    // ===================================
    function initialize() {
        populateProductColorOptions(); 
        
        if (textColorOptionsContainer) { 
            populateDesignColorOptions(); 
        }

        updateDynamicPrice();
        setupEventListeners();
        setupViewSwitching();
        setupGlobalEventListeners();
        
        // --- BARU: Panggil populateSizeOptions ---
        populateSizeOptions(); // Ini akan mengisi dropdown ukuran
        // --- AKHIR BARU ---

        if (currentProduct.colors_images) {
            for (const colorCode in currentProduct.colors_images) {
                if (currentProduct.colors_images[colorCode]) { 
                    preloadImage(asset(currentProduct.colors_images[colorCode].front));
                    preloadImage(asset(currentProduct.colors_images[colorCode].back));
                }
            }
        }
        
        updateProductImageColor(selectedProductColor, currentView); 
    }
    // Fungsi baru untuk mengisi dropdown pilihan ukuran
    function populateSizeOptions() {
        const productSizeSelect = document.getElementById('productSizeSelect');
        productSizeSelect.innerHTML = ''; // Kosongkan opsi yang ada

        if (currentProduct.sizes_available && currentProduct.sizes_available.length > 0) {
            currentProduct.sizes_available.forEach(size => {
                const option = document.createElement('option');
                option.value = size;
                option.textContent = size;
                productSizeSelect.appendChild(option);
            });
        } else {
            // Jika tidak ada ukuran yang tersedia, tambahkan opsi default
            const option = document.createElement('option');
            option.value = '';
            option.textContent = 'Ukuran tidak tersedia';
            productSizeSelect.appendChild(option);
            productSizeSelect.disabled = true; // Nonaktifkan dropdown
        }
    }
    function setupEventListeners() {
        deleteElementBtn.addEventListener('click', deleteSelectedElement);
        document.getElementById('imageUpload').addEventListener('change', handleImageUpload);
        document.getElementById('addTextBtn').addEventListener('click', addText);
        
        addToCartBtn.addEventListener('click', submitDesign);
        orderNowBtn.addEventListener('click', submitDesign);
        uploadBtnTrigger.addEventListener('click', () => openModal('uploadModal'));
        textBtnTrigger.addEventListener('click', () => openModal('textModal'));
        
        closeModalBtns.forEach(btn => btn.addEventListener('click', () => closeModal(btn.dataset.modalId)));
        allModals.forEach(modal => modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(modal.id);
        }));

        if (productColorOptionsContainer) { 
            productColorOptionsContainer.addEventListener('click', e => {
                const target = e.target.closest('.color-option');
                if (target && target.dataset.colorCode) {
                    const currentSelected = productColorOptionsContainer.querySelector('.color-option.selected');
                    if (currentSelected) {
                        currentSelected.classList.remove('selected');
                    }
                    target.classList.add('selected');
                    selectedProductColor = target.dataset.colorCode; 
                    updateProductImageColor(selectedProductColor, currentView); 
                }
            });
        }
        
        if (textColorOptionsContainer) { 
            textColorOptionsContainer.addEventListener('click', e => {
                if (e.target.classList.contains('color-option')) {
                    const currentSelected = textColorOptionsContainer.querySelector('.selected');
                    if (currentSelected) {
                        currentSelected.classList.remove('selected');
                    }
                    e.target.classList.add('selected');
                    textColor = e.target.dataset.color;

                    if (selectedElement && selectedElement.dataset.type === 'text') {
                        const svgText = selectedElement.querySelector('text');
                        if (svgText) {
                            svgText.setAttribute('fill', textColor);
                        }
                    }
                }
            });
        }

    } 
    
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.classList.add('active');
    }
    
    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.classList.remove('active');
    }
    
    // Ganti fungsi submitDesign() yang lama dengan yang ini:
async function submitDesign(event) {
    event.preventDefault();
    
    if (isGeneratingPreview) {
        alert('Sedang memproses gambar, mohon tunggu...');
        return;
    }

    const button = event.currentTarget;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
    button.disabled = true;

    try {
        if (designCanvas.children.length === 0 && designState.front.trim() === '' && designState.back.trim() === '') {
            throw new Error('Desain masih kosong! Silakan tambahkan gambar atau teks.');
        }

        const selectedSize = document.getElementById('productSizeSelect').value;
        const selectedColorObj = productColors.find(c => c.code === selectedProductColor);
        const selectedColorName = selectedColorObj ? selectedColorObj.name : 'Unknown';

        saveCurrentDesignState();
        optimizeAllElements();

        const [frontBlueprint, frontPreview, backBlueprint, backPreview] = await Promise.all([
            generateBlueprint('front'),
            generateEnhancedDesignPreview('front'),
            generateBlueprint('back'),
            generateEnhancedDesignPreview('back')
        ]);

        // **PERBAIKAN UTAMA**: Tentukan redirect berdasarkan tombol yang diklik
        let redirectTarget = 'keranjang'; // default ke keranjang
        
        if (button.id === 'orderNowBtn') {
            redirectTarget = 'checkout'; // jika tombol "Pesan Sekarang" diklik
        } else if (button.id === 'addToCartBtn') {
            redirectTarget = 'keranjang'; // jika tombol "Tambah ke Keranjang" diklik
        }

        const orderData = {
            product_id: currentProduct.id,
            name: currentProduct.name,
            price: currentProduct.finalPrice || currentProduct.price,
            size: selectedSize,
            color: selectedColorName,
            redirect_to: redirectTarget, // **TAMBAHAN INI PENTING**
            design: {
                front: {
                    blueprint: frontBlueprint,
                    preview: frontPreview
                },
                back: {
                    blueprint: backBlueprint,
                    preview: backPreview
                }
            }
        };

        const response = await fetch('{{ route('order.store') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(orderData)
        });

        const result = await response.json();

        if (!response.ok) throw new Error(result.message || 'Gagal menyimpan pesanan.');

        alert(result.message);
        window.location.href = result.redirect_url;

    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan: ' + error.message);
    } finally {
        button.innerHTML = originalText;
        button.disabled = false;
    }
}
    
    function optimizeAllElements() {
        designCanvas.querySelectorAll('.design-element').forEach(element => {
            optimizeImageElement(element);
            enhanceTextRendering(element);
        });
    }
    
    async function generateBlueprint(view) {
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = designState[view] || ''; 
        return getDesignBlueprint(tempDiv);
    }
    
    async function generateEnhancedDesignPreview(view) {
        if (!designState[view] || designState[view].trim() === '') {
            return '';
        }

        isGeneratingPreview = true;

        const liveImageRect = document.getElementById('productImage').getBoundingClientRect();

        const tempProductDisplay = document.createElement('div');
        tempProductDisplay.style.cssText = `
            position: absolute;
            left: -9999px;
            top: -9999px;
            width: ${liveImageRect.width}px; 
            height: ${liveImageRect.height}px;
            background: transparent;
            overflow: hidden;
        `;

        try {
            const tempProductImage = document.createElement('img');
            tempProductImage.src = asset(currentProduct.colors_images[selectedProductColor][view]); 
            tempProductImage.style.cssText = `width: 100%; height: 100%; object-fit: contain;`;

            const tempDesignCanvas = document.createElement('div');
            const originalCanvasStyles = window.getComputedStyle(document.getElementById('designCanvas'));
            tempDesignCanvas.style.cssText = `
                position: absolute; top: ${originalCanvasStyles.top}; left: ${originalCanvasStyles.left};
                width: ${originalCanvasStyles.width}; height: ${originalCanvasStyles.height};
                transform: ${originalCanvasStyles.transform}; pointer-events: none;
            `;
            
            const designElements = document.createElement('div');
            designElements.innerHTML = designState[view]; 
            designElements.querySelectorAll('.design-element').forEach(element => {
                element.querySelectorAll('.resize-handle, .rotate-handle').forEach(h => h.remove());
                element.classList.remove('selected');
            });
            
            tempDesignCanvas.appendChild(designElements);
            tempProductDisplay.appendChild(tempProductImage);
            tempProductDisplay.appendChild(tempDesignCanvas);
            document.body.appendChild(tempProductDisplay);

            // Preload gambar di temp div sebelum html2canvas
            const imagePromises = Array.from(tempProductDisplay.querySelectorAll('img')).map(img => {
                if (!img.complete) {
                    return new Promise((resolve, reject) => {
                        img.onload = resolve;
                        img.onerror = reject;
                    });
                }
                return Promise.resolve();
            });

            await Promise.all(imagePromises);

            const finalCanvasConfig = { ...CANVAS_CONFIG };
            delete finalCanvasConfig.width;
            delete finalCanvasConfig.height;

            const canvas = await html2canvas(tempProductDisplay, finalCanvasConfig);
            const dataUrl = canvas.toDataURL('image/png', 1.0);
            
            return dataUrl;

        } catch (error) {
            console.error('Gagal membuat pratinjau:', error);
            return '';
        } finally {
            if (document.body.contains(tempProductDisplay)) {
                document.body.removeChild(tempProductDisplay);
            }
            isGeneratingPreview = false;
        }
    }
    
    // Fungsi untuk mengisi pilihan warna kaos di UI
    function populateProductColorOptions() {
        if (!productColorOptionsContainer) return; 

        productColorOptionsContainer.innerHTML = ''; 
        productColors.forEach((color, index) => {
            const colorDiv = document.createElement('div');
            colorDiv.className = 'color-option';
            colorDiv.style.backgroundColor = color.hex;
            colorDiv.title = color.name;
            colorDiv.dataset.colorCode = color.code; 
            
            if (color.code === 'white' || color.hex === '#FFFFFF') { 
                colorDiv.style.border = '1px solid #ccc';
            }

            if (color.code === selectedProductColor) { 
                colorDiv.classList.add('selected');
            }
            productColorOptionsContainer.appendChild(colorDiv);
        });
    }

    // Fungsi untuk mengisi pilihan warna teks desain
    function populateDesignColorOptions() {
        if (!textColorOptionsContainer) return; 

        textColorOptionsContainer.innerHTML = designColorList.map((c, index) =>
            `<div class="color-option ${index === 0 ? 'selected' : ''}" style="background: ${c}; ${c==='#FFFFFF' ? 'border: 1px solid #ccc' : ''}" data-color="${c}"></div>`
        ).join('');
        
        textColorOptionsContainer.addEventListener('click', e => {
            if (e.target.classList.contains('color-option')) {
                const currentSelected = textColorOptionsContainer.querySelector('.selected');
                if (currentSelected) {
                    currentSelected.classList.remove('selected');
                }
                e.target.classList.add('selected');
                textColor = e.target.dataset.color;

                if (selectedElement && selectedElement.dataset.type === 'text') {
                    const svgText = selectedElement.querySelector('text');
                    if (svgText) {
                        svgText.setAttribute('fill', textColor);
                    }
                }
            }
        });
    }

    // Fungsi utama yang mengubah gambar kaos berdasarkan warna dan tampilan
    function updateProductImageColor(colorCode, view) {
        if (!currentProduct || !currentProduct.colors_images || !currentProduct.colors_images[colorCode] || !currentProduct.colors_images[colorCode][view]) {
            console.warn(`Gambar untuk warna kaos: '${colorCode}' dan tampilan: '${view}' tidak ditemukan di data produk.`);
            productImage.src = ''; 
            return;
        }
        
        const imagePath = currentProduct.colors_images[colorCode][view];
        productImage.src = asset(imagePath); 
    }
    
    function saveCurrentDesignState() { 
        designState[currentView] = designCanvas.innerHTML; 
    }
    
    function switchView(view) {
        if (!currentProduct || currentView === view) return;
        
        saveCurrentDesignState(); 
        currentView = view; 
        
        updateProductImageColor(selectedProductColor, currentView); 
        
        designCanvas.innerHTML = designState[view] || '';
        
        designCanvas.querySelectorAll('.design-element').forEach(el => {
            makeDraggable(el);
            addResizeHandles(el);
            optimizeImageElement(el);
            enhanceTextRendering(el);
        });
        
        document.querySelectorAll('.view-tab').forEach(t => t.classList.toggle('active', t.dataset.view === view));
    }
    
    function getDesignBlueprint(canvasContainer) {
        const elements = [];
        canvasContainer.querySelectorAll('.design-element').forEach(el => {
            const transform = window.getComputedStyle(el).transform;
            let rotation = 0;
            if (transform !== 'none') {
                const matrix = transform.match(/^matrix\((.+)\)$/);
                if (matrix) {
                    const values = matrix[1].split(', ').map(parseFloat);
                    rotation = Math.round(Math.atan2(values[1], values[0]) * (180 / Math.PI));
                }
            }
            
            const elementData = {
                type: el.dataset.type,
                left: el.style.left,
                top: el.style.top,
                width: el.style.width,
                height: el.style.height,
                rotation: rotation,
            };
            
            if (elementData.type === 'image') {
                elementData.src = el.style.backgroundImage.slice(5, -2);
            } else if (elementData.type === 'text') {
                const svgText = el.querySelector('text');
                if (svgText) {
                    elementData.text = svgText.textContent;
                    elementData.fontFamily = svgText.getAttribute('font-family');
                    elementData.fill = svgText.getAttribute('fill');
                    elementData.fontSize = svgText.getAttribute('font-size');
                }
            }
            
            elements.push(elementData);
        });
        return elements;
    }
    
    function calculateAreaFromHTML(htmlString) {
        if (!htmlString || htmlString.trim() === '') return 0;
        
        const tempDiv = document.createElement('div');
        tempDiv.style.cssText = 'position: absolute; visibility: hidden; top: -9999px;';
        document.body.appendChild(tempDiv);
        tempDiv.innerHTML = htmlString;
        
        let totalArea = 0;
        tempDiv.querySelectorAll('.design-element').forEach(el => {
            const width = parseFloat(el.style.width) || 0;
            const height = parseFloat(el.style.height) || 0;
            totalArea += width * height;
        });
        
        document.body.removeChild(tempDiv);
        return totalArea;
    }
    
    function updateDynamicPrice() {
        if (!currentProduct) return;
        
        saveCurrentDesignState(); 
        let designCost = 0;
        const frontArea = calculateAreaFromHTML(designState.front);
        const backArea = calculateAreaFromHTML(designState.back);
        const grandTotalDesignArea = frontArea + backArea;
        
        if (grandTotalDesignArea > 0) {
            designCost = baseDesignFee; 
            const numberOfIncrementalUnits = Math.ceil(grandTotalDesignArea / areaPerStep); 
            designCost += numberOfIncrementalUnits * incrementalDesignFee;
        }

        const basePriceInt = Math.round(currentProduct.price); // Pastikan harga dasar adalah integer
        const designCostInt = Math.round(designCost); // Pastikan biaya desain adalah integer

        const finalPrice = basePriceInt + designCostInt; 
        // --- AKHIR PERBAIKAN PEMBULATAN HARGA ---

        document.getElementById('productPrice').textContent = new Intl.NumberFormat('id-ID', { 
            style: 'currency', 
            currency: 'IDR', 
            minimumFractionDigits: 0, 
            maximumFractionDigits: 0  // Pastikan tidak ada desimal di tampilan
        }).format(finalPrice);
        
        currentProduct.finalPrice = finalPrice;
    }
    
    function setupViewSwitching(){
        document.querySelectorAll('.view-tab').forEach(tab => tab.addEventListener('click', function () {
            switchView(this.dataset.view);
        }));
    }
    
    function handleImageUpload(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        if (!file.type.startsWith('image/')) {
            alert('Silakan pilih file gambar yang valid!');
            return;
        }
        
        if (file.size > 5 * 1024 * 1024) { 
            alert('Ukuran file terlalu besar! Maksimal 5MB.');
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(re) {
            addImageToCanvas(re.target.result);
        };
        reader.readAsDataURL(file);
        closeModal('uploadModal');
        e.target.value = '';
    }
    
    function addImageToCanvas(src) {
        const element = createDesignElement('image');
        element.style.backgroundImage = `url(${src})`;
        element.style.backgroundSize = 'cover';
        element.style.backgroundRepeat = 'no-repeat';
        element.style.backgroundPosition = 'center';
        element.style.imageRendering = 'high-quality';
        // --- PERBAIKAN UKURAN AWAL GAMBAR ---
        element.style.width = '150px'; // Ukuran default yang lebih masuk akal
        element.style.height = '150px';
        // --- AKHIR PERBAIKAN ---
        element.style.top = '25%';
        element.style.left = '25%';
        
        designCanvas.appendChild(element);
        selectElement(element);
        optimizeImageElement(element);
        updateDynamicPrice();
    }
    
    function addText() {
        const textInput = document.getElementById('textInput');
        const fontFamilySelect = document.getElementById('fontFamilySelect');
        const text = textInput.value.trim();

        if (!text) {
            alert('Masukkan teks terlebih dahulu!');
            return;
        }

        const element = createDesignElement('text');

        const fontSizePx = 32; // Tetapkan ukuran font dasar dalam piksel
        const fontFamily = fontFamilySelect.value;

        // Buat SVG dan textNode terlebih dahulu untuk pengukuran akurat
        const svgNS = "http://www.w3.org/2000/svg";
        const svg = document.createElementNS(svgNS, "svg");
        svg.setAttribute('width', '100%'); // Awalnya 100%
        svg.setAttribute('height', '100%'); // Awalnya 100%
        svg.setAttribute('preserveAspectRatio', 'xMidYMid meet');
        svg.style.shapeRendering = 'geometricPrecision';
        svg.style.textRendering = 'optimizeLegibility';

        const textNode = document.createElementNS(svgNS, 'text');
        textNode.textContent = text;
        textNode.setAttribute('font-family', fontFamily);
        textNode.setAttribute('font-size', `${fontSizePx}px`);
        textNode.setAttribute('fill', textColor); // Gunakan warna teks saat ini
        textNode.style.fontSmooth = 'always';
        textNode.style.webkitFontSmoothing = 'antialiased';
        textNode.style.mozOsxFontSmoothing = 'grayscale'; // Tambahkan ini juga

        // Penting: Masukkan SVG ke dalam elemen dan elemen ke DOM sementara
        // agar pengukuran getBBox() akurat
        svg.appendChild(textNode);
        element.appendChild(svg);
        // Masukkan elemen ke designCanvas SEBELUM mengukur bbox
        designCanvas.appendChild(element);

        // Setelah elemen ada di DOM, kita bisa mendapatkan bounding box yang akurat
        const bbox = textNode.getBBox();
        const padding = 10; // Tambahkan padding agar pegangan tidak terlalu mepet teks
        const finalWidth = bbox.width + (2 * padding);
        const finalHeight = bbox.height + (2 * padding);

        // Sesuaikan ukuran elemen dan viewBox SVG berdasarkan bbox yang sebenarnya
        element.style.width = `${finalWidth}px`;
        element.style.height = `${finalHeight}px`;

        svg.setAttribute('viewBox', `${bbox.x - padding} ${bbox.y - padding} ${finalWidth} ${finalHeight}`);

        // Set posisi awal di tengah canvas (atau di mana pun Anda inginkan)
        element.style.top = `calc(50% - ${finalHeight / 2}px)`;
        element.style.left = `calc(50% - ${finalWidth / 2}px)`;

        selectElement(element);
        enhanceTextRendering(element); // Panggil ini setelah semua atribut diset
        
        textInput.value = '';
        updateDynamicPrice();
        closeModal('textModal');
    }

    function createDesignElement(type) {
        const element = document.createElement('div');
        element.className = 'design-element';
        element.dataset.type = type;
        element.style.position = 'absolute';
        // element.style.cursor = 'move'; // Akan diatur via CSS class
        
        makeDraggable(element);
        addResizeHandles(element);
        
        element.addEventListener('click', (e) => {
            e.stopPropagation();
            selectElement(element);
        });
        
        return element;
    }
    
    function deleteSelectedElement() {
        if (!selectedElement) return;
        
        if (confirm('Anda yakin ingin menghapus elemen ini?')) {
            selectedElement.remove();
            selectElement(null);
            updateDynamicPrice();
        }
    }
    
    function selectElement(element) {
        document.querySelectorAll('.design-element.selected').forEach(el => el.classList.remove('selected'));
        
        if (element) {
            element.classList.add('selected');
            deleteElementBtn.style.display = 'block';
        } else {
            deleteElementBtn.style.display = 'none';
        }
        
        selectedElement = element;
    }
    
    function setupGlobalEventListeners() {
        document.addEventListener('keydown', e => { 
            if (e.key === 'Delete' && selectedElement) {
                deleteSelectedElement(); 
            }
        });
        
        document.addEventListener('click', e => {
            if (!e.target.closest('.design-element') && 
                !e.target.closest('.control-buttons') && 
                !e.target.closest('.modal-content') &&
                !e.target.closest('#productColorOptions') 
            ) {
                selectElement(null);
            }
        });
        
        designCanvas.addEventListener('click', (e) => {
            if (e.target === designCanvas) {
                selectElement(null);
            }
        });

        // Menambahkan event listener untuk mengubah kursor saat drag/resize/rotate
        document.addEventListener('mousedown', function(e) {
            if (e.target.classList.contains('design-element') && !e.target.classList.contains('resize-handle') && !e.target.classList.contains('rotate-handle')) {
                document.body.style.cursor = 'var(--cursor-grabbing)';
            }
            if (e.target.classList.contains('resize-handle')) {
                document.body.style.cursor = e.target.style.cursor; // Gunakan kursor dari handle
            }
            if (e.target.classList.contains('rotate-handle')) {
                document.body.style.cursor = 'var(--cursor-grabbing)';
            }
        });
        document.addEventListener('mouseup', function() {
            document.body.style.cursor = 'default';
        });
    }

    // -------------------------
    // makeDraggable (dengan dukungan touch)
    // -------------------------
    function makeDraggable(element) {
        function startDrag(e) {
            if (e.target.classList.contains('resize-handle') || e.target.classList.contains('rotate-handle')) return;
            e.preventDefault();
            e.stopPropagation();

            selectElement(element);

            const start = getClientXY(e);
            const startX = start.clientX;
            const startY = start.clientY;

            const initialLeft = element.offsetLeft;
            const initialTop = element.offsetTop;

            function dragHandler(ev) {
                ev.preventDefault();
                const p = getClientXY(ev);
                const deltaX = p.clientX - startX;
                const deltaY = p.clientY - startY;

                const newX = Math.max(0, Math.min(designCanvas.clientWidth - element.offsetWidth, initialLeft + deltaX));
                const newY = Math.max(0, Math.min(designCanvas.clientHeight - element.offsetHeight, initialTop + deltaY));

                element.style.left = newX + 'px';
                element.style.top = newY + 'px';
            }

            function endHandler() {
                document.removeEventListener('mousemove', dragHandler);
                document.removeEventListener('mouseup', endHandler);
                document.removeEventListener('touchmove', dragHandler);
                document.removeEventListener('touchend', endHandler);
                updateDynamicPrice();
            }

            document.addEventListener('mousemove', dragHandler);
            document.addEventListener('mouseup', endHandler);
            document.addEventListener('touchmove', dragHandler, { passive: false });
            document.addEventListener('touchend', endHandler);
        }

        element.addEventListener('mousedown', startDrag);
        element.addEventListener('touchstart', startDrag, { passive: false });
    }

    // -------------------------
    // addResizeHandles (tetap sama tapi touch-aware)
    // -------------------------
    function addResizeHandles(element) {
        element.querySelectorAll('.resize-handle, .rotate-handle').forEach(h => h.remove());
        
        const handles = ['nw', 'ne', 'sw', 'se', 'n', 's', 'w', 'e']; // Tambahkan handle tengah
        handles.forEach(dir => {
            const handle = document.createElement('div');
            handle.className = `resize-handle ${dir}`;
            element.appendChild(handle);

            // Mouse
            handle.addEventListener('mousedown', e => initResize(e, element, dir));
            // Touch
            handle.addEventListener('touchstart', e => initResize(e, element, dir), { passive: false });
        });
        
        const rotateHandle = document.createElement('div');
        rotateHandle.className = 'rotate-handle';
        element.appendChild(rotateHandle);
        rotateHandle.addEventListener('mousedown', e => initRotate(e, element));
        rotateHandle.addEventListener('touchstart', e => initRotate(e, element), { passive: false });
    }

    // -------------------------
    // initResize (dengan dukungan touch)
    // -------------------------
    function initResize(e, element, dir) {
        e.preventDefault();
        e.stopPropagation(); // Mencegah event klik pada elemen saat resize

        const start = getClientXY(e);
        const startX = start.clientX;
        const startY = start.clientY;
        const startWidth = element.offsetWidth;
        const startHeight = element.offsetHeight;
        const startLeft = element.offsetLeft;
        const startTop = element.offsetTop;
        
        const transform = window.getComputedStyle(element).transform;
        let angle = 0;
        if (transform !== 'none') {
            const matrix = transform.match(/^matrix\((.+)\)$/);
            if(matrix) {
                const values = matrix[1].split(', ').map(parseFloat);
                angle = Math.round(Math.atan2(values[1], values[0]) * (180 / Math.PI));
            }
        }
        
        const rad = angle * Math.PI / 180;
        const cos = Math.cos(rad);
        const sin = Math.sin(rad);
        
        function resizeHandler(me) {
            me.preventDefault();
            const p = getClientXY(me);
            let dx = p.clientX - startX;
            let dy = p.clientY - startY;
            
            let newWidth = startWidth;
            let newHeight = startHeight;
            let newLeft = startLeft;
            let newTop = startTop;
            
            // Logika untuk mengubah ukuran berdasarkan arah handle
            if (dir.includes('e')) newWidth = Math.max(20, startWidth + dx * cos + dy * sin);
            if (dir.includes('w')) {
                const widthChange = dx * cos + dy * sin;
                newWidth = Math.max(20, startWidth - widthChange);
                newLeft = startLeft + widthChange;
            }
            if (dir.includes('s')) newHeight = Math.max(20, startHeight + dy * cos - dx * sin);
            if (dir.includes('n')) {
                const heightChange = dy * cos - dx * sin;
                newHeight = Math.max(20, startHeight - heightChange);
                newTop = startTop + heightChange;
            }
            
            // Batasi ukuran minimum
            newWidth = Math.max(20, newWidth);
            newHeight = Math.max(20, newHeight);
            
            // Apply new size and position
            element.style.width = newWidth + 'px';
            element.style.height = newHeight + 'px';
            element.style.left = newLeft + 'px';
            element.style.top = newTop + 'px';
            
            updateDynamicPrice();
        }
        
        function endResize() {
            document.removeEventListener('mousemove', resizeHandler);
            document.removeEventListener('mouseup', endResize);
            document.removeEventListener('touchmove', resizeHandler);
            document.removeEventListener('touchend', endResize);
        }
        
        document.addEventListener('mousemove', resizeHandler);
        document.addEventListener('mouseup', endResize);
        document.addEventListener('touchmove', resizeHandler, { passive: false });
        document.addEventListener('touchend', endResize);
    }

    // -------------------------
    // initRotate (dengan dukungan touch)
    // -------------------------
    function initRotate(e, element) {
        e.preventDefault();
        e.stopPropagation(); // Mencegah event klik pada elemen saat rotate
        
        const rect = element.getBoundingClientRect();
        const centerX = rect.left + rect.width / 2;
        const centerY = rect.top + rect.height / 2;
        
        const currentTransform = window.getComputedStyle(element).transform;
        let initialAngle = 0;
        if (currentTransform !== 'none') {
            const matrix = currentTransform.match(/^matrix\((.+)\)$/);
            if (matrix) {
                const values = matrix[1].split(', ').map(parseFloat);
                initialAngle = Math.round(Math.atan2(values[1], values[0]) * (180 / Math.PI));
            }
        }
        
        const start = getClientXY(e);
        const startAngle = Math.atan2(start.clientY - centerY, start.clientX - centerX) * (180 / Math.PI);
        
        function rotateHandler(me) {
            me.preventDefault();
            const p = getClientXY(me);
            const currentMouseAngle = Math.atan2(p.clientY - centerY, p.clientX - centerX) * (180 / Math.PI);
            const newAngle = initialAngle + (currentMouseAngle - startAngle);
            element.style.transform = `rotate(${newAngle}deg)`;
        }
        
        function endRotate() {
            document.removeEventListener('mousemove', rotateHandler);
            document.removeEventListener('mouseup', endRotate);
            document.removeEventListener('touchmove', rotateHandler);
            document.removeEventListener('touchend', endRotate);
        }
        
        document.addEventListener('mousemove', rotateHandler);
        document.addEventListener('mouseup', endRotate);
        document.addEventListener('touchmove', rotateHandler, { passive: false });
        document.addEventListener('touchend', endRotate);
    }
    
    initialize(); 
});

// Form submit handler (tetap sama)
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById('design-form');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else {
                    alert(data.message || 'Berhasil!');
                }
            })
            .catch(error => {
                alert('Terjadi kesalahan saat mengirim data.');
                console.error(error);
            });
        });
    }
});
</script>
@endpush
