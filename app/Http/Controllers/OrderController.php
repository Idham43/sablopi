<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Menyimpan item desain ke keranjang (tabel 'carts' dan 'cart_items').
     * Hanya bisa diakses oleh user yang sudah login.
     */
    public function store(Request $request)
{
    $validatedData = $request->validate([
        'name'                  => 'required|string|max:255',
        'price'                 => 'required|numeric',
        'size'                  => 'required|string',
        'color'                 => 'required|string',
        'design'                => 'required|array',
        'design.front.blueprint'=> 'nullable|array',
        'design.front.preview'  => 'nullable|string',
        'design.back.blueprint' => 'nullable|array',
        'design.back.preview'   => 'nullable|string',
        'product_id'            => 'required|exists:products,id',
        'redirect_to'           => 'nullable|string|in:keranjang,checkout', // **TAMBAHAN INI**
    ]);

    if (empty($validatedData['design']['front']['preview']) && empty($validatedData['design']['back']['preview'])) {
        return response()->json(['message' => 'Desain tidak boleh kosong.'], 422);
    }

    try {
        $previewPathFront = !empty($validatedData['design']['front']['preview']) ? $this->savePreviewImage($validatedData['design']['front']['preview'], 'front') : null;
        $previewPathBack = !empty($validatedData['design']['back']['preview']) ? $this->savePreviewImage($validatedData['design']['back']['preview'], 'back') : null;
    } catch (\Exception $e) {
        Log::error('Error saving preview image: ' . $e->getMessage());
        return response()->json(['message' => 'Terjadi kesalahan saat memproses gambar pratinjau.', 'error' => $e->getMessage()], 500);
    }

    DB::beginTransaction();
    try {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $cartItem = CartItem::create([
            'cart_id'               => $cart->id,
            'product_id'            => $validatedData['product_id'],
            'product_name'          => $validatedData['name'],
            'price'                 => $validatedData['price'],
            'size'                  => $validatedData['size'],
            'color'                 => $validatedData['color'],
            'quantity'              => 1,
            'design_data_front'     => $validatedData['design']['front']['blueprint'],
            'design_data_back'      => $validatedData['design']['back']['blueprint'],
            'design_preview_front'  => $previewPathFront,
            'design_preview_back'   => $previewPathBack,
            'notes'                 => null,
        ]);

        DB::commit();

        // **PERBAIKAN UTAMA**: Gunakan redirect_to dari request
        $redirectTarget = $validatedData['redirect_to'] ?? 'keranjang';
        
        // Tentukan route berdasarkan redirect_to
        $routeName = ($redirectTarget === 'checkout') ? 'checkout' : 'keranjang';
        
        return response()->json([
            'message' => 'Desain berhasil ditambahkan ke keranjang!',
            'redirect_url' => route($routeName),
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error adding item to persistent cart: ' . $e->getMessage());
        return response()->json(['message' => 'Terjadi kesalahan saat menyimpan item ke keranjang.', 'error' => $e->getMessage()], 500);
    }
}

    /**
     * Menampilkan daftar riwayat pesanan pengguna.
     * Ini adalah method untuk view 'order.konfirmasi.blade.php'.
     *
     * @return \Illuminate\View\View
     */
    public function indexRiwayat()
    {
        // Ambil pesanan yang terkait dengan pengguna yang sedang login
        // Urutkan berdasarkan tanggal terbaru
        $orders = Order::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->with('items') // Pastikan untuk memuat item pesanan
                        ->get();

        // Mengirim orders ke view 'order.konfirmasi' (sesuai nama file Anda)
        return view('order.konfirmasi', compact('orders'));
    }

    public function showCart()
    {
        $cart = Cart::with('items')->where('user_id', Auth::id())->first();

        $cartItems = $cart ? $cart->items : collect();

        $subtotal = $cartItems->sum(function($item) {
            return $item->price * $item->quantity;
        });

        // Mengirim cartItems ke view keranjang
        return view('order.keranjang', compact('cartItems', 'subtotal'));
    }

    /**
     * Menampilkan halaman checkout (form data pengiriman & pembayaran).
     * Ini adalah halaman 'checkout.blade.php'
     */
    public function showCheckoutForm()
    {
        $cart = Cart::with('items')->where('user_id', Auth::id())->first();

        $cartItems = $cart ? $cart->items : collect();

        // Redirect jika keranjang kosong
        if ($cartItems->isEmpty()) {
            return redirect()->route('produk')->with('error', 'Keranjang Anda kosong! Silakan tambah produk sebelum checkout.');
        }

        // Hitung subtotal dari cartItems
        $subtotal = $cartItems->sum(function($item) {
            return $item->price * $item->quantity;
        });

        // Mengirim cartItems dan subtotal ke view checkout
        return view('order.checkout', compact('cartItems', 'subtotal'));
    }

    /**
     * Memproses checkout: Membuat Order dan OrderItem di database dari data 'carts'.
     */
    public function processCheckout(Request $request)
    {
        $rules = [
            'customer_name'     => 'required|string|max:255',
            'customer_phone'    => 'required|string|max:20',
            'customer_address'  => 'required|string',
            'city'              => 'required|string',
            'shipping_cost'     => 'required|numeric',
            'total_amount'      => 'required|numeric',
            'payment_method'    => 'required|string',
        ];

        $paymentMethod = $request->input('payment_method');
        // Pastikan validasi bukti pembayaran hanya jika metode transfer/QRIS dipilih
        if (in_array($paymentMethod, ['BCA Transfer', 'GoPay', 'DANA', 'QRIS'])) { // <-- QRIS DITAMBAHKAN DI SINI
            $rules['bukti_pembayaran'] = 'required|image|mimes:jpg,png,jpeg,pdf|max:2048'; // Set required disini
        } else {
             $rules['bukti_pembayaran'] = 'nullable|image|mimes:jpg,png,jpeg,pdf|max:2048'; // Jika metode lain, set nullable
        }


        $validated = $request->validate($rules);

        DB::beginTransaction();
        try {
            $cart = Cart::with('items')->where('user_id', Auth::id())->first();
            if (!$cart || $cart->items->isEmpty()) {
                DB::rollBack();
                return back()->with('error', 'Keranjang Anda kosong atau tidak valid. Silakan tambah produk sebelum checkout.');
            }

            $orderStatus = 'Menunggu Pembayaran'; // Status default
            $buktiPembayaranPath = null;

            // Jika ada bukti pembayaran yang diunggah DAN metode yang memerlukan konfirmasi
            if ($request->hasFile('bukti_pembayaran') && in_array($paymentMethod, ['BCA Transfer', 'GoPay', 'DANA', 'QRIS'])) { // <-- QRIS DITAMBAHKAN DI SINI
                $buktiPembayaranPath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
                $orderStatus = 'Menunggu Konfirmasi Pembayaran';
            }
            // Tambahan: Jika QRIS dipilih, bahkan tanpa file langsung (misal: bayar langsung), status bisa diset di sini.
            // Namun, karena Anda ingin ada upload bukti, maka ini sudah cukup.

            $order = Order::create([
                'user_id'           => Auth::id(),
                'order_id_unik'     => 'OD-' . time() . Str::upper(Str::random(4)),
                'customer_name'     => $validated['customer_name'],
                'customer_phone'    => $validated['customer_phone'],
                'customer_address'  => $validated['customer_address'],
                'city'              => $validated['city'],
                'shipping_cost'     => $validated['shipping_cost'],
                'total_amount'      => $validated['total_amount'],
                'payment_method'    => $validated['payment_method'],
                'bukti_pembayaran'  => $buktiPembayaranPath,
                'status'            => $orderStatus,
                'resi_pengiriman'   => null,
            ]);

            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    'order_id'                  => $order->id,
                    'product_id'                => $cartItem->product_id,
                    'design_front_id'           => $cartItem->design_front_id, 
                    'design_back_id'            => $cartItem->design_back_id,
                    'product_name'              => $cartItem->product_name,
                    'price'                     => $cartItem->price,
                    'size'                      => $cartItem->size,
                    'color'                     => $cartItem->color,
                    'quantity'                  => $cartItem->quantity,
                    'design_data_front'         => $cartItem->design_data_front,
                    'design_data_back'          => $cartItem->design_data_back,
                    'design_preview_front'      => $cartItem->design_preview_front,
                    'design_preview_back'       => $cartItem->design_preview_back,
                    'notes'                     => $cartItem->notes,
                ]);
                 // --- LOGIKA PENGURANGAN STOK BARU ---
                $product = \App\Models\Product::find($cartItem->product_id);
                if ($product) {
                    $product->stock = max(0, $product->stock - $cartItem->quantity); // Kurangi stok, pastikan tidak negatif
                    $product->save();
            }
        }
            $cart->delete();

            DB::commit();

            return redirect()->route('riwayat')->with('success', 'Pesanan Anda berhasil dikonfirmasi! Silakan cek riwayat pesanan untuk detail.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::error('Validation Error during checkout: ' . json_encode($e->errors()));
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error processing checkout: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Mengupdate kuantitas atau catatan item di keranjang (tabel 'cart_items').
     */
    public function updateCartItem(Request $request)
    {
        $cartItemId = $request->input('order_item_id');
        $newQuantity = $request->input('quantity');
        $newNotes = $request->input('notes');

        $cartItem = CartItem::findOrFail($cartItemId);
        $cart = $cartItem->cart;

        if ($cart->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Item keranjang tidak valid untuk Anda.'], 403);
        }

        $cartItem->quantity = max(1, min(99, (int)$newQuantity));
        $cartItem->notes = $newNotes;
        $cartItem->save();

        // Load ulang item keranjang untuk mendapatkan total yang akurat jika ada perubahan
        $cart->load('items');
        $newSubtotal = $cart->items->sum(function($item) {
            return $item->price * $item->quantity;
        });
        $newTotalQuantity = $cart->items->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil diperbarui.',
            'new_subtotal_formatted' => 'Rp ' . number_format($newSubtotal, 0, ',', '.'),
            'new_item_total_formatted' => 'Rp ' . number_format($cartItem->price * $cartItem->quantity, 0, ',', '.'),
            'new_total_quantity' => $newTotalQuantity,
        ]);
    }

    /**
     * Menghapus item dari keranjang (tabel 'cart_items').
     */
    public function removeCartItem(Request $request)
    {
        $cartItemId = $request->input('order_item_id');
        $cartItem = CartItem::findOrFail($cartItemId);
        $cart = $cartItem->cart;

        if ($cart->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Item keranjang tidak valid untuk Anda.'], 403);
        }

        // Hapus file pratinjau terkait sebelum menghapus item
        if ($cartItem->design_preview_front) {
            Storage::disk('public')->delete($cartItem->design_preview_front);
        }
        if ($cartItem->design_preview_back) {
            Storage::disk('public')->delete($cartItem->design_preview_back);
        }

        $cartItem->delete();

        // Load ulang relasi items setelah penghapusan
        $cart->load('items');

        // Jika cart menjadi kosong setelah item dihapus, hapus juga cart-nya
        if ($cart->items->count() === 0) {
            $cart->delete();
        }

        // Hitung ulang subtotal dan total kuantitas setelah penghapusan
        $newSubtotal = 0;
        $newTotalQuantity = 0;
        if ($cart && $cart->exists) { // Periksa apakah cart masih ada di DB setelah kemungkinan dihapus
            $newSubtotal = $cart->items->sum(function($item) {
                return $item->price * $item->quantity;
            });
            $newTotalQuantity = $cart->items->sum('quantity');
        }

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dihapus dari keranjang.',
            'new_subtotal_formatted' => 'Rp ' . number_format($newSubtotal, 0, ',', '.'),
            'cart_empty' => ($cart && $cart->exists) ? $cart->items->count() === 0 : true, // Jika cart tidak ada, anggap kosong
            'new_total_quantity' => $newTotalQuantity,
        ]);
    }

    /**
     * Mengunggah bukti pembayaran untuk pesanan yang sudah ada.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function uploadBuktiPembayaran(Request $request, Order $order)
    {
        // Pastikan hanya pemilik pesanan yang bisa mengunggah bukti
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        // Hanya izinkan upload jika status masih 'Menunggu Pembayaran'
        if ($order->status !== 'Menunggu Pembayaran') {
            return redirect()->back()->with('error', 'Bukti pembayaran hanya bisa diunggah/diperbarui untuk pesanan dengan status "Menunggu Pembayaran".');
        }

        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,gif,pdf|max:2048', // Menambahkan PDF
        ], [
            'bukti_pembayaran.required' => 'File bukti pembayaran harus diunggah.',
            'bukti_pembayaran.image' => 'File harus berupa gambar.',
            'bukti_pembayaran.mimes' => 'Format file yang diizinkan adalah JPG, PNG, GIF, atau PDF.',
            'bukti_pembayaran.max' => 'Ukuran file maksimal adalah 2MB.',
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            // Hapus bukti lama jika ada
            if ($order->bukti_pembayaran) {
                Storage::disk('public')->delete($order->bukti_pembayaran);
            }

            // Simpan file baru
            $path = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

            $order->bukti_pembayaran = $path;
            $order->status = 'Menunggu Konfirmasi Pembayaran'; // Ubah status setelah bukti diunggah
            $order->save();

            return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah! Pesanan Anda akan segera kami proses.');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah bukti pembayaran.');
    }

    /**
     * Membatalkan pesanan.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cancelOrder(Order $order)
    {
        // Pastikan hanya pemilik pesanan yang bisa membatalkan
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk membatalkan pesanan ini.');
        }

        // Hanya izinkan pembatalan jika status masih 'Menunggu Pembayaran'
        if ($order->status !== 'Menunggu Pembayaran') {
            return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan karena statusnya sudah tidak "Menunggu Pembayaran".');
        }

        // Opsional: Hapus file bukti pembayaran jika ada saat dibatalkan
        if ($order->bukti_pembayaran) {
            Storage::disk('public')->delete($order->bukti_pembayaran);
            $order->bukti_pembayaran = null; // Set null setelah dihapus
        }

        $order->status = 'Dibatalkan';
        $order->save();

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    // Metode helper untuk menyimpan gambar pratinjau
    private function savePreviewImage($base64Image, $view)
    {
        if (empty($base64Image)) return null;

        $image_parts = explode(";base64,", $base64Image);
        if (count($image_parts) < 2) {
             Log::warning('Invalid base64 image format encountered for view: ' . $view);
             return null;
        }

        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);

        $fileName = 'designs/' . Str::random(10) . '-' . time() . '-' . $view . '.' . $image_type;
        Storage::disk('public')->put($fileName, $image_base64);
        return $fileName;
    }

    // Ini adalah metode yang mungkin digunakan untuk admin atau API, tergantung konteksnya
    // Saya pertahankan sesuai kode Anda, tetapi tidak terkait langsung dengan kasus user biasa
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Status pesanan diperbarui.');
    }
}