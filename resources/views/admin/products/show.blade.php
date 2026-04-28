@extends('layouts.admin')

@section('title', 'Detail Produk: ' . $product->name)

@section('content')
<div class="container-fluid py-4">
    <h2 class="h4 mb-4">Detail Produk: {{ $product->name }}</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $product->id }}</p>
            <p><strong>Nama:</strong> {{ $product->name }}</p>
            <p><strong>Deskripsi:</strong> {{ $product->description }}</p>
            <p><strong>Harga Dasar:</strong> Rp {{ number_format($product->base_price, 0, ',', '.') }}</p>
            <p><strong>Stok:</strong> {{ $product->stock }}</p>
           <p><strong>Ukuran Tersedia:</strong> {{ implode(', ', is_array($product->sizes_available) ? $product->sizes_available : json_decode($product->sizes_available, true) ?? []) }}</p>
            <p><strong>Gambar Utama:</strong> 
                @if($product->image_path)
                    <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" style="max-width: 150px;">
                @else
                    N/A
                @endif
            </p>
            <p><strong>Gambar Varian Warna:</strong> <code>{{ json_encode($product->colors_images) }}</code></p>
            
            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning me-2">Edit</a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        </div>
    </div>
</div>
@endsection