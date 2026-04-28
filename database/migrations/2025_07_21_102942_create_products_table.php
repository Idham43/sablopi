<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // ID unik untuk setiap produk
            $table->string('name'); // Nama produk, contoh: "Kaos Polos Cotton Combed 30s"
            $table->text('description')->nullable(); // Deskripsi produk, boleh kosong
            $table->decimal('base_price', 10, 2); // Harga dasar produk, contoh: 75000.00
            $table->string('image_path')->nullable(); // Path ke gambar produk, boleh kosong
            
            // >>>>>>>>> TAMBAHKAN BARIS INI <<<<<<<<<
            // Ini akan menyimpan data gambar untuk setiap warna sebagai JSON
            $table->json('colors_images')->nullable(); 
            // Jika Anda menggunakan SQLite dan mengalami error JSON (pada Laravel 7 ke bawah),
            // Anda bisa coba ganti menjadi $table->text('colors_images')->nullable();
            // Laravel akan tetap mengelola parsing JSON untuk tipe TEXT ini.
            
            $table->timestamps(); // Otomatis menambahkan created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products'); // Jika migrasi dibatalkan, hapus tabel products
    }
};