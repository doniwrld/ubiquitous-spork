<x-admin.layout title="Pelanggan" subtitle="Pembeli dari pesanan toko">
    @if ($customers === [])
        <p class="border border-neutral-200 bg-white px-4 py-8 text-center text-sm text-neutral-500">Belum ada pelanggan.</p>
    @else
        <div class="space-y-2">
            @foreach ($customers as $customer)
                <a href="{{ route('admin.customers.show', ['email' => $customer['email']]) }}" class="flex flex-col gap-3 border border-neutral-200 bg-white p-4 sm:flex-row sm:items-center">
                    <span class="grid size-12 shrink-0 place-items-center rounded-md bg-neutral-100 text-sm font-bold">{{ $customer['initials'] }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold">{{ $customer['name'] }}</p>
                        <p class="text-sm break-all text-neutral-500">{{ $customer['email'] }} · {{ $customer['phone_label'] }}</p>
                    </div>
                    <p class="text-sm sm:w-28">{{ $customer['city'] }}</p>
                    <p class="text-sm text-neutral-500 sm:w-28">{{ $customer['orders'] }} pesanan</p>
                    <div class="sm:w-32 sm:text-right">
                        <p class="text-xs text-neutral-500">Belanja lunas</p>
                        <p class="font-bold">{{ \App\Support\Catalog::rupiah($customer['spent']) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</x-admin.layout>
