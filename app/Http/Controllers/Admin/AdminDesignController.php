<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class AdminDesignController extends Controller
{
    public function show(OrderItem $item)
    {
        // Memuat relasi order agar bisa menampilkan info pelanggan
        $item->load('order.user');
        return view('admin.designs.show', compact('item'));
    }
}