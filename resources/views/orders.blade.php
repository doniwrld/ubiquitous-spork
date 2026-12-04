<x-shop.layout title="Pesanan">
    <div class="px-5 pt-6 md:pt-8">
        <h1 class="text-xl font-bold">Pesanan Saya</h1>

        <div class="mt-3 flex flex-wrap gap-2">
            @foreach ($filters as $key => $label)
                @php
                    $active = $status === $key;
                    $href = $key === 'semua' ? route('orders') : route('orders', ['status' => $key]);
                @endphp
                <a href="{{ $href }}" class="rounded-md border border-neutral-300 px-3 py-1.5 text-sm {{ $active ? 'bg-neutral-900 font-semibold text-white' : '' }}" @if ($active) aria-current="true" @endif>
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($featured === null && $history === [])
            <div class="mt-10 text-center">
                @if ($status === 'semua')
                    <p class="font-semibold">Belum ada pesanan</p>
                    <p class="mt-1 text-sm text-neutral-500">Status pesanan muncul di sini setelah pembayaran.</p>
                    <a href="{{ route('home') }}" class="mt-5 inline-block rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white">Belanja dulu</a>
                @else
                    <p class="font-semibold">Tidak ada di tab {{ $filters[$status] }}</p>
                    <p class="mt-1 text-sm text-neutral-500">Coba tab Semua untuk melihat riwayat lain.</p>
                @endif
            </div>
        @else
            <div class="mt-4 md:grid md:grid-cols-2 md:items-start md:gap-4">
            @if ($featured)
                <article class="border border-neutral-200 bg-white p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('orders.show', $featured['number']) }}" class="font-semibold">#{{ $featured['number'] }}</a>
                            <p class="mt-0.5 text-xs text-neutral-500">
                                {{ \App\Support\Quote::COURIERS[$featured['courier']]['label'] }}
                                @if ($featured['resi'])
                                    · Resi {{ $featured['resi'] }}
                                @else
                                    · Resi menyusul
                                @endif
                            </p>
                        </div>
                        <x-shop.status-pill :status="$featured['status']" />
                    </div>

                    @if ($featured['eta'])
                        <p class="mt-3 text-sm font-semibold">{{ $featured['eta'] }}</p>
                    @endif

                    <ul class="mt-3 space-y-2">
                        @foreach ($featured['items'] as $item)
                            <li class="flex items-center gap-3">
                                <img src="{{ asset($item['image']) }}" alt="" class="size-12 rounded-md object-cover">
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-semibold">{{ $item['name'] }} ×{{ $item['qty'] }}</span>
                                    <span class="block truncate text-xs text-neutral-500">{{ $item['umkm'] }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-4">
                        <x-shop.timeline :steps="$featured['steps']" />
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-3">
                        <a href="{{ route('orders.show', $featured['number']) }}" class="text-sm font-semibold text-primary">Lihat lacak</a>
                        <p class="text-sm font-bold">Total {{ \App\Support\Catalog::rupiah($featured['total']) }}</p>
                    </div>
                </article>
            @endif

            @if ($history !== [])
                <div class="{{ $featured ? 'mt-6 md:mt-0' : 'md:col-span-2' }}">
                @if ($featured)
                    <h2 class="text-sm font-bold">Riwayat pesanan</h2>
                @endif
                <div class="{{ $featured ? 'mt-3 space-y-3' : 'space-y-3 md:grid md:grid-cols-2 md:gap-3 md:space-y-0' }}">
                    @foreach ($history as $order)
                        <a href="{{ route('orders.show', $order['number']) }}" class="block border border-neutral-200 bg-white p-3">
                            <span class="flex items-start justify-between gap-3">
                                <span>
                                    <span class="block font-semibold">#{{ $order['number'] }}</span>
                                    <span class="mt-0.5 block text-xs text-neutral-500">{{ $order['date'] }}</span>
                                    @if ($order['resi'])
                                        <span class="mt-0.5 block text-xs text-neutral-500">Resi {{ $order['resi'] }}</span>
                                    @elseif ($order['status'] === 'dikemas')
                                        <span class="mt-0.5 block text-xs text-neutral-500">Resi menyusul</span>
                                    @endif
                                </span>
                                <x-shop.status-pill :status="$order['status']" />
                            </span>
                            <span class="mt-3 flex items-center gap-3">
                                <img src="{{ asset($order['items'][0]['image']) }}" alt="" class="size-12 rounded-md object-cover">
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-semibold">{{ $order['items'][0]['name'] }} ×{{ $order['items'][0]['qty'] }}</span>
                                    @if (count($order['items']) > 1)
                                        <span class="block text-xs text-neutral-500">+{{ count($order['items']) - 1 }} produk lain</span>
                                    @else
                                        <span class="block truncate text-xs text-neutral-500">{{ $order['items'][0]['umkm'] }}</span>
                                    @endif
                                </span>
                            </span>
                            <span class="mt-3 block text-right text-sm font-bold">Total {{ \App\Support\Catalog::rupiah($order['total']) }}</span>
                        </a>
                    @endforeach
                </div>
                </div>
            @endif
            </div>
        @endif
    </div>
</x-shop.layout>
