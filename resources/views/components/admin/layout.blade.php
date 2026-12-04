@props(['title' => 'Ringkasan', 'subtitle' => 'Performa toko hari ini'])

@php
    $admin = \App\Support\Admin::user();
    $attention = \App\Support\Desk::attentionCount();
    $nav = [
        ['label' => 'Ringkasan', 'href' => route('admin.home'), 'routes' => ['admin.home']],
        ['label' => 'Pesanan', 'href' => route('admin.orders'), 'routes' => ['admin.orders', 'admin.orders.show'], 'badge' => true],
        ['label' => 'Produk', 'href' => route('admin.products'), 'routes' => ['admin.products', 'admin.products.create', 'admin.products.edit', 'admin.products.save']],
        ['label' => 'Pelanggan', 'href' => route('admin.customers'), 'routes' => ['admin.customers', 'admin.customers.show']],
        ['label' => 'Laporan', 'href' => route('admin.report'), 'routes' => ['admin.report']],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#ffffff">
        <title>{{ $title }} · Warung Digital</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-neutral-900 antialiased">
        <div class="min-h-dvh w-full lg:grid lg:grid-cols-[220px_minmax(0,1fr)]">
            <aside class="sticky top-0 hidden h-dvh flex-col border-r border-neutral-200 bg-white lg:flex">
                <div class="px-5 pt-6 pb-2">
                    <p class="text-base font-bold">Warung Digital</p>
                    <p class="text-xs text-neutral-500">{{ $admin['shop'] }}</p>
                </div>
                <nav class="flex flex-1 flex-col gap-1 px-3 py-4">
                    @foreach ($nav as $item)
                        @php $active = request()->routeIs($item['routes']); @endphp
                        <a href="{{ $item['href'] }}" class="rounded-md px-3 py-2 text-sm {{ $active ? 'bg-neutral-100 font-semibold' : 'text-neutral-600 hover:bg-neutral-100' }}" @if ($active) aria-current="page" @endif @if (($item['badge'] ?? false) && $attention > 0) aria-label="{{ $item['label'] }}, {{ $attention }} perlu tindakan" @endif>
                            {{ $item['label'] }}
                            @if (($item['badge'] ?? false) && $attention > 0)
                                ({{ $attention }})
                            @endif
                        </a>
                    @endforeach
                    <a href="{{ route('home') }}" class="mt-2 rounded-md px-3 py-2 text-sm text-neutral-600 hover:bg-neutral-100">Lihat etalase</a>
                </nav>
                <div class="border-t border-neutral-200 px-5 py-4">
                    <p class="text-sm font-semibold">Admin: {{ $admin['name'] }}</p>
                    <form method="post" action="{{ route('admin.logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="text-sm font-semibold text-neutral-600">Keluar</button>
                    </form>
                </div>
            </aside>

            <div class="min-w-0">
                <header class="sticky top-0 z-20 border-b border-neutral-200 bg-white">
                    <div class="flex items-center gap-3 px-4 py-3 lg:px-8">
                        <div class="min-w-0 flex-1">
                            <h1 class="truncate text-base font-bold">{{ $title }}</h1>
                            @if ($subtitle !== '')
                                <p class="truncate text-xs text-neutral-500">{{ $subtitle }}</p>
                            @endif
                        </div>
                        <form method="get" action="{{ route('admin.search') }}" class="mx-auto hidden min-w-0 max-w-md flex-1 items-center gap-2 md:flex">
                            <label class="sr-only" for="admin-q">Cari pesanan atau pelanggan</label>
                            <input id="admin-q" name="q" value="{{ request()->routeIs('admin.search') ? request('q') : '' }}" placeholder="Cari pesanan atau pelanggan" class="w-full rounded-md border border-neutral-300 px-3 py-2 text-sm outline-none placeholder:text-neutral-400">
                        </form>
                        <p class="ml-auto shrink-0 text-sm font-semibold">{{ $admin['name'] }}</p>
                    </div>
                    <form method="get" action="{{ route('admin.search') }}" class="px-4 pb-3 md:hidden">
                        <label class="sr-only" for="admin-q-mobile">Cari pesanan atau pelanggan</label>
                        <input id="admin-q-mobile" name="q" value="{{ request()->routeIs('admin.search') ? request('q') : '' }}" placeholder="Cari pesanan atau pelanggan" class="w-full rounded-md border border-neutral-300 px-3 py-2 text-sm outline-none placeholder:text-neutral-400">
                    </form>
                    <nav class="flex gap-2 overflow-x-auto px-4 pb-3 lg:hidden">
                        @foreach ($nav as $item)
                            @php $active = request()->routeIs($item['routes']); @endphp
                            <a href="{{ $item['href'] }}" class="shrink-0 rounded-md border border-neutral-300 px-3 py-1.5 text-sm {{ $active ? 'bg-neutral-900 font-semibold text-white' : '' }}" @if ($active) aria-current="page" @endif>
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                        <form method="post" action="{{ route('admin.logout') }}" class="shrink-0">
                            @csrf
                            <button type="submit" class="rounded-md border border-neutral-300 px-3 py-1.5 text-sm">Keluar</button>
                        </form>
                    </nav>
                </header>

                <main class="px-4 py-5 lg:px-8 lg:py-6">
                    @if (session('status'))
                        <p class="mb-4 rounded-md border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
                    @endif
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
