<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class Orders
{
    public const FILTERS = [
        'semua' => 'Semua',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
    ];

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function list(string $filter = 'semua'): array
    {
        $orders = self::owned();

        if (! isset(self::FILTERS[$filter]) || $filter === 'semua') {
            return $orders;
        }

        return array_values(array_filter(
            $orders,
            fn (array $order): bool => self::group($order['status']) === $filter,
        ));
    }

    /**
     * @param  array<int, array<string, mixed>>  $orders
     * @return array{featured: array<string, mixed>|null, history: array<int, array<string, mixed>>}
     */
    public static function present(array $orders): array
    {
        $featured = null;

        foreach (['dikirim', 'dikemas'] as $status) {
            foreach ($orders as $order) {
                if ($order['status'] === $status) {
                    $featured = $order;
                    break 2;
                }
            }
        }

        $history = array_values(array_filter(
            $orders,
            fn (array $order): bool => $featured === null || $order['number'] !== $featured['number'],
        ));

        return [
            'featured' => $featured,
            'history' => $history,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $number): ?array
    {
        foreach (self::owned() as $order) {
            if ($order['number'] === $number) {
                return $order;
            }
        }

        return null;
    }

    public static function count(): int
    {
        return count(self::owned());
    }

    /**
     * @return array{label: string, tone: string}
     */
    public static function pill(string $status): array
    {
        return match ($status) {
            'dikirim' => ['label' => 'Dikirim', 'tone' => 'info'],
            'selesai' => ['label' => 'Selesai', 'tone' => 'ok'],
            'batal' => ['label' => 'Batal', 'tone' => 'bad'],
            default => ['label' => 'Dikemas', 'tone' => 'info'],
        };
    }

    public static function group(string $status): string
    {
        return match ($status) {
            'dikirim' => 'dikirim',
            'selesai' => 'selesai',
            'batal' => 'batal',
            default => 'diproses',
        };
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function owned(): array
    {
        $user = Account::user();

        if ($user === null) {
            return [];
        }

        $orders = $user['email'] === Account::DEMO_EMAIL ? self::samples() : [];
        $live = session('order');

        if (is_array($live) && ($live['status'] ?? null) !== 'menunggu') {
            $buyer = $live['buyer'] ?? null;

            if (! is_string($buyer) || $buyer === $user['email']) {
                array_unshift($orders, self::fromSession($live));
            }
        }

        return $orders;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function samples(): array
    {
        $now = Carbon::now('Asia/Jakarta');
        $placed = $now->copy()->subDays(2)->setTime(10, 2);
        $eta = $now->copy()->addDays(2);

        return [
            self::make(
                number: 'WD1049',
                status: 'dikirim',
                courier: 'jne',
                payment: 'qris',
                resi: 'JNE0123456789',
                date: $placed->translatedFormat('j M Y'),
                eta: 'Estimasi tiba '.$eta->translatedFormat('j M Y'),
                total: 239000,
                items: [
                    self::item('kopi-arabika-250g', 2),
                    self::item('madu-hutan-500ml', 1),
                    self::item('keripik-tempe', 3),
                ],
                steps: [
                    self::step('Pesanan dibuat', $placed->translatedFormat('j M, H:i'), 'done'),
                    self::step('Pembayaran diterima (QRIS)', $placed->copy()->setTime(10, 4)->translatedFormat('j M, H:i'), 'done'),
                    self::step('Dikemas oleh penjual', $placed->copy()->setTime(14, 30)->translatedFormat('j M, H:i'), 'done'),
                    self::step('Dalam pengiriman · Hub Sleman', $now->copy()->subDay()->setTime(8, 15)->translatedFormat('j M, H:i'), 'current'),
                    self::step('Pesanan diterima', '—', 'pending'),
                ],
            ),
            self::make(
                number: 'WD1046',
                status: 'selesai',
                courier: 'jne',
                payment: 'qris',
                resi: 'JNE0098765432',
                date: '8 Nov 2026',
                eta: null,
                total: 95000,
                items: [self::item('madu-hutan-500ml', 1)],
                steps: [
                    self::step('Pesanan dibuat', '8 Nov, 11:05', 'done'),
                    self::step('Pembayaran diterima (QRIS)', '8 Nov, 11:06', 'done'),
                    self::step('Dikemas oleh penjual', '8 Nov, 15:40', 'done'),
                    self::step('Dalam pengiriman · Hub Sleman', '9 Nov, 08:10', 'done'),
                    self::step('Pesanan diterima', '10 Nov, 13:22', 'done'),
                ],
            ),
            self::make(
                number: 'WD1043',
                status: 'batal',
                courier: 'jne',
                payment: 'qris',
                resi: null,
                date: '3 Nov 2026',
                eta: null,
                total: 70000,
                note: 'Dibatalkan pembeli sebelum dibayar.',
                items: [self::item('sambal-roa-botol', 2)],
                steps: [
                    self::step('Pesanan dibuat', '3 Nov, 09:12', 'done'),
                    self::step('Dibatalkan pembeli', '3 Nov, 09:40', 'bad'),
                    self::step('Pengiriman tidak dilanjutkan', '—', 'pending'),
                ],
            ),
        ];
    }

    /**
     * @param  array<string, mixed>  $order
     * @return array<string, mixed>
     */
    private static function fromSession(array $order): array
    {
        $payment = Quote::PAYMENTS[$order['payment']]['label'] ?? 'Pembayaran';
        $items = [];

        foreach ($order['items'] as $item) {
            $items[] = [
                'name' => $item['name'],
                'qty' => (int) $item['qty'],
                'image' => $item['image'],
                'umkm' => $item['umkm'],
            ];
        }

        return self::make(
            number: (string) $order['number'],
            status: 'dikemas',
            courier: (string) $order['courier'],
            payment: (string) $order['payment'],
            resi: null,
            date: (string) $order['placed_at'],
            eta: Quote::COURIERS[$order['courier']]['eta'] ?? null,
            total: (int) $order['quote']['total'],
            items: $items,
            steps: [
                self::step('Pesanan dibuat', (string) $order['placed_at'], 'done'),
                self::step('Pembayaran diterima ('.$payment.')', (string) ($order['paid_at'] ?? '—'), 'done'),
                self::step('Dikemas oleh penjual', 'Sedang disiapkan', 'current'),
                self::step('Dalam pengiriman', 'Menunggu resi', 'pending'),
                self::step('Pesanan diterima', '—', 'pending'),
            ],
        );
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @param  array<int, array{label: string, detail: string, state: string}>  $steps
     * @return array<string, mixed>
     */
    private static function make(
        string $number,
        string $status,
        string $courier,
        string $payment,
        ?string $resi,
        string $date,
        ?string $eta,
        int $total,
        array $items,
        array $steps,
        ?string $note = null,
    ): array {
        return [
            'number' => $number,
            'status' => $status,
            'courier' => $courier,
            'payment' => $payment,
            'resi' => $resi,
            'date' => $date,
            'eta' => $eta,
            'total' => $total,
            'note' => $note,
            'items' => $items,
            'steps' => $steps,
        ];
    }

    /**
     * @return array{name: string, qty: int, image: string, umkm: string}
     */
    private static function item(string $slug, int $qty): array
    {
        $product = Catalog::find($slug);

        return [
            'name' => $product['name'] ?? ucwords(str_replace('-', ' ', $slug)),
            'qty' => $qty,
            'image' => $product['image'] ?? 'images/products/kopi-arabika.jpg',
            'umkm' => $product['umkm'] ?? 'UMKM',
        ];
    }

    /**
     * @return array{label: string, detail: string, state: string}
     */
    private static function step(string $label, string $detail, string $state): array
    {
        return [
            'label' => $label,
            'detail' => $detail,
            'state' => $state,
        ];
    }
}
