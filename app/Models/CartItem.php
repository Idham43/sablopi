<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'design_front_id',
        'design_back_id',
        'product_name',
        'price',
        'size',
        'color',
        'quantity',
        'design_data_front',
        'design_data_back',
        'design_preview_front',
        'design_preview_back',
        'notes',
    ];

    protected $casts = [
        'design_data_front' => 'array',
        'design_data_back' => 'array',
    ];

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function designFront(): BelongsTo
    {
        return $this->belongsTo(Design::class, 'design_front_id');
    }

    public function designBack(): BelongsTo
    {
        return $this->belongsTo(Design::class, 'design_back_id');
    }
}