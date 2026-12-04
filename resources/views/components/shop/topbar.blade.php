@php
    $shopUser = \App\Support\Account::user();
    $items = [
        ['route' => 'home', 'label' => 'Beranda'],
        ['route' => 'orders', 'active' => ['orders', 'orders.show'], 'label' => 'Pesanan'],
        ['route' => 'cart', 'label' => 'Keranjang', 'count' => true],
        ['route' => 'profile', 'active' => ['profile', 'address.edit', 'payments.edit', 'vouchers', 'favorites', 'notifications', 'reviews'], 'label' => 'Profil'],
    ];
@endphp

<header class="sticky top-0 z-40 hidden h-16 border-b border-neutral-200 bg-white md:block">
    <div class="mx-auto flex h-full w-full max-w-6xl items-center gap-6 px-5">
        <a href="{{ route('home') }}" class="shrink-0 text-lg font-bold">Warung Digital</a>
        <nav class="flex min-w-0 items-center gap-1" aria-label="Navigasi desktop">
            @foreach ($items as $item)
                @php $active = request()->routeIs($item['active'] ?? $item['route']); @endphp
                <a href="{{ route($item['route']) }}" class="px-3 py-1.5 text-sm whitespace-nowrap {{ $active ? 'rounded-md bg-neutral-100 font-semibold' : 'text-neutral-600 hover:bg-neutral-100' }}" @if ($active) aria-current="page" @endif>
                    {{ $item['label'] }}
                    @if (! empty($item['count']) && \App\Support\Cart::count() > 0)
                        <span class="ml-1 rounded bg-primary px-1 text-xs font-semibold text-white">{{ \App\Support\Cart::count() }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
        <div class="ml-auto flex shrink-0 items-center gap-2">
            @if ($shopUser)
                @php $unread = \App\Support\Member::unreadCount(); @endphp
                <a href="{{ route('notifications') }}" class="relative rounded-md border border-neutral-300 p-2" aria-label="{{ $unread > 0 ? 'Notifikasi, '.$unread.' belum dibaca' : 'Notifikasi' }}">
                    <x-shop.icon name="bell" class="size-5" />
                    @if ($unread > 0)
                        <span class="absolute -top-1 -right-1 rounded bg-bad px-1 text-xs font-semibold text-white">{{ $unread }}</span>
                    @endif
                </a>
                <a href="{{ route('profile') }}" class="text-sm font-semibold">{{ $shopUser['first_name'] }}</a>
            @else
                <a href="{{ route('login') }}" class="rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white">Masuk</a>
            @endif
        </div>
    </div>
</header>
