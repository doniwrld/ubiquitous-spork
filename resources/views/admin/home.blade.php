<x-admin.layout title="Ringkasan" subtitle="Performa toko hari ini">
    <section class="grid gap-3 md:grid-cols-3">
        <article class="border border-neutral-200 bg-white p-4">
            <p class="text-sm text-neutral-500">Omzet bulan ini · {{ $snapshot['month_label'] }}</p>
            <p class="mt-2 text-2xl font-bold">{{ \App\Support\Catalog::rupiah($snapshot['revenue_month']) }}</p>
            <p class="mt-2 text-sm font-semibold">{{ $snapshot['delta_label'] }}</p>
            <p class="mt-1 text-xs text-neutral-500">{{ $snapshot['delta_basis'] }} · {{ \App\Support\Catalog::rupiah($snapshot['revenue_previous']) }}</p>
        </article>
        <article class="border border-neutral-200 bg-white p-4">
            <p class="text-sm text-neutral-500">Perlu tindakan</p>
            <p class="mt-2 text-2xl font-bold">{{ $snapshot['attention'] }}</p>
            <p class="mt-2 text-sm text-neutral-600">{{ $snapshot['attention_caption'] }}</p>
        </article>
        <article class="border border-neutral-200 bg-white p-4">
            <p class="text-sm text-neutral-500">Stok menipis ({{ \App\Support\Desk::LOW_STOCK }} pcs atau kurang)</p>
            <p class="mt-2 text-2xl font-bold">{{ $snapshot['low_stock'] }}</p>
            <p class="mt-2 text-sm text-neutral-600">{{ $snapshot['low_caption'] }}</p>
        </article>
    </section>

    <section class="mt-8">
        <div class="mb-3 flex items-center justify-between gap-3">
            <h2 class="text-base font-bold">Pesanan terbaru</h2>
            <a href="{{ route('admin.orders') }}" class="text-sm font-semibold text-primary">Lihat semua</a>
        </div>
        <div class="mb-2 hidden px-4 text-xs font-semibold text-neutral-500 uppercase md:grid md:grid-cols-[7.5rem_11rem_minmax(0,1fr)_7rem_4.5rem_5.5rem] md:gap-3">
            <span>Pesanan</span>
            <span>Pelanggan</span>
            <span>Barang</span>
            <span class="text-right">Total</span>
            <span>Tanggal</span>
            <span class="text-right">Status</span>
        </div>
        <div class="space-y-2">
            @foreach ($orders as $order)
                <x-admin.order-row :order="$order" />
            @endforeach
        </div>
    </section>

    <section class="mt-8">
        <h2 class="text-base font-bold">Stok yang perlu diisi</h2>
        @if ($lowStock === [])
            <p class="mt-3 border border-neutral-200 bg-white px-4 py-5 text-sm text-neutral-500">Semua produk masih di atas {{ \App\Support\Desk::LOW_STOCK }} pcs.</p>
        @else
            <div class="mt-3 space-y-2">
                @foreach ($lowStock as $product)
                    <a href="{{ route('admin.products') }}" class="flex items-center gap-3 border border-neutral-200 bg-white px-4 py-3">
                        <img src="{{ asset($product['image']) }}" alt="" class="size-12 rounded-md object-cover">
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-semibold">{{ $product['name'] }}</span>
                            <span class="block text-sm text-neutral-500">{{ $product['sku'] }} · {{ $product['stock'] }} / {{ $product['par'] }}</span>
                        </span>
                        <span class="rounded border border-amber-300 px-2 py-0.5 text-xs font-semibold text-amber-800">{{ $product['level'] }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</x-admin.layout>
