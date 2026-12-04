<x-shop.layout title="Produk Favorit">
    <x-shop.page-header title="Produk Favorit" :back="route('profile')" />

    <div class="px-5 pb-10">
        @if ($products === [])
            <div class="mt-10 text-center">
                <p class="font-semibold">Belum ada yang disimpan</p>
                <p class="mt-1 text-sm text-neutral-500">Tekan Simpan di halaman produk untuk menyimpannya.</p>
                <a href="{{ route('home') }}" class="mt-5 inline-block rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white">Lihat produk</a>
            </div>
        @else
            <ul class="space-y-3 md:grid md:grid-cols-2 md:gap-3 md:space-y-0">
                @foreach ($products as $product)
                    <li class="flex items-center gap-3 border border-neutral-200 bg-white p-3">
                        <a href="{{ route('products.show', $product['slug']) }}" class="flex min-w-0 flex-1 items-center gap-3">
                            <img src="{{ asset($product['image']) }}" alt="" class="size-14 rounded-md object-cover">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-semibold">{{ $product['name'] }}</span>
                                <span class="block truncate text-xs text-neutral-500">{{ $product['umkm'] }}</span>
                                <span class="mt-0.5 block text-sm font-bold text-primary">{{ \App\Support\Catalog::rupiah($product['price']) }}</span>
                            </span>
                        </a>
                        <form method="post" action="{{ route('favorites.toggle') }}">
                            @csrf
                            <input type="hidden" name="slug" value="{{ $product['slug'] }}">
                            <button type="submit" class="text-sm font-semibold text-red-700">Hapus</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-shop.layout>
