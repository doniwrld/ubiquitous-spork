<x-admin.layout title="Laporan" subtitle="Omzet pesanan lunas">
    <p class="border border-neutral-200 bg-neutral-100 px-4 py-3 text-sm text-neutral-600">
        Omzet {{ \App\Support\Catalog::rupiah($report['paid_total']) }} dari pesanan yang sudah dibayar.
        Pesanan baru, batal, dan yang belum dibayar tidak dihitung.
    </p>

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        <section class="border border-neutral-200 bg-white p-4">
            <h2 class="font-bold">Omzet per bulan</h2>
            <div class="mt-4 space-y-4">
                @foreach ($report['months'] as $month)
                    <div>
                        <div class="mb-1 flex items-baseline justify-between gap-3 text-sm">
                            <span>{{ $month['label'] }}</span>
                            <span class="font-bold">{{ \App\Support\Catalog::rupiah($month['total']) }}</span>
                        </div>
                        <div class="h-1.5 overflow-hidden rounded-sm bg-neutral-200">
                            <div class="h-full bg-primary" style="width: {{ $month['width'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="border border-neutral-200 bg-white p-4">
            <h2 class="font-bold">Status pesanan</h2>
            <p class="mt-1 text-sm text-neutral-500">{{ $report['order_count'] }} pesanan di dasbor</p>
            <div class="mt-4 space-y-4">
                @foreach ($report['statuses'] as $status)
                    <div>
                        <div class="mb-1 flex items-baseline justify-between gap-3 text-sm">
                            <span>{{ $status['label'] }}</span>
                            <span class="font-bold">{{ $status['count'] }}</span>
                        </div>
                        <div class="h-1.5 overflow-hidden rounded-sm bg-neutral-200">
                            <div class="h-full bg-primary" style="width: {{ $status['width'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <section class="mt-4 border border-neutral-200 bg-white p-4">
        <h2 class="font-bold">Produk terlaris</h2>
        <p class="mt-1 text-sm text-neutral-500">Dari pesanan lunas, dihitung dengan harga katalog sekarang.</p>
        @if ($report['products'] === [])
            <p class="mt-4 text-sm text-neutral-500">Belum ada barang terjual.</p>
        @else
            <div class="mt-4 space-y-4">
                @foreach ($report['products'] as $product)
                    <div>
                        <div class="mb-1 flex items-baseline justify-between gap-3 text-sm">
                            <span>{{ $product['name'] }}</span>
                            <span class="shrink-0 text-neutral-500">{{ $product['qty'] }} pcs · {{ \App\Support\Catalog::rupiah($product['revenue']) }}</span>
                        </div>
                        <div class="h-1.5 overflow-hidden rounded-sm bg-neutral-200">
                            <div class="h-full bg-primary" style="width: {{ $product['width'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</x-admin.layout>
