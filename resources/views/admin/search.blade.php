<x-admin.layout title="Pencarian" subtitle="{{ $result['query'] === '' ? 'Cari pesanan atau pelanggan' : 'Hasil untuk “'.$result['query'].'”' }}">
    @if ($result['query'] === '')
        <p class="border border-neutral-200 bg-white px-4 py-8 text-center text-sm text-neutral-500">Ketik nomor pesanan atau nama pelanggan.</p>
    @elseif ($result['orders'] === [] && $result['customers'] === [])
        <p class="border border-neutral-200 bg-white px-4 py-8 text-center text-sm text-neutral-500">Tidak ada pesanan atau pelanggan untuk “{{ $result['query'] }}”.</p>
    @else
        @if ($result['customers'] !== [])
            <h2 class="mb-3 text-base font-bold">Pelanggan</h2>
            <div class="space-y-2">
                @foreach ($result['customers'] as $customer)
                    <a href="{{ route('admin.customers.show', ['email' => $customer['email']]) }}" class="block border border-neutral-200 bg-white px-4 py-3">
                        <p class="font-semibold">{{ $customer['name'] }}</p>
                        <p class="text-sm break-all text-neutral-500">{{ $customer['email'] }} · {{ $customer['phone_label'] }} · {{ $customer['city'] }}</p>
                    </a>
                @endforeach
            </div>
        @endif

        @if ($result['orders'] !== [])
            <h2 class="mt-6 mb-3 text-base font-bold">Pesanan</h2>
            <div class="space-y-2">
                @foreach ($result['orders'] as $order)
                    <x-admin.order-row :order="$order" />
                @endforeach
            </div>
        @endif
    @endif
</x-admin.layout>
