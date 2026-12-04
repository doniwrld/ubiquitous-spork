<x-shop.layout title="Voucher Saya">
    <x-shop.page-header title="Voucher Saya" :back="route('profile')" />

    <div class="px-5 pb-10 md:pt-2">
        <p class="text-sm text-neutral-500">Voucher aktif dipotong otomatis di checkout kalau belanja memenuhi syarat.</p>

        <div class="mt-3 grid gap-3 md:grid-cols-2">
        @foreach ($vouchers as $voucher)
            <article class="border border-neutral-200 bg-white p-4 {{ $voucher['active'] ? '' : 'opacity-70' }}">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-primary">{{ $voucher['code'] }}</p>
                        <p class="mt-1 text-base font-bold">Potongan {{ \App\Support\Catalog::rupiah($voucher['amount']) }}</p>
                    </div>
                    <span class="shrink-0 rounded border px-2 py-0.5 text-xs font-semibold {{ $voucher['active'] ? 'border-green-300 text-green-800' : 'border-neutral-300 text-neutral-500' }}">
                        {{ $voucher['active'] ? 'Aktif' : 'Kedaluwarsa' }}
                    </span>
                </div>
                <p class="mt-2 text-sm text-neutral-500">Minimal belanja {{ \App\Support\Catalog::rupiah($voucher['minimum']) }}</p>
                <p class="mt-0.5 text-xs text-neutral-500">Berlaku sampai {{ $voucher['until'] }}</p>
                @if ($voucher['auto'])
                    <p class="mt-2 text-xs text-neutral-500">Dipakai otomatis. Tidak perlu diketik.</p>
                @endif
            </article>
        @endforeach
        </div>
    </div>
</x-shop.layout>
