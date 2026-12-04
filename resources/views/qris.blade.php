<x-shop.layout title="Pembayaran" :nav="false">
    <x-shop.page-header title="Pembayaran" :back="route('checkout')" />

    <div class="px-5 pb-28 text-center md:mx-auto md:max-w-md md:pt-8">
        <p class="text-sm text-neutral-500">Selesaikan simulasi pembayaran dalam <span data-timer class="font-semibold">15:00</span></p>
        <div class="mx-auto mt-5 grid size-52 place-items-center border border-neutral-200 bg-white">
            <div class="text-primary">
                <x-shop.icon name="qr" class="mx-auto size-16" />
                <p class="mt-2 text-xs font-semibold">SIMULASI QRIS</p>
            </div>
        </div>
        <p class="mt-3 text-xs text-neutral-500">Kode ini untuk prototipe tugas, bukan pembayaran sungguhan.</p>

        <dl class="mt-6 space-y-2 border border-neutral-200 bg-white p-4 text-left text-sm">
            <div class="flex justify-between"><dt class="text-neutral-500">No. pesanan</dt><dd class="font-semibold">#{{ $order['number'] }}</dd></div>
            <div class="flex justify-between"><dt class="text-neutral-500">Metode</dt><dd class="font-semibold">QRIS</dd></div>
            <div class="flex justify-between"><dt class="text-neutral-500">Total pembayaran</dt><dd class="font-bold text-primary">{{ \App\Support\Catalog::rupiah($order['quote']['total']) }}</dd></div>
        </dl>
    </div>

    <form method="post" action="{{ route('qris.confirm') }}" class="fixed inset-x-0 bottom-0 z-30 mx-auto w-full max-w-[430px] border-t border-neutral-200 bg-white px-5 py-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] md:max-w-6xl">
        @csrf
        <button type="submit" class="w-full rounded-md bg-primary py-2.5 text-sm font-semibold text-white">Saya Sudah Bayar</button>
    </form>

    <script>
        const label = document.querySelector('[data-timer]');
        let left = 15 * 60;
        const tick = () => {
            const minutes = String(Math.floor(left / 60)).padStart(2, '0');
            const seconds = String(left % 60).padStart(2, '0');
            label.textContent = minutes + ':' + seconds;
            if (left > 0) {
                left -= 1;
            }
        };
        tick();
        setInterval(tick, 1000);
    </script>
</x-shop.layout>
