<?php

namespace App\Support;

class Quote
{
    public const COURIERS = [
        'jne' => ['label' => 'JNE Reguler', 'eta' => 'Estimasi 2–3 hari', 'fee' => 12000],
        'sicepat' => ['label' => 'SiCepat BEST', 'eta' => 'Estimasi 1 hari', 'fee' => 18000],
    ];

    public const PAYMENTS = [
        'qris' => ['label' => 'QRIS', 'hint' => 'GoPay, OVO, DANA, m-banking', 'fee' => 0],
        'transfer' => ['label' => 'Transfer Bank', 'hint' => 'BCA, BRI, Mandiri', 'fee' => 0],
        'cod' => ['label' => 'COD', 'hint' => 'Bayar di tempat saat barang tiba', 'fee' => 2000],
    ];

    public static function discount(int $subtotal): int
    {
        return $subtotal >= 100000 ? 10000 : 0;
    }

    /**
     * @return array{subtotal: int, discount: int, shipping: int, service: int, pay_fee: int, total: int}
     */
    public static function total(int $subtotal, string $courier, string $payment): array
    {
        $shipping = self::COURIERS[$courier]['fee'] ?? self::COURIERS['jne']['fee'];
        $payFee = self::PAYMENTS[$payment]['fee'] ?? 0;
        $service = 1000;
        $discount = self::discount($subtotal);

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping' => $shipping,
            'service' => $service,
            'pay_fee' => $payFee,
            'total' => max(0, $subtotal - $discount + $shipping + $service + $payFee),
        ];
    }
}
