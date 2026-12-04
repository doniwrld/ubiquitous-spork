<x-shop.layout :title="'#'.$order['number']">
    <x-shop.page-header title="Lacak Pesanan" :back="route('orders')" />

    <article class="px-5 pb-8 md:pt-6">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-xl font-bold">#{{ $order['number'] }}</h2>
                <p class="mt-0.5 text-sm text-neutral-500">{{ $order['date'] }}</p>
            </div>
            <x-shop.status-pill :status="$order['status']" />
        </div>

        <section class="mt-4 border border-neutral-200 bg-white p-4">
            <p class="text-sm font-semibold">{{ \App\Support\Quote::COURIERS[$order['courier']]['label'] }}</p>
            @if ($order['resi'])
                <p class="mt-1 text-sm text-neutral-500">
                    Resi <span class="font-semibold text-neutral-900 select-all">{{ $order['resi'] }}</span>
                </p>
                <button type="button" data-copy="{{ $order['resi'] }}" class="mt-2 text-sm font-semibold text-primary">Salin resi</button>
            @elseif ($order['status'] === 'dikemas')
                <p class="mt-1 text-sm text-neutral-500">Resi terbit setelah paket diserahkan ke kurir.</p>
            @endif
            @if ($order['eta'])
                <p class="mt-2 text-sm font-semibold">{{ $order['eta'] }}</p>
            @endif
            @if ($order['note'])
                <p class="mt-2 text-sm text-red-700">{{ $order['note'] }}</p>
            @endif
        </section>

        <div class="mt-4 md:grid md:grid-cols-2 md:items-start md:gap-6">
        <div>
        <section>
            <h3 class="text-sm font-bold">Barang</h3>
            <ul class="mt-2 space-y-2">
                @foreach ($order['items'] as $item)
                    <li class="flex items-center gap-3 border border-neutral-200 bg-white p-2.5">
                        <img src="{{ asset($item['image']) }}" alt="" class="size-12 rounded-md object-cover">
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-semibold">{{ $item['name'] }} ×{{ $item['qty'] }}</span>
                            <span class="block truncate text-xs text-neutral-500">{{ $item['umkm'] }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>

        <dl class="mt-4 space-y-2 border border-neutral-200 bg-white p-4 text-sm">
            <div class="flex justify-between gap-3">
                <dt class="text-neutral-500">Pembayaran</dt>
                <dd class="font-semibold">{{ \App\Support\Quote::PAYMENTS[$order['payment']]['label'] }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-neutral-500">Total</dt>
                <dd class="font-bold">{{ \App\Support\Catalog::rupiah($order['total']) }}</dd>
            </div>
        </dl>
        </div>

        <section class="mt-5 border border-neutral-200 bg-white p-4 md:mt-0">
            <h3 class="text-sm font-bold">Perjalanan paket</h3>
            <div class="mt-3">
                <x-shop.timeline :steps="$order['steps']" />
            </div>
        </section>
        </div>
    </article>

    @if ($order['resi'])
        <script>
            document.querySelectorAll('[data-copy]').forEach((button) => {
                button.addEventListener('click', async () => {
                    const value = button.dataset.copy;
                    try {
                        await navigator.clipboard.writeText(value);
                    } catch {
                        const field = document.createElement('textarea');
                        field.value = value;
                        document.body.appendChild(field);
                        field.select();
                        document.execCommand('copy');
                        field.remove();
                    }
                    button.textContent = 'Tersalin';
                });
            });
        </script>
    @endif
</x-shop.layout>
