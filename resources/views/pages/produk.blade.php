@extends('layouts.app')

@section('title', 'Pilih Produk Kustom')

@section('content')
<section class="produk-section">
    <h2 class="section-title">Pilih Jenis Kaos Anda</h2>
    <div class="produk-grid">
        {{-- Loop untuk menampilkan setiap produk --}}
        @foreach($products as $product) {{-- Pastikan variabelnya $products, bukan $allProducts --}}
        <a href="{{ route('product.show', $product->id) }}" class="produk-item">
            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
            <h3>{{ $product->name }}</h3>
            <p>Rp {{ number_format($product->base_price, 0, ',', '.') }}</p>
        </a>
        @endforeach
    </div>
</section>
@endsection

@push('styles')
<style>
    /* Anda bisa memindahkan gaya ini ke file CSS utama Anda */
    .produk-section {
        padding: 60px 20px;
        text-align: center;
    }
    .section-title {
        font-size: 2.5rem;
        margin-bottom: 40px;
        font-weight: bold;
    }
    .produk-grid {
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
    }
    .produk-item {
        width: 250px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        padding: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    .produk-item:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 35px rgba(0, 74, 153, 0.2);
        border-color: #007bff;
    }
    .produk-item img {
        width: 100%;
        border-radius: 12px;
        object-fit: cover;
        aspect-ratio: 1/1;
    }
    .produk-item h3 {
        margin-top: 15px;
        font-size: 1.25rem;
        color: #333;
    }
    .produk-link {
        text-decoration: none;
        color: inherit;
    }
    .produk-link:hover {
        text-decoration: none;
        color: inherit;
    }
</style>
@endpush