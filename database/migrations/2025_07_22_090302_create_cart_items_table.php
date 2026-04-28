<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->onDelete('cascade'); // Hapus item jika keranjang dihapus
            $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('set null');
            $table->foreignId('design_front_id')->nullable()->constrained('designs')->onDelete('set null');
            $table->foreignId('design_back_id')->nullable()->constrained('designs')->onDelete('set null');

            $table->string('product_name');
            $table->decimal('price', 15, 2);
            $table->string('size');
            $table->string('color');
            $table->integer('quantity');
            $table->json('design_data_front')->nullable();
            $table->json('design_data_back')->nullable();
            $table->string('design_preview_front')->nullable();
            $table->string('design_preview_back')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};