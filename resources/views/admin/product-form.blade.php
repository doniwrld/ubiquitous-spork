<x-admin.layout :title="$product === null ? 'Tambah produk' : 'Ubah produk'" subtitle="Langsung tampil di etalase pembeli">
    <form method="post" action="{{ $product === null ? route('admin.products.store') : route('admin.products.save', $product['slug']) }}" class="max-w-2xl space-y-4">
        @csrf
        @if ($product !== null)
            @method('PUT')
        @endif

        <div class="border border-neutral-200 bg-white p-4">
            <label class="block">
                <span class="mb-1 block text-sm font-semibold">Nama produk</span>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $product['name'] ?? '') }}"
                    placeholder="Kopi Robusta 250g"
                    required
                    minlength="3"
                    maxlength="80"
                    @class([
                        'w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none placeholder:text-neutral-400',
                        'border-red-500' => $errors->has('name'),
                    ])
                >
                @error('name')
                    <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
                @enderror
            </label>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-1 block text-sm font-semibold">Harga (Rp)</span>
                    <input
                        type="number"
                        name="price"
                        value="{{ old('price', $product['price'] ?? '') }}"
                        placeholder="25000"
                        required
                        min="1000"
                        max="100000000"
                        step="500"
                        @class([
                            'w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none placeholder:text-neutral-400',
                            'border-red-500' => $errors->has('price'),
                        ])
                    >
                    @error('price')
                        <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block">
                    <span class="mb-1 block text-sm font-semibold">Stok</span>
                    <input
                        type="number"
                        name="stock"
                        value="{{ old('stock', $product['stock'] ?? '') }}"
                        placeholder="40"
                        required
                        min="0"
                        max="999"
                        @class([
                            'w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none placeholder:text-neutral-400',
                            'border-red-500' => $errors->has('stock'),
                        ])
                    >
                    @error('stock')
                        <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-1 block text-sm font-semibold">Kategori</span>
                    <select
                        name="category"
                        required
                        @class([
                            'w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none',
                            'border-red-500' => $errors->has('category'),
                        ])
                    >
                        @foreach ($categories as $category)
                            <option value="{{ $category['slug'] }}" @selected(old('category', $product['category'] ?? '') === $category['slug'])>{{ $category['label'] }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex items-center gap-3 rounded-md border border-neutral-300 px-3 py-2.5">
                    <input type="checkbox" name="featured" value="1" @checked((bool) old('featured', $product['featured'] ?? false)) class="size-5 shrink-0 accent-primary">
                    <span class="text-sm font-semibold">Tampilkan di unggulan beranda</span>
                </label>
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-1 block text-sm font-semibold">Nama UMKM</span>
                    <input
                        type="text"
                        name="umkm"
                        value="{{ old('umkm', $product['umkm'] ?? '') }}"
                        placeholder="UMKM Kopi Sleman"
                        required
                        minlength="3"
                        maxlength="80"
                        @class([
                            'w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none placeholder:text-neutral-400',
                            'border-red-500' => $errors->has('umkm'),
                        ])
                    >
                    @error('umkm')
                        <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block">
                    <span class="mb-1 block text-sm font-semibold">Kota asal</span>
                    <input
                        type="text"
                        name="city"
                        value="{{ old('city', $product['city'] ?? '') }}"
                        placeholder="Sleman, DI Yogyakarta"
                        required
                        minlength="3"
                        maxlength="80"
                        @class([
                            'w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none placeholder:text-neutral-400',
                            'border-red-500' => $errors->has('city'),
                        ])
                    >
                    @error('city')
                        <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <label class="mt-4 block">
                <span class="mb-1 block text-sm font-semibold">Deskripsi</span>
                <textarea
                    name="description"
                    rows="4"
                    required
                    minlength="10"
                    maxlength="1000"
                    placeholder="Ceritakan bahan, rasa, dan cara pakai produk…"
                    @class([
                        'w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none placeholder:text-neutral-400',
                        'border-red-500' => $errors->has('description'),
                    ])
                >{{ old('description', $product['description'] ?? '') }}</textarea>
                @error('description')
                    <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
                @enderror
            </label>
        </div>

        <div class="border border-neutral-200 bg-white p-4">
            <p class="text-sm font-semibold">Gambar produk</p>
            <p class="mt-1 text-xs text-neutral-500">Pilih salah satu gambar yang sudah ada.</p>
            <div class="mt-3 grid grid-cols-3 gap-2 sm:grid-cols-6">
                @foreach (\App\Support\Catalog::IMAGES as $image)
                    <label @class([
                        'cursor-pointer overflow-hidden rounded-md border',
                        'border-primary' => old('image', $product['image'] ?? \App\Support\Catalog::IMAGES[0]) === $image,
                        'border-neutral-300' => old('image', $product['image'] ?? \App\Support\Catalog::IMAGES[0]) !== $image,
                    ])>
                        <input type="radio" name="image" value="{{ $image }}" @checked(old('image', $product['image'] ?? \App\Support\Catalog::IMAGES[0]) === $image) class="sr-only">
                        <img src="{{ asset($image) }}" alt="" class="aspect-square w-full object-cover">
                    </label>
                @endforeach
            </div>
            @error('image')
                <span class="mt-2 block text-xs text-red-700">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-wrap gap-2">
            <button type="submit" class="rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white">{{ $product === null ? 'Tambah produk' : 'Simpan perubahan' }}</button>
            <a href="{{ route('admin.products') }}" class="rounded-md border border-neutral-300 bg-white px-5 py-2.5 text-sm font-semibold">Batal</a>
        </div>
    </form>
</x-admin.layout>
