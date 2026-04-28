<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('order_id_unik')->unique();
            
            // --- DATA PELANGGAN & PENGIRIMAN ---
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->text('customer_address')->nullable();
            $table->string('city')->nullable();
            $table->string('shipping_method')->default('JNE REG');
            $table->integer('shipping_cost');
            $table->integer('total_amount');
            
            // --- STATUS & PEMBAYARAN ---
            $table->string('status')->default('Menunggu Pembayaran');
            $table->string('bukti_pembayaran')->nullable();
            $table->string('resi_pengiriman')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('orders');
    }
};