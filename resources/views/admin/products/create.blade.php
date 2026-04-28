@extends('layouts.admin')

@section('title', 'Tambah Produk Baru')

@section('content')
<div class="container-fluid py-4">
    <h2 class="h4 mb-4">Tambah Produk Baru</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="POST">
                @php
                    // Inisialisasi objek $product kosong untuk form create
                    // Ini penting agar $product->property ?? '' tidak error 'Undefined variable'
                    $product = new App\Models\Product(); 
                @endphp
                @include('admin.products.form', ['product' => $product]) {{-- Teruskan objek $product kosong --}}
            </form>
        </div>
    </div>
</div>
@endsection