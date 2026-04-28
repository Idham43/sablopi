<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Pastikan ini ada

class OrderItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id',
        'product_id',       // <-- Tambahkan ini
        'design_front_id',  // <-- Tambahkan ini
        'design_back_id',   // <-- Tambahkan ini
        'product_name',
        'price',
        'size',
        'color',
        'quantity',
        'notes',            // Pastikan 'notes' ada di fillable jika ingin diisi
        'design_data_front',
        'design_data_back',
        'design_preview_front',
        'design_preview_back',
        'design_status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'design_data_front' => 'array',
        'design_data_back'  => 'array',
    ];

    /**
     * Get the order that owns the item.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // --- TAMBAHKAN RELASI BARU DI BAWAH INI ---

    /**
     * Get the product associated with the order item.
     * Ini menghubungkan ke tabel 'products'
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the front design associated with the order item.
     * Ini menghubungkan ke tabel 'designs' untuk sisi depan
     */
    public function designFront(): BelongsTo
    {
        return $this->belongsTo(Design::class, 'design_front_id');
    }

    /**
     * Get the back design associated with the order item.
     * Ini menghubungkan ke tabel 'designs' untuk sisi belakang
     */
    public function designBack(): BelongsTo
    {
        return $this->belongsTo(Design::class, 'design_back_id');
    }

    // --- AKHIR TAMBAH RELASI BARU ---
}