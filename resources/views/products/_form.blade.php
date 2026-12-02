@csrf

<div class="mb-4">
    <label for="name" class="mb-1 block font-medium">Nama Produk</label>
    <input type="text" id="name" name="name" maxlength="100"
           value="{{ old('name', $product->name ?? '') }}"
           class="w-full rounded border px-3 py-2 @error('name') border-red-500 @enderror">
    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="description" class="mb-1 block font-medium">Deskripsi</label>
    <textarea id="description" name="description" rows="4"
              class="w-full rounded border px-3 py-2 @error('description') border-red-500 @enderror">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mb-4 grid gap-4 sm:grid-cols-2">
    <div>
        <label for="price" class="mb-1 block font-medium">Harga</label>
        <input type="number" id="price" name="price" step="0.01" min="0"
               value="{{ old('price', $product->price ?? '') }}"
               class="w-full rounded border px-3 py-2 @error('price') border-red-500 @enderror">
        @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="stock" class="mb-1 block font-medium">Stok</label>
        <input type="number" id="stock" name="stock" min="0"
               value="{{ old('stock', $product->stock ?? 0) }}"
               class="w-full rounded border px-3 py-2 @error('stock') border-red-500 @enderror">
        @error('stock') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="flex gap-2">
    <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Simpan</button>
    <a href="{{ route('products.index') }}" class="rounded bg-gray-300 px-4 py-2 hover:bg-gray-400">Batal</a>
</div>
