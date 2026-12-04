<x-shop.layout title="Pembayaran Berhasil" :nav="false">
    <div class="px-5 pt-16 text-center md:mx-auto md:max-w-md">
        <h1 class="text-xl font-bold">Pembayaran Berhasil!</h1>
        <p class="mt-2 text-sm text-neutral-500">Pesanan #{{ $order['number'] }} sudah diterima penjual dan sedang dikemas. Kami kirim notifikasi saat paket dikirim.</p>

        <dl class="mt-6 space-y-2 border border-neutral-200 bg-white p-4 text-left text-sm">
            <div class="flex justify-between"><dt class="text-neutral-500">Dibayar dengan</dt><dd class="font-semibold">{{ \App\Support\Quote::PAYMENTS[$order['payment']]['label'] }}</dd></div>
            <div class="flex justify-between"><dt class="text-neutral-500">Waktu</dt><dd class="font-semibold">{{ $order['paid_at'] }}</dd></div>
            <div class="flex justify-between"><dt class="text-neutral-500">Total</dt><dd class="font-bold">{{ \App\Support\Catalog::rupiah($order['quote']['total']) }}</dd></div>
        </dl>

        <div class="mt-6 space-y-3">
            <a href="{{ route('orders') }}" class="block rounded-md bg-primary py-2.5 text-sm font-semibold text-white">Lacak Pesanan</a>
            <a href="{{ route('home') }}" class="block rounded-md border border-neutral-300 py-2.5 text-sm font-semibold">Kembali ke Beranda</a>
        </div>
    </div>
</x-shop.layout>
