<x-shop.layout title="Notifikasi">
    <x-shop.page-header title="Notifikasi" :back="route('home')" />

    <div class="px-5 pb-10">
        @if ($notices === [])
            <div class="mt-10 text-center">
                <p class="font-semibold">Belum ada notifikasi</p>
                <p class="mt-1 text-sm text-neutral-500">Info pesanan dan voucher akan muncul di sini.</p>
            </div>
        @else
            <ul class="space-y-3 md:grid md:grid-cols-2 md:gap-3 md:space-y-0">
                @foreach ($notices as $notice)
                    <li>
                        <a href="{{ $notice['href'] }}" class="block border border-neutral-200 bg-white p-4">
                            <span class="flex items-start justify-between gap-3">
                                <span class="text-sm font-semibold">{{ $notice['title'] }}</span>
                                @unless ($notice['read'])
                                    <span class="mt-1 size-2 shrink-0 rounded-full bg-primary" aria-hidden="true"></span>
                                @endunless
                            </span>
                            <span class="mt-1 block text-sm text-neutral-600">{{ $notice['body'] }}</span>
                            <span class="mt-2 block text-xs text-neutral-500">{{ $notice['time'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-shop.layout>
