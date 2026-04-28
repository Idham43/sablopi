@extends('layouts.admin')

@section('title', 'Edit Produk: ' . $product->name)

@section('content')
<div class="container-fluid py-4">
    <h2 class="h4 mb-4">Edit Produk: {{ $product->name }}</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT') 
                @include('admin.products.form', ['product' => $product]) 
            </form>
        </div>
    </div>
</div>
@endsection