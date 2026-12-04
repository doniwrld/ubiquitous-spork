<x-admin.layout title="{{ $customer['name'] }}" subtitle="{{ $customer['email'] }}">
    <a href="{{ route('admin.customers') }}" class="inline-block text-sm font-semibold text-primary">← Kembali ke pelanggan</a>

    <section class="mt-4 flex flex-col gap-3 border border-neutral-200 bg-white p-4 sm:flex-row sm:items-center">
        <span class="grid size-12 shrink-0 place-items-center rounded-md bg-neutral-100 text-base font-bold">{{ $customer['initials'] }}</span>
        <div class="min-w-0 flex-1">
            <p class="text-base font-bold">{{ $customer['name'] }}</p>
            <p class="text-sm break-all text-neutral-500">{{ $customer['email'] }} · {{ $customer['phone_label'] }}</p>
            <p class="mt-1 text-sm text-neutral-500">{{ $customer['area'] }}</p>
        </div>
        <div class="sm:text-right">
            <p class="text-xs text-neutral-500">{{ $customer['orders'] }} pesanan · belanja lunas</p>
            <p class="text-lg font-bold">{{ \App\Support\Catalog::rupiah($customer['spent']) }}</p>
        </div>
    </section>

    <section class="mt-8">
        <h2 class="text-base font-bold">Pesanan {{ $customer['name'] }}</h2>
        @if ($orders === [])
            <p class="mt-3 border border-neutral-200 bg-white px-4 py-8 text-center text-sm text-neutral-500">Belum ada pesanan.</p>
        @else
            <div class="mt-3 space-y-2">
                @foreach ($orders as $order)
                    <x-admin.order-row :order="$order" />
                @endforeach
            </div>
        @endif
    </section>
</x-admin.layout>
