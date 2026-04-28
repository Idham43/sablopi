<?php

namespace App\Http\Controllers;

use App\Models\Product; 
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all(); 

        return view('pages.produk', [
            'products' => $products, 
        ]);
    }

    public function show($productId)
    {
        $product = Product::findOrFail($productId);
        
        // Pastikan colors_images dari database adalah array, fallback ke array kosong jika null/tidak valid
        $colorsImages = is_array($product->colors_images) ? $product->colors_images : json_decode($product->colors_images, true) ?? [];

        // Ambil path gambar depan dan belakang untuk inisialisasi awal
        // Coba ambil dari 'white', lalu 'black', terakhir fallback ke image_path utama produk
        $initialFrontImage = $colorsImages['white']['front'] ?? ($colorsImages['black']['front'] ?? $product->image_path);
        $initialBackImage = $colorsImages['white']['back'] ?? ($colorsImages['black']['back'] ?? $product->image_path); // Fallback ke gambar depan jika belakang tidak ada

        $productDataForView = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->base_price, 
            'description' => $product->description,
            'images' => [ 
                'front' => asset($initialFrontImage), 
                'back' => asset($initialBackImage),   
            ],
            'colors_images' => $colorsImages, // Kirim array colors_images yang sudah divalidasi ke frontend
            'sizes_available' => $product->sizes_available, // Mengirimkan array ukuran yang sudah divalidasi oleh $casts
            'stock' => $product->stock,
        ];

        return view('pages.produk-detail', [
            'product' => $productDataForView, 
        ]);
    }
}