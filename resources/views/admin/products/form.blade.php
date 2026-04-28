{{-- Digunakan untuk create.blade.php dan edit.blade.php --}}
@csrf

<div class="mb-3">
    <label for="name" class="form-label">Nama Produk</label>
    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required>
    @error('name')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="base_price" class="form-label">Harga Dasar (Rp)</label>
    <input type="number" class="form-control" id="base_price" name="base_price" value="{{ old('base_price', $product->base_price ?? '') }}" required step="0.01"> 
    @error('base_price')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="stock" class="form-label">Stok</label>
    <input type="number" class="form-control" id="stock" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required min="0">
    @error('stock')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="sizes_available" class="form-label">Ukuran Tersedia (Pisahkan dengan koma, contoh: S,M,L,XL)</label>
   <input type="text" class="form-control" id="sizes_available" name="sizes_available" value="{{ old('sizes_available', is_array($product->sizes_available) ? implode(',', $product->sizes_available) : (json_decode($product->sizes_available, true) ? implode(',', json_decode($product->sizes_available, true)) : '')) }}">
    <small class="form-text text-muted">Misal: S,M,L,XL</small>
    @error('sizes_available')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="image_path" class="form-label">Gambar Produk Default (Path Relatif dari /public)</label>
    <input type="text" class="form-control" id="image_path" name="image_path" value="{{ old('image_path', $product->image_path ?? 'img/placeholder.png') }}" placeholder="Contoh: img/FRONT.jpg">
    <small class="form-text text-muted">Upload gambar ke public/img/ lalu masukkan pathnya. Contoh: img/FRONT.jpg</small>
    @error('image_path')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="colors_images" class="form-label">Gambar Varian Warna (JSON String)</label>
   <textarea class="form-control" id="colors_images" name="colors_images" rows="5" placeholder='{"white":{"front":"img/WHITE_F.png","back":"img/WHITE_B.png"},"black":{"front":"img/BLACK_F.png","back":"img/BLACK_B.png"}}'>{{ old('colors_images', is_array($product->colors_images) ? json_encode($product->colors_images) : ($product->colors_images ?? '')) }}</textarea>
    <small class="form-text text-muted">Contoh: `{"white":{"front":"img/WHITE_F.png","back":"img/WHITE_B.png"},"black":{"front":"img/BLACK_F.png","back":"img/BLACK_B.png"}}`. Pastikan ini JSON valid!</small>
    @error('colors_images')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<button type="submit" class="btn btn-primary">Simpan Produk</button>
<a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>