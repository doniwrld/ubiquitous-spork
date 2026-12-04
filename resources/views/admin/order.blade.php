<x-admin.layout title="#{{ $order['number'] }}" subtitle="{{ $order['name'] }} · {{ $order['date_label'] }}">
    <a href="{{ route('admin.orders') }}" class="mb-4 inline-block text-sm font-semibold text-primary">← Semua pesanan</a>

    <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <section class="border border-neutral-200 bg-white p-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold">#{{ $order['number'] }}</h2>
                    <p class="mt-1 text-sm text-neutral-500">{{ $order['summary'] }}</p>
                </div>
                <x-admin.pill :status="$order['status']" />
            </div>

            <ul class="mt-5 space-y-3">
                @foreach ($order['items'] as $item)
                    <li class="flex items-center gap-3">
                        @if ($item['image'] !== '')
                            <img src="{{ asset($item['image']) }}" alt="" class="size-14 rounded-md object-cover">
                        @endif
                        <span class="min-w-0 flex-1">
                            <span class="block font-semibold">{{ $item['name'] }}</span>
                            <span class="block text-sm text-neutral-500">×{{ $item['qty'] }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>

            <dl class="mt-5 grid gap-3 border-t border-neutral-200 pt-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-neutral-500">Total</dt>
                    <dd class="font-bold">{{ \App\Support\Catalog::rupiah($order['total']) }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Pembayaran</dt>
                    <dd class="font-semibold">{{ $order['payment_label'] }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Kurir</dt>
                    <dd class="font-semibold">{{ $order['courier_label'] }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Resi</dt>
                    <dd class="font-semibold break-all">{{ $order['resi'] ?: 'Belum ada resi' }}</dd>
                </div>
            </dl>

            @if ($order['note'])
                <p class="mt-4 border border-neutral-200 bg-neutral-100 px-3 py-2.5 text-sm text-neutral-600">{{ $order['note'] }}</p>
            @endif
        </section>

        <aside class="space-y-4">
            <section class="border border-neutral-200 bg-white p-4">
                <h2 class="font-bold">Pelanggan</h2>
                <p class="mt-2 font-semibold">{{ $order['name'] }}</p>
                <p class="text-sm break-all text-neutral-500">{{ $order['email'] }}</p>
                <p class="text-sm text-neutral-500">{{ $order['phone_label'] }}</p>
                <p class="mt-2 text-sm">{{ $order['area'] }}</p>
            </section>

            <section class="border border-neutral-200 bg-white p-4">
                <h2 class="font-bold">Ubah status</h2>
                <p class="mt-1 text-sm text-neutral-500">Status ini hanya di dasbor. Lacak pesanan pembeli tidak ikut berubah.</p>
                @error('status')
                    <p class="mt-3 text-sm text-red-700">{{ $message }}</p>
                @enderror
                @if ($targets === [])
                    <p class="mt-4 text-sm text-neutral-500">Tidak ada tindakan lagi untuk status ini.</p>
                @else
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($targets as $status => $label)
                            <form method="post" action="{{ route('admin.orders.update', $order['number']) }}">
                                @csrf
                                <input type="hidden" name="status" value="{{ $status }}">
                                <button type="submit" class="rounded-md border px-4 py-2 text-sm font-semibold {{ $status === 'batal' ? 'border-red-300 text-red-700' : 'bg-primary text-white' }}">{{ $label }}</button>
                            </form>
                        @endforeach
                    </div>
                @endif
            </section>
        </aside>
    </div>
</x-admin.layout>
