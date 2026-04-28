<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'base_price',
        'image_path',
        'colors_images',
        'sizes_available', 
        'stock',
    ];

    // Kita akan tambahkan relasi di sini nanti, jika diperlukan.
     protected $casts = [
        'colors_images' => 'array', // <-- TAMBAHKAN BARIS INI
        'base_price' => 'decimal:2', // Opsional: Untuk memastikan base_price selalu format desimal
        'sizes_available' => 'array'
    ];
}