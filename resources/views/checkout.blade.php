<x-shop.layout title="Checkout" :nav="false">
    <x-shop.page-header title="Checkout" :back="route('cart')" />

    <form method="post" action="{{ route('checkout.store') }}" id="checkout" class="space-y-5 px-5 pb-28 md:grid md:grid-cols-[minmax(0,1fr)_20rem] md:items-start md:gap-6 md:space-y-0 md:pt-6" data-subtotal="{{ $subtotal }}" data-discount="{{ $discount }}">
        @csrf

        <div class="space-y-5">
        <section>
            <h2 class="text-sm font-bold">Alamat pengiriman</h2>
            <div class="mt-2 flex gap-3 border border-neutral-200 bg-white p-3">
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold">{{ $address['recipient'] }} · {{ $address['phone_label'] }}</span>
                    <span class="mt-1 block text-xs text-neutral-500">{{ $address['summary'] }}</span>
                    <a href="{{ route('address.edit', ['next' => 'checkout']) }}" class="mt-1 inline-block text-xs font-semibold text-primary">Ubah</a>
                </span>
            </div>
        </section>

        <section>
            <h2 class="text-sm font-bold">Barang yang dibayar</h2>
            <ul class="mt-2 space-y-2">
                @foreach ($groups as $group)
                    @foreach ($group['items'] as $item)
                        <li class="flex items-center gap-3 border border-neutral-200 bg-white p-2.5">
                            <img src="{{ asset($item['image']) }}" alt="" class="size-12 rounded-md object-cover">
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold">{{ $item['name'] }}</span>
                                <span class="block truncate text-xs text-neutral-500">{{ $group['umkm'] }} · ×{{ $item['qty'] }}</span>
                            </span>
                            <span class="text-sm font-semibold">{{ \App\Support\Catalog::rupiah($item['line']) }}</span>
                        </li>
                    @endforeach
                @endforeach
            </ul>
        </section>

        <fieldset>
            <legend class="text-sm font-bold">Kurir</legend>
            <div class="mt-2 space-y-2">
                @foreach ($couriers as $key => $courier)
                    <label class="flex cursor-pointer items-center gap-3 border border-neutral-300 bg-white p-3 has-[:checked]:border-primary">
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-semibold">{{ $courier['label'] }}</span>
                            <span class="block text-xs text-neutral-500">{{ $courier['eta'] }}</span>
                        </span>
                        <span class="text-sm font-semibold">{{ \App\Support\Catalog::rupiah($courier['fee']) }}</span>
                        <input type="radio" name="courier" value="{{ $key }}" class="size-4 accent-primary" data-fee="{{ $courier['fee'] }}" @checked($key === 'jne') required>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <fieldset>
            <legend class="text-sm font-bold">Metode pembayaran</legend>
            <div class="mt-2 space-y-2">
                @foreach ($payments as $key => $payment)
                    <label class="flex cursor-pointer items-center gap-3 border border-neutral-300 bg-white p-3 has-[:checked]:border-primary">
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-semibold">{{ $payment['label'] }}</span>
                            <span class="block text-xs text-neutral-500">{{ $payment['hint'] }}</span>
                        </span>
                        <span class="text-xs text-neutral-500">{{ $payment['fee'] > 0 ? \App\Support\Catalog::rupiah($payment['fee']) : 'Gratis' }}</span>
                        <input type="radio" name="payment" value="{{ $key }}" class="size-4 accent-primary" data-fee="{{ $payment['fee'] }}" @checked($key === $preferredPayment) required>
                    </label>
                @endforeach
            </div>
        </fieldset>
        </div>

        <section class="border border-neutral-200 bg-white p-4 text-sm md:sticky md:top-32">
            <dl class="space-y-2">
                <div class="flex justify-between"><dt class="text-neutral-500">Subtotal produk</dt><dd>{{ \App\Support\Catalog::rupiah($subtotal) }}</dd></div>
                <div class="flex justify-between"><dt class="text-neutral-500">Diskon voucher</dt><dd>{{ $discount > 0 ? \App\Support\Catalog::rupiah(-$discount) : 'Rp0' }}</dd></div>
                <div class="flex justify-between"><dt class="text-neutral-500">Ongkos kirim</dt><dd data-shipping>{{ \App\Support\Catalog::rupiah($quote['shipping']) }}</dd></div>
                <div class="flex justify-between"><dt class="text-neutral-500">Biaya layanan</dt><dd>{{ \App\Support\Catalog::rupiah($quote['service']) }}</dd></div>
                <div class="flex justify-between"><dt class="text-neutral-500">Biaya metode bayar</dt><dd data-payfee>{{ $quote['pay_fee'] > 0 ? \App\Support\Catalog::rupiah($quote['pay_fee']) : 'Gratis' }}</dd></div>
            </dl>
        </section>
    </form>

    <div class="fixed inset-x-0 bottom-0 z-30 mx-auto flex w-full max-w-[430px] items-center justify-between gap-3 border-t border-neutral-200 bg-white px-5 py-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] md:max-w-6xl">
        <div>
            <p class="text-xs text-neutral-500">Total pembayaran</p>
            <p class="text-base font-bold" data-total>{{ \App\Support\Catalog::rupiah($quote['total']) }}</p>
        </div>
        <button type="submit" form="checkout" class="rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white">Bayar Sekarang</button>
    </div>

    <script>
        const form = document.getElementById('checkout');
        const subtotal = Number(form.dataset.subtotal);
        const discount = Number(form.dataset.discount);
        const service = 1000;
        const rupiah = (amount) => 'Rp' + Math.abs(amount).toLocaleString('id-ID');
        const refresh = () => {
            const shipping = Number(form.querySelector('input[name="courier"]:checked')?.dataset.fee || 0);
            const payFee = Number(form.querySelector('input[name="payment"]:checked')?.dataset.fee || 0);
            document.querySelector('[data-shipping]').textContent = rupiah(shipping);
            document.querySelector('[data-payfee]').textContent = payFee > 0 ? rupiah(payFee) : 'Gratis';
            document.querySelector('[data-total]').textContent = rupiah(subtotal - discount + shipping + service + payFee);
        };
        form.addEventListener('change', refresh);
    </script>
</x-shop.layout>
