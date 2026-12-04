@props(['order'])

<a href="{{ route('admin.orders.show', $order['number']) }}" class="grid gap-1 border border-neutral-200 bg-white px-4 py-3 md:grid-cols-[7.5rem_11rem_minmax(0,1fr)_7rem_4.5rem_5.5rem] md:items-center md:gap-3">
    <span class="font-semibold">#{{ $order['number'] }}</span>
    <span class="truncate">{{ $order['name'] }}</span>
    <span class="text-sm text-neutral-500">{{ $order['summary'] }}</span>
    <span class="font-semibold md:text-right">{{ \App\Support\Catalog::rupiah($order['total']) }}</span>
    <span class="text-sm text-neutral-500">{{ $order['date_short'] }}</span>
    <x-admin.pill :status="$order['status']" class="justify-self-start md:justify-self-end" />
</a>
