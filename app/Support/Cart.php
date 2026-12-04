<?php

namespace App\Support;

class Cart
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function items(): array
    {
        $lines = session('cart', []);
        $items = [];

        foreach ($lines as $slug => $qty) {
            $product = Catalog::find((string) $slug);

            if ($product === null || (int) $qty < 1) {
                continue;
            }

            $product['qty'] = (int) $qty;
            $product['line'] = $product['price'] * (int) $qty;
            $items[] = $product;
        }

        return $items;
    }

    /**
     * @return array<int, array{umkm: string, city: string, items: array<int, array<string, mixed>>}>
     */
    public static function groups(): array
    {
        $groups = [];

        foreach (self::items() as $item) {
            $key = $item['umkm'];
            $groups[$key]['umkm'] = $item['umkm'];
            $groups[$key]['city'] = $item['city'];
            $groups[$key]['items'][] = $item;
        }

        return array_values($groups);
    }

    public static function add(string $slug, int $qty): void
    {
        $cart = session('cart', []);
        $cart[$slug] = min(20, ($cart[$slug] ?? 0) + max(1, $qty));
        session(['cart' => $cart]);
    }

    public static function set(string $slug, int $qty): void
    {
        $cart = session('cart', []);

        if ($qty < 1) {
            unset($cart[$slug]);
        } else {
            $cart[$slug] = min(20, $qty);
        }

        session(['cart' => $cart]);
    }

    public static function clear(): void
    {
        session()->forget('cart');
    }

    public static function count(): int
    {
        return (int) array_sum(session('cart', []));
    }

    public static function subtotal(): int
    {
        return (int) array_sum(array_column(self::items(), 'line'));
    }
}
