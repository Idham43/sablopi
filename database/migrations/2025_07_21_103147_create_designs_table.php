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
        Schema::create('designs', function (Blueprint $table) {
            $table->id(); // ID unik untuk setiap desain
            $table->string('name')->nullable(); // Nama desain (misal: "Logo Burung", bisa kosong jika ini desain custom murni)
            $table->text('description')->nullable(); // Deskripsi desain, boleh kosong
            $table->string('image_path'); // Path ke file gambar desain (penting, tidak boleh kosong)
            $table->decimal('price', 10, 2)->default(0.00); // Harga desain (jika ada biaya tambahan), default 0
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected'])->default('draft'); // Status desain
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // ID user yang mengunggah/membuat desain, boleh kosong
            $table->timestamps(); // Otomatis menambahkan created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('designs'); // Jika migrasi dibatalkan, hapus tabel designs
    }
};