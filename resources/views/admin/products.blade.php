<x-admin.layout title="Produk" subtitle="Katalog Toko Utama">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="max-w-xl border border-neutral-200 bg-neutral-100 px-4 py-3 text-sm text-neutral-600">Tambah, ubah, dan hapus di sini langsung tampil di etalase pembeli. Menipis berarti {{ \App\Support\Desk::LOW_STOCK }} pcs atau kurang.</p>
        <a href="{{ route('admin.products.create') }}" class="shrink-0 rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white">Tambah produk</a>
    </div>

    <div class="mt-4 space-y-2">
        @foreach ($products as $product)
            @php
                $tone = match ($product['tone']) {
                    'ok' => 'border-green-300 text-green-800',
                    'bad' => 'border-red-300 text-red-700',
                    default => 'border-amber-300 text-amber-800',
                };
            @endphp
            <article class="flex flex-col gap-3 border border-neutral-200 bg-white p-4 sm:flex-row sm:items-center">
                <img src="{{ asset($product['image']) }}" alt="" class="size-14 rounded-md object-cover">
                <div class="min-w-0 flex-1">
                    <p class="font-semibold">{{ $product['name'] }}</p>
                    <p class="text-sm text-neutral-500">{{ $product['sku'] }} · {{ $product['category'] }}</p>
                </div>
                <p class="text-sm font-bold sm:w-28">{{ \App\Support\Catalog::rupiah($product['price']) }}</p>
                <p class="text-sm text-neutral-600 sm:w-24">{{ $product['stock'] }} / {{ $product['par'] }}</p>
                <span class="inline-block w-fit rounded border px-2 py-0.5 text-xs font-semibold {{ $tone }}">{{ $product['level'] }}</span>
                <div class="flex flex-wrap items-center gap-2">
                    <form method="post" action="{{ route('admin.products.update', $product['slug']) }}">
                        @csrf
                        <input type="hidden" name="stock" value="{{ max(0, $product['stock'] - 1) }}">
                        <button type="submit" class="rounded-md border border-neutral-300 px-2 py-1 text-sm" aria-label="Kurangi stok {{ $product['name'] }}">-</button>
                    </form>
                    <form method="post" action="{{ route('admin.products.update', $product['slug']) }}">
                        @csrf
                        <input type="hidden" name="stock" value="{{ min(999, $product['stock'] + 1) }}">
                        <button type="submit" class="rounded-md border border-neutral-300 px-2 py-1 text-sm" aria-label="Tambah stok {{ $product['name'] }}">+</button>
                    </form>
                    <a href="{{ route('admin.products.edit', $product['slug']) }}" class="rounded-md border border-neutral-300 px-3 py-1.5 text-sm font-semibold">Ubah</a>
                    <form method="post" action="{{ route('admin.products.destroy', $product['slug']) }}" onsubmit="return confirm('Hapus produk ini dari dasbor dan etalase?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-md border border-red-300 px-3 py-1.5 text-sm font-semibold text-red-700">Hapus</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
</x-admin.layout>
