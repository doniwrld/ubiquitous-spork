<x-shop.layout title="Keranjang" :nav="false">
    <x-shop.page-header title="Keranjang ({{ $count }})" :back="route('home')" />

    @if ($groups === [])
        <div class="px-5 pt-16 text-center">
            <p class="text-base font-bold">Keranjang masih kosong</p>
            <p class="mt-1 text-sm text-neutral-500">Pilih produk UMKM dulu, baru lanjut checkout.</p>
            <a href="{{ route('home') }}" class="mt-5 inline-block rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white">Mulai belanja</a>
        </div>
    @else
        <div class="px-5 pb-28 md:grid md:grid-cols-[minmax(0,1fr)_20rem] md:items-start md:gap-6 md:pt-6">
            <div class="space-y-4">
            @foreach ($groups as $group)
                <section class="border border-neutral-200 bg-white p-3">
                    <p class="text-sm font-semibold">{{ $group['umkm'] }}</p>
                    <p class="mt-0.5 text-xs text-neutral-500">{{ $group['city'] }}</p>
                    <ul class="mt-3 space-y-3">
                        @foreach ($group['items'] as $item)
                            <li class="flex gap-3">
                                <img src="{{ asset($item['image']) }}" alt="" class="size-16 rounded-md object-cover">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold">{{ $item['name'] }}</p>
                                    <p class="mt-0.5 text-sm font-bold text-primary">{{ \App\Support\Catalog::rupiah($item['price']) }}</p>
                                    <div class="mt-2 flex items-center gap-2">
                                        <form method="post" action="{{ route('cart.update') }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="slug" value="{{ $item['slug'] }}">
                                            <input type="hidden" name="qty" value="{{ $item['qty'] - 1 }}">
                                            <button type="submit" class="rounded-md border border-neutral-300 px-2 py-1 text-sm" aria-label="Kurangi {{ $item['name'] }}">-</button>
                                        </form>
                                        <span class="w-4 text-center text-sm font-semibold">{{ $item['qty'] }}</span>
                                        <form method="post" action="{{ route('cart.update') }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="slug" value="{{ $item['slug'] }}">
                                            <input type="hidden" name="qty" value="{{ $item['qty'] + 1 }}">
                                            <button type="submit" class="rounded-md border border-neutral-300 px-2 py-1 text-sm" aria-label="Tambah {{ $item['name'] }}">+</button>
                                        </form>
                                    </div>
                                </div>
                                <p class="text-sm font-semibold">{{ \App\Support\Catalog::rupiah($item['line']) }}</p>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
            </div>

            <div class="mt-4 space-y-4 md:sticky md:top-32 md:mt-0">
            <div class="border border-neutral-200 bg-neutral-100 px-4 py-3 text-sm">
                @if ($discount > 0)
                    <p class="font-semibold">WARUNGHEMAT terpasang</p>
                    <p class="mt-0.5 text-neutral-500">Hemat {{ \App\Support\Catalog::rupiah($discount) }} untuk belanja di atas Rp100.000.</p>
                @else
                    <p class="font-semibold">Pakai voucher WARUNGHEMAT</p>
                    <p class="mt-0.5 text-neutral-500">Tambah belanja sampai Rp100.000 untuk hemat Rp10.000.</p>
                @endif
            </div>

            <section class="border border-neutral-200 bg-white p-4">
                <h2 class="text-sm font-bold">Ringkasan belanja</h2>
                <dl class="mt-3 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-neutral-500">Subtotal ({{ $count }} barang)</dt>
                        <dd>{{ \App\Support\Catalog::rupiah($subtotal) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-neutral-500">Diskon voucher</dt>
                        <dd>{{ $discount > 0 ? \App\Support\Catalog::rupiah(-$discount) : 'Rp0' }}</dd>
                    </div>
                    <div class="flex justify-between border-t border-neutral-200 pt-2">
                        <dt class="font-semibold">Total</dt>
                        <dd class="font-bold">{{ \App\Support\Catalog::rupiah($subtotal - $discount) }}</dd>
                    </div>
                </dl>
            </section>
            </div>
        </div>

        <div class="fixed inset-x-0 bottom-0 z-30 mx-auto flex w-full max-w-[430px] items-center justify-between gap-3 border-t border-neutral-200 bg-white px-5 py-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] md:max-w-6xl">
            <div>
                <p class="text-xs text-neutral-500">Total belanja</p>
                <p class="text-base font-bold">{{ \App\Support\Catalog::rupiah($subtotal - $discount) }}</p>
            </div>
            <a href="{{ route('checkout') }}" class="rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white">Checkout</a>
        </div>
    @endif
</x-shop.layout>
