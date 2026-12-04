@php
    $items = [
        ['route' => 'home', 'icon' => 'home', 'label' => 'Beranda'],
        ['route' => 'orders', 'active' => ['orders', 'orders.show'], 'icon' => 'receipt', 'label' => 'Pesanan'],
        ['route' => 'cart', 'icon' => 'cart', 'label' => 'Keranjang', 'count' => true],
        ['route' => 'profile', 'active' => ['profile', 'address.edit', 'payments.edit', 'vouchers', 'favorites', 'notifications', 'reviews'], 'icon' => 'user', 'label' => 'Profil'],
    ];
@endphp

<nav class="fixed inset-x-0 bottom-0 z-30 mx-auto w-full max-w-[430px] border-t border-neutral-200 bg-white md:hidden" aria-label="Navigasi utama">
    <ul class="grid grid-cols-4 px-2 pt-2 pb-[max(0.55rem,env(safe-area-inset-bottom))]">
        @foreach ($items as $item)
            @php $active = request()->routeIs($item['active'] ?? $item['route']); @endphp
            <li>
                <a href="{{ route($item['route']) }}" class="flex flex-col items-center gap-1 py-1 text-xs {{ $active ? 'font-semibold text-primary' : 'text-neutral-500' }}" @if ($active) aria-current="page" @endif>
                    <span class="relative">
                        <x-shop.icon :name="$item['icon']" class="size-[22px]" />
                        @if (! empty($item['count']) && \App\Support\Cart::count() > 0)
                            <span class="absolute -top-1.5 -right-2 rounded bg-primary px-1 text-[11px] font-semibold text-white">{{ \App\Support\Cart::count() }}</span>
                        @endif
                    </span>
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
