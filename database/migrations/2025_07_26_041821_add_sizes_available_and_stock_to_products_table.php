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
        Schema::table('products', function (Blueprint $table) {
            // Kolom untuk menyimpan daftar ukuran yang tersedia dalam format JSON
            $table->json('sizes_available')->nullable()->after('colors_images'); 
            
            // Kolom untuk menyimpan jumlah stok produk
            $table->integer('stock')->default(0)->after('sizes_available');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['sizes_available', 'stock']);
        });
    }
};