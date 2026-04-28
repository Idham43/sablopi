<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product; // Import Model Product
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException; // Untuk menangani error validasi lebih baik
use Illuminate\Support\Facades\Log; // Pastikan ini ada untuk logging error

class ProductController extends Controller
{
    /**
     * Menampilkan daftar semua produk.
     */
    public function index()
    {
        $products = Product::paginate(10); // Mengambil semua produk dengan paginasi
        return view('admin.products.index', compact('products'));
    }

    /**
     * Menampilkan form untuk membuat produk baru.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Menyimpan produk baru ke database.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name'            => 'required|string|max:255',
                'description'     => 'nullable|string',
                'base_price'      => 'required|numeric|min:0',
                'stock'           => 'required|integer|min:0',
                'sizes_available' => 'nullable|string', // String pisah koma
                'image_path'      => 'nullable|string|max:255',
                'colors_images'   => 'nullable|json', // JSON string
            ]);

            // Konversi string sizes_available menjadi array JSON
            $sizesArray = [];
            if (!empty($validatedData['sizes_available'])) {
                $sizesArray = array_map('trim', explode(',', $validatedData['sizes_available']));
            }
            $validatedData['sizes_available'] = json_encode($sizesArray); // Simpan sebagai JSON string

            // Buat produk baru
            Product::create($validatedData);

            return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error storing product: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menyimpan produk: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan detail produk tertentu (opsional, index/edit sudah cukup).
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Menampilkan form untuk mengedit produk yang sudah ada.
     */
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Memperbarui produk di database.
     */
    public function update(Request $request, Product $product)
    {
        try {
            $validatedData = $request->validate([
                'name'            => 'required|string|max:255',
                'description'     => 'nullable|string',
                'base_price'      => 'required|numeric|min:0',
                'stock'           => 'required|integer|min:0',
                'sizes_available' => 'nullable|string',
                'image_path'      => 'nullable|string|max:255',
                'colors_images'   => 'nullable|json',
            ]);

            // Konversi string sizes_available menjadi array JSON
            $sizesArray = [];
            if (!empty($validatedData['sizes_available'])) {
                $sizesArray = array_map('trim', explode(',', $validatedData['sizes_available']));
            }
            $validatedData['sizes_available'] = json_encode($sizesArray);

            // Perbarui produk
            $product->update($validatedData);

            return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error updating product: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memperbarui produk: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus produk dari database.
     */
    public function destroy(Product $product)
    {
        try {
            $product->delete();
            return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
        } catch (\Exception $e) {
            Log::error('Error deleting product: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus produk: ' . $e->getMessage());
        }
    }
}