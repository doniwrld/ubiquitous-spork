<x-shop.layout title="Profil">
    <div class="px-5 pt-6 md:pt-8">
        <h1 class="text-xl font-bold">Profil</h1>

        <div class="mt-4 md:grid md:grid-cols-[22rem_minmax(0,1fr)] md:items-start md:gap-6">
        <section class="border border-neutral-200 bg-white p-4">
            <div class="flex items-center gap-3">
                <span class="grid size-12 place-items-center rounded-md bg-primary text-base font-bold text-white">{{ $user['initials'] }}</span>
                <div class="min-w-0">
                    <p class="truncate text-base font-bold">{{ $user['name'] }}</p>
                    <p class="truncate text-sm text-neutral-500">{{ $user['email'] }}</p>
                    <p class="mt-1 text-xs font-semibold text-green-800">Member Hijau</p>
                </div>
            </div>
            <div class="mt-4 grid grid-cols-3 border-t border-neutral-200 pt-3 text-center">
                <a href="{{ route('orders') }}">
                    <span class="block text-xs text-neutral-500">Pesanan</span>
                    <span class="block text-base font-bold">{{ $orderCount }}</span>
                </a>
                <a href="{{ route('reviews') }}">
                    <span class="block text-xs text-neutral-500">Ulasan</span>
                    <span class="block text-base font-bold">{{ $reviewCount }}</span>
                </a>
                <a href="{{ route('vouchers') }}">
                    <span class="block text-xs text-neutral-500">Voucher</span>
                    <span class="block text-base font-bold">{{ $voucherCount }}</span>
                </a>
            </div>
        </section>

        <ul class="mt-4 border border-neutral-200 bg-white md:mt-0">
            @foreach ($menu as $item)
                <li class="border-b border-neutral-200 last:border-b-0">
                    <a href="{{ $item['href'] }}" class="flex items-center justify-between gap-3 px-4 py-3">
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold">{{ $item['label'] }}</span>
                            <span class="block truncate text-xs text-neutral-500">{{ $item['hint'] }}</span>
                        </span>
                        <x-shop.icon name="chevron" class="size-4 shrink-0 text-neutral-400" />
                    </a>
                </li>
            @endforeach
            <li>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-red-700">
                        <span class="text-sm font-semibold">Keluar</span>
                        <x-shop.icon name="chevron" class="size-4" />
                    </button>
                </form>
            </li>
        </ul>
        </div>
    </div>
</x-shop.layout>
