<x-shop.layout title="Beranda">
    <div class="px-5 pt-6 md:pt-8">
        @php $shopUser = \App\Support\Account::user(); @endphp
        <div>
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xl font-bold md:text-2xl">Halo{{ $shopUser ? ', '.$shopUser['first_name'] : '' }}</p>
                    <p class="mt-1 text-sm text-neutral-500">Mau belanja apa hari ini?</p>
                </div>
                @unless ($shopUser)
                    <a href="{{ route('login') }}" class="shrink-0 rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white md:hidden">Masuk</a>
                @endunless
            </div>

            <form method="get" action="{{ route('home') }}" class="mt-4 flex items-center gap-2 rounded-md border border-neutral-300 bg-white px-3 py-2.5">
                <label class="sr-only" for="q">Cari produk</label>
                <input id="q" name="q" value="{{ $query }}" placeholder="Cari kopi, madu, camilan…" class="w-full bg-transparent text-sm outline-none placeholder:text-neutral-400">
                @if ($category !== 'semua')
                    <input type="hidden" name="kategori" value="{{ $category }}">
                @endif
            </form>

            <section class="mt-4 border border-neutral-200 bg-neutral-100 px-4 py-3">
                <p class="text-sm font-semibold">Gratis ongkir s.d. Rp15.000</p>
                <p class="mt-1 text-xs text-neutral-500">Min. belanja Rp100.000 · berlaku sampai 31 Des 2026</p>
            </section>
        </div>

        <section class="mt-5">
            <h2 class="text-sm font-bold">Kategori</h2>
            <div class="mt-2 flex flex-wrap gap-2">
                @foreach ($categories as $item)
                    @php
                        $active = $category === $item['slug'];
                        $params = $item['slug'] === 'semua'
                            ? array_filter(['q' => $query, 'tampil' => 'semua'])
                            : array_filter(['kategori' => $item['slug'], 'q' => $query]);
                    @endphp
                    <a href="{{ route('home', $params) }}" class="rounded-md border border-neutral-300 px-3 py-1.5 text-sm {{ $active ? 'bg-neutral-900 font-semibold text-white' : '' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </section>

        <section class="mt-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="min-w-0 text-sm font-bold">
                    {{ $showAll ? 'Semua produk' : 'Produk unggulan' }}
                </h2>
                @unless ($showAll)
                    <a href="{{ route('home', ['tampil' => 'semua']) }}" class="shrink-0 text-sm font-semibold whitespace-nowrap text-primary">Lihat semua</a>
                @endunless
            </div>

            @if ($products === [])
                <div class="mt-3 border border-neutral-200 bg-white px-4 py-8 text-center">
                    <p class="font-semibold">Produk tidak ketemu</p>
                    <p class="mt-1 text-sm text-neutral-500">Coba kata lain, atau lihat semua produk UMKM.</p>
                    <a href="{{ route('home') }}" class="mt-4 inline-block rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white">Lihat unggulan</a>
                </div>
            @else
                <div class="mt-3 grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-4">
                    @foreach ($products as $product)
                        <x-shop.product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-shop.layout>
