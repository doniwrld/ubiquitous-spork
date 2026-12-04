<x-admin.layout title="Pesanan" subtitle="Masuk, dikemas, dan sudah dikirim">
    <div class="flex flex-wrap gap-2">
        @foreach ($filters as $key => $label)
            @php
                $active = $status === $key;
                $href = $key === 'semua' ? route('admin.orders') : route('admin.orders', ['status' => $key]);
            @endphp
            <a href="{{ $href }}" class="rounded-md border border-neutral-300 px-3 py-1.5 text-sm {{ $active ? 'bg-neutral-900 font-semibold text-white' : '' }}" @if ($active) aria-current="true" @endif>
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if ($orders === [])
        <p class="mt-8 border border-neutral-200 bg-white px-4 py-8 text-center text-sm text-neutral-500">Tidak ada pesanan di tab {{ $filters[$status] }}.</p>
    @else
        <div class="mt-4 mb-2 hidden px-4 text-xs font-semibold text-neutral-500 uppercase md:grid md:grid-cols-[7.5rem_11rem_minmax(0,1fr)_7rem_4.5rem_5.5rem] md:gap-3">
            <span>Pesanan</span>
            <span>Pelanggan</span>
            <span>Barang</span>
            <span class="text-right">Total</span>
            <span>Tanggal</span>
            <span class="text-right">Status</span>
        </div>
        <div class="mt-2 space-y-2 md:mt-0">
            @foreach ($orders as $order)
                <x-admin.order-row :order="$order" />
            @endforeach
        </div>
    @endif
</x-admin.layout>
