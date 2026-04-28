<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; 
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\OrderItem; 
use App\Models\User; 

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_id_unik',
        'customer_name',
        'customer_phone',
        'customer_address',
        'city',
        'payment_method',
        'shipping_cost',
        'total_amount',
        'status',
        'bukti_pembayaran',
    ];

    /**
     * Relasi ke OrderItem (satu order memiliki banyak item).
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relasi ke User (satu order dimiliki oleh satu user).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}