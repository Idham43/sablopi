<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order; // Import Order model
use App\Models\OrderItem;
use App\Models\Product; // <-- PENTING: Tambahkan ini untuk relasi Product
use App\Models\Design; 
use App\Models\User;
class AdminOrderController extends Controller
{
    /**
     * Menampilkan daftar semua pesanan.
     */
    public function index()
    {
        // Ambil semua pesanan, dengan relasi user dan item-itemnya
        $orders = Order::with(['user', 'items.product', 'items.designFront', 'items.designBack'])
                        ->orderBy('created_at', 'desc')
                        ->paginate(15); // Contoh paginasi

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail pesanan tertentu.
     */
    public function show(Order $order)
    {
        // Muat relasi user, item, produk, dan desain untuk detail
        $order->load(['user', 'items.product', 'items.designFront', 'items.designBack']);
        
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Memperbarui status pesanan.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:Menunggu Pembayaran,Menunggu Konfirmasi Pembayaran,Dibayar,Diproses,Dikirim,Selesai,Dibatalkan', // Validasi status yang diizinkan
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
       public function updateDesignStatus(Request $request, OrderItem $orderItem)
    {
        $request->validate([
            'design_status' => 'required|string|in:pending,approved,rejected,needs_review', // Sesuaikan status yang diizinkan
        ]);

        $orderItem->design_status = $request->design_status;
        $orderItem->save();

        return redirect()->back()->with('success', 'Status desain berhasil diperbarui.');
    }
}