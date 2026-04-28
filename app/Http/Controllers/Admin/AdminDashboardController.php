<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order; 
use App\Models\User;  
use App\Models\OrderItem; 
use App\Models\Product; // Import model Product jika digunakan untuk relasi di OrderItem
use App\Models\Design; // Import model Design jika ada designs master

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan dashboard admin dengan statistik dan daftar terbaru.
     */
    public function index()
    {
        // --- Bagian Statistik Singkat ---
        $totalOrders = Order::count(); // Total semua pesanan di database
        $totalUsers = User::where('role', 'user')->count(); // Total pengguna biasa (bukan admin)
        
        // Total pendapatan dari pesanan yang sudah selesai/dibayar
        // Sesuaikan status-status ini agar sesuai dengan siklus hidup pesanan Anda
        $totalIncome = Order::whereIn('status', ['Dibayar', 'Menunggu Konfirmasi Pembayaran', 'Selesai', 'Dikirim']) 
                            ->sum('total_amount'); 

        // Desain yang statusnya 'pending' atau 'needs_review'
        // Jika Anda hanya punya 'pending', gunakan itu saja
        $pendingDesigns = OrderItem::where('design_status', 'pending')
                                ->orWhere('design_status', 'needs_review') // Opsional: jika ada status ini
                                ->count(); 

        // --- Tabel Pesanan Terbaru ---
        // Ambil 5 pesanan terbaru, load relasi user dan order items (beserta produk dan desainnya)
        $recentOrders = Order::with(['user', 'items.product', 'items.designFront', 'items.designBack'])
                            ->orderBy('created_at', 'desc')
                            ->take(5) // Ambil 5 terbaru
                            ->get();

        // --- Tabel Desain Produk Terbaru (Order Items yang ada desainnya) ---
        // Menampilkan OrderItem yang memiliki desain dan mungkin butuh perhatian admin (misal 'pending')
        $recentDesigns = OrderItem::whereNotNull('design_preview_front')
                                ->orWhereNotNull('design_preview_back')
                                ->whereIn('design_status', ['pending', 'needs_review']) // Hanya desain yang perlu ditinjau
                                ->with(['order.user', 'product']) // Load order, user dari order, dan produk master
                                ->orderBy('created_at', 'desc')
                                ->take(5) // Ambil 5 terbaru
                                ->get();
                                
        return view('admin.dashboard', compact(
            'totalOrders', 
            'totalUsers', 
            'totalIncome', 
            'pendingDesigns', 
            'recentOrders', 
            'recentDesigns'
        ));
    }
}