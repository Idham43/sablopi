<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // Penghubung ke tabel 'orders'
            $table->foreignId('order_id')->constrained()->onDelete('cascade');

            // --- DETAIL PRODUK/BARANG ---
            $table->string('product_name');
            $table->decimal('price', 15, 2);
            $table->string('size');
            $table->string('color');
            $table->integer('quantity');
            $table->text('notes')->nullable()->default(1);
            // --- DATA DESAIN KUSTOM ---
            $table->json('design_data_front')->nullable(); 
            $table->json('design_data_back')->nullable();
            $table->string('design_preview_front')->nullable();
            $table->string('design_preview_back')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('order_items');
    }
};