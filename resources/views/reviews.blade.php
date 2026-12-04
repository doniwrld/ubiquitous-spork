<x-shop.layout title="Ulasan Saya">
    <x-shop.page-header title="Ulasan Saya" :back="route('profile')" />

    <div class="px-5 pb-10">
        <div class="mt-10 text-center">
            <p class="font-semibold">Belum ada ulasan</p>
            <p class="mt-1 text-sm text-neutral-500">Ulasan bisa ditulis setelah pesanan selesai. Angka di profil mengikuti ulasan yang sudah kamu kirim.</p>
            <a href="{{ route('orders', ['status' => 'selesai']) }}" class="mt-5 inline-block rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white">Lihat pesanan selesai</a>
        </div>
    </div>
</x-shop.layout>
