@props(['product'])

<a href="{{ route('products.show', $product['slug']) }}" class="block border border-neutral-200 bg-white">
    <span class="block overflow-hidden">
        <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="aspect-square w-full object-cover">
    </span>
    <span class="block p-3">
        <span class="block text-sm font-semibold text-neutral-900">{{ $product['name'] }}</span>
        <span class="mt-0.5 block truncate text-xs text-neutral-500">{{ $product['umkm'] }}</span>
        <span class="mt-1 block text-sm text-neutral-500">{{ number_format($product['rating'], 1) }} · {{ $product['sold'] }} terjual</span>
        <span class="mt-1 block text-sm font-bold text-primary">{{ \App\Support\Catalog::rupiah($product['price']) }}</span>
    </span>
</a>
