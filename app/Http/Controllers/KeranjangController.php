<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; // <-- Tambahkan ini untuk mencatat error

class KeranjangController extends Controller
{
    public function index()
    
    {
        $cartOrderIds = session('cart_order_ids', []);
        $orders = Order::with('items')->whereIn('id', $cartOrderIds)->latest()->get();
        return view('order.keranjang', compact('orders'));
    }
public function getCartCount()
    {
        $cartCount = 0;
        $cartOrderIds = session('cart_order_ids', []);
        
        if (!empty($cartOrderIds)) {
            $cartCount = OrderItem::whereHas('order', function($query) use ($cartOrderIds) {
                $query->whereIn('id', $cartOrderIds);
            })->sum('quantity');
        }
        
        return response()->json(['count' => $cartCount]);
    }
    public function update(Request $request)
    {
        $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'quantity'      => 'required|integer|min:1|max:99',
            'notes'         => 'nullable|string|max:1000',
        ]);

        try {
            $orderItem = OrderItem::find($request->order_item_id);
            
            $orderItem->quantity = $request->quantity;
            $orderItem->notes = $request->notes;
            $orderItem->save();

            $order = $orderItem->order;
            $totalAmount = $order->items()->sum(DB::raw('price * quantity'));
            $order->total_amount = $totalAmount;
            $order->save();

            $cartOrderIds = session('cart_order_ids', []);
            $all_orders_in_cart = Order::with('items')->whereIn('id', $cartOrderIds)->get();
            $newSubtotal = 0;
            foreach($all_orders_in_cart as $o) {
                $newSubtotal += $o->items->sum(function($i) {
                    return $i->price * $i->quantity;
                });
            }
            
            $newItemTotal = $orderItem->price * $orderItem->quantity;
            
            // *** TAMBAHKAN PERHITUNGAN TOTAL QUANTITY UNTUK BADGE ***
            $totalQuantity = 0;
            if (!empty($cartOrderIds)) {
                $totalQuantity = OrderItem::whereHas('order', function($query) use ($cartOrderIds) {
                    $query->whereIn('id', $cartOrderIds);
                })->sum('quantity');
            }

            // *** GANTI RETURN INI (yang sudah ada) DENGAN YANG BARU ***
            return response()->json([
                'success' => true,
                'new_subtotal_formatted' => 'Rp ' . number_format($newSubtotal, 0, ',', '.'),
                'new_item_total_formatted' => 'Rp ' . number_format($newItemTotal, 0, ',', '.'),
                'new_total_quantity' => $totalQuantity  // *** TAMBAHAN BARU ***
            ]);

        } catch (\Exception $e) {
            Log::error('Update Keranjang Gagal: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui keranjang.'], 500);
        }
    }


    public function remove(Request $request)
    {
        // *** UBAH VALIDASI (yang lama: order_id, yang baru: order_item_id) ***
        $request->validate(['order_item_id' => 'required|integer']);
        
        try {
            $orderItemId = $request->input('order_item_id');
            $orderItem = OrderItem::find($orderItemId);
            
            if (!$orderItem) {
                return response()->json(['success' => false, 'message' => 'Item tidak ditemukan.'], 404);
            }
            
            $order = $orderItem->order;
            $orderItem->delete();
            
            // Cek apakah order masih memiliki items lain
            $remainingItems = $order->items()->count();
            
            if ($remainingItems == 0) {
                // Jika tidak ada item lagi, hapus order dari session dan database
                $cartOrderIds = Session::get('cart_order_ids', []);
                $newCartOrderIds = array_filter($cartOrderIds, function ($id) use ($order) {
                    return $id != $order->id;
                });
                Session::put('cart_order_ids', array_values($newCartOrderIds));
                $order->delete();
            } else {
                // Update total amount order jika masih ada items
                $totalAmount = $order->items()->sum(DB::raw('price * quantity'));
                $order->total_amount = $totalAmount;
                $order->save();
            }
            
            // Hitung ulang subtotal dan total quantity
            $cartOrderIds = session('cart_order_ids', []);
            $all_orders_in_cart = Order::with('items')->whereIn('id', $cartOrderIds)->get();
            $newSubtotal = 0;
            foreach($all_orders_in_cart as $o) {
                $newSubtotal += $o->items->sum(function($i) {
                    return $i->price * $i->quantity;
                });
            }
            
            // *** HITUNG TOTAL QUANTITY UNTUK BADGE ***
            $totalQuantity = 0;
            if (!empty($cartOrderIds)) {
                $totalQuantity = OrderItem::whereHas('order', function($query) use ($cartOrderIds) {
                    $query->whereIn('id', $cartOrderIds);
                })->sum('quantity');
            }
            
            $cartEmpty = empty($cartOrderIds) || $totalQuantity == 0;
            
            // *** RETURN JSON RESPONSE (bukan redirect) ***
            return response()->json([
                'success' => true,
                'message' => 'Item berhasil dihapus dari keranjang',
                'new_subtotal_formatted' => 'Rp ' . number_format($newSubtotal, 0, ',', '.'),
                'new_total_quantity' => $totalQuantity,  // *** TAMBAHAN BARU ***
                'cart_empty' => $cartEmpty
            ]);
            
        } catch (\Exception $e) {
            Log::error('Remove Keranjang Gagal: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal menghapus item dari keranjang.'], 500);
        }
    }
}
