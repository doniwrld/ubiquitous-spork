@props(['title', 'back' => null])

<header class="sticky top-0 z-20 flex items-center gap-3 border-b border-neutral-200 bg-white px-5 py-3 md:top-[var(--shop-top,0px)]">
    @if ($back)
        <a href="{{ $back }}" class="rounded-md border border-neutral-300 p-2" aria-label="Kembali">
            <x-shop.icon name="back" class="size-5" />
        </a>
    @endif
    <h1 class="min-w-0 flex-1 truncate text-base font-bold">{{ $title }}</h1>
    @isset($action)
        {{ $action }}
    @endisset
</header>
