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
        Schema::table('order_items', function (Blueprint $table) {
            // Kolom product_id sebagai foreign key ke tabel products
            // Akan nullable karena mungkin ada order item lama yang tidak punya product_id
            $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('set null')->after('order_id');

            // Kolom design_front_id sebagai foreign key ke tabel designs (untuk desain depan)
            // Akan nullable karena desain bisa opsional atau belum ditentukan
            $table->foreignId('design_front_id')->nullable()->constrained('designs')->onDelete('set null')->after('color'); // Setelah kolom color

            // Kolom design_back_id sebagai foreign key ke tabel designs (untuk desain belakang)
            // Akan nullable karena desain belakang bisa opsional atau belum ditentukan
            $table->foreignId('design_back_id')->nullable()->constrained('designs')->onDelete('set null')->after('design_front_id');

            // Opsional: Buat kolom 'product_name', 'price', 'size', 'color' menjadi nullable
            // Jika Anda ingin mengandalkan data dari tabel 'products' dan 'designs' sepenuhnya di masa depan.
            // Namun, untuk histori order, seringkali lebih baik mempertahankan ini tidak nullable,
            // atau hanya menjadi nullable jika data akan ditarik dari relasi.
            // Untuk saat ini, kita biarkan saja seperti adanya dan hanya menambahkan kolom baru.
            // $table->string('product_name')->nullable()->change();
            // $table->decimal('price', 15, 2)->nullable()->change();
            // $table->string('size')->nullable()->change();
            // $table->string('color')->nullable()->change();

            // Opsional: Perbaiki default value untuk kolom 'notes'
            // Jika 'notes' seharusnya string kosong atau null, bukan default(1)
            $table->text('notes')->nullable()->default(null)->change(); // Mengubah default 1 menjadi default null
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Saat di-rollback, hapus foreign key terlebih dahulu
            $table->dropConstrainedForeignId('product_id');
            $table->dropConstrainedForeignId('design_front_id');
            $table->dropConstrainedForeignId('design_back_id');

            // Kemudian hapus kolomnya
            $table->dropColumn(['product_id', 'design_front_id', 'design_back_id']);

            // Opsional: Mengembalikan kolom 'product_name', 'price', 'size', 'color' menjadi tidak nullable
            // Ini hanya jika Anda mengubahnya di metode up()
            // $table->string('product_name')->nullable(false)->change();
            // $table->decimal('price', 15, 2)->nullable(false)->change();
            // $table->string('size')->nullable(false)->change();
            // $table->string('color')->nullable(false)->change();

            // Opsional: Mengembalikan default value untuk kolom 'notes' (jika diubah di up())
            $table->text('notes')->default(1)->change(); // Mengembalikan ke default 1 (sesuai kode Anda sebelumnya)
        });
    }
};