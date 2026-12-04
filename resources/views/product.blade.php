<x-shop.layout :title="$product['name']" :nav="false">
    <x-shop.page-header title="Detail Produk" :back="route('home')">
        <x-slot:action>
            <form method="post" action="{{ route('favorites.toggle') }}">
                @csrf
                <input type="hidden" name="slug" value="{{ $product['slug'] }}">
                <button type="submit" class="rounded-md border border-neutral-300 px-3 py-2 text-sm font-semibold" aria-pressed="{{ $favorite ? 'true' : 'false' }}" aria-label="{{ $favorite ? 'Hapus dari favorit' : 'Simpan ke favorit' }}">
                    {{ $favorite ? 'Favorit' : 'Simpan' }}
                </button>
            </form>
        </x-slot:action>
    </x-shop.page-header>

    <div class="px-5 pb-28 md:grid md:grid-cols-2 md:items-start md:gap-8 md:pt-6 md:pb-28">
        <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="aspect-[5/4] w-full rounded-md object-cover md:sticky md:top-32">

        <div>
        <h2 class="mt-4 text-xl font-bold md:mt-0">{{ $product['name'] }}</h2>
        <p class="mt-1 text-sm text-neutral-500">
            {{ number_format($product['rating'], 1) }} ({{ $product['reviews'] }} ulasan) · {{ $product['sold'] }} terjual
        </p>

        <p class="mt-3 text-2xl font-bold text-primary">{{ \App\Support\Catalog::rupiah($product['price']) }}</p>
        <p class="mt-1 text-sm text-neutral-500">Tersedia · Stok {{ $product['stock'] }}</p>

        <div class="mt-4 border border-neutral-200 bg-white p-3">
            <p class="text-sm font-semibold">{{ $product['umkm'] }}</p>
            <p class="mt-0.5 text-xs text-neutral-500">{{ $product['city'] }} · Stok {{ $product['stock'] }}</p>
        </div>

        <h3 class="mt-5 text-sm font-bold">Deskripsi</h3>
        <p class="mt-2 text-sm text-neutral-600">{{ $product['description'] }}</p>

        <h3 class="mt-5 text-sm font-bold">Ulasan pembeli</h3>
        <article class="mt-2 border border-neutral-200 bg-white p-3">
            <p class="text-sm font-semibold">{{ $product['review_name'] }}</p>
            <p class="mt-1 text-sm text-neutral-600">{{ $product['review_text'] }}</p>
        </article>
        </div>
    </div>

    <form method="post" action="{{ route('cart.store') }}" class="fixed inset-x-0 bottom-0 z-30 mx-auto flex w-full max-w-[430px] items-center gap-3 border-t border-neutral-200 bg-white px-5 py-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] md:max-w-6xl">
        @csrf
        <input type="hidden" name="slug" value="{{ $product['slug'] }}">
        <div class="flex items-center gap-2" data-qty>
            <button type="button" data-dec class="rounded-md border border-neutral-300 px-2 py-1 text-sm" aria-label="Kurangi jumlah">-</button>
            <span data-label class="w-5 text-center text-sm font-semibold">1</span>
            <button type="button" data-inc class="rounded-md bg-primary px-2 py-1 text-sm text-white" aria-label="Tambah jumlah">+</button>
            <input type="hidden" name="qty" value="1" data-input>
        </div>
        <button type="submit" class="flex-1 rounded-md bg-primary py-2.5 text-sm font-semibold text-white">Tambah ke Keranjang</button>
    </form>

    <script>
        document.querySelectorAll('[data-qty]').forEach((root) => {
            const input = root.querySelector('[data-input]');
            const label = root.querySelector('[data-label]');
            const set = (next) => {
                const qty = Math.min(20, Math.max(1, next));
                input.value = String(qty);
                label.textContent = String(qty);
            };
            root.querySelector('[data-dec]').addEventListener('click', () => set(Number(input.value) - 1));
            root.querySelector('[data-inc]').addEventListener('click', () => set(Number(input.value) + 1));
        });
    </script>
</x-shop.layout>
