<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class Desk
{
    public const LOW_STOCK = 20;

    public const STATUSES = [
        'baru' => 'Baru',
        'dikemas' => 'Dikemas',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
    ];

    public const FILTERS = [
        'semua' => 'Semua',
        'baru' => 'Baru',
        'dikemas' => 'Dikemas',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
    ];

    /**
     * Target stok. Kopi mengikuti contoh Figma 34/40.
     *
     * @var array<string, int>
     */
    private const PAR = [
        'kopi-arabika-250g' => 40,
        'madu-hutan-500ml' => 40,
        'teh-melati-100g' => 40,
        'keripik-tempe' => 60,
        'gula-aren-cetak' => 40,
        'sambal-roa-botol' => 40,
    ];

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function orders(?string $status = null): array
    {
        $orders = self::compiled();

        if ($status === null || $status === '' || $status === 'semua' || ! isset(self::FILTERS[$status])) {
            return $orders;
        }

        return array_values(array_filter(
            $orders,
            fn (array $order): bool => $order['status'] === $status,
        ));
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $number): ?array
    {
        foreach (self::compiled() as $order) {
            if ($order['number'] === $number) {
                return $order;
            }
        }

        return null;
    }

    public static function setStatus(string $number, string $status): bool
    {
        $order = self::find($number);

        if ($order === null || ! isset(self::targets($order['status'])[$status])) {
            return false;
        }

        $bag = session('desk_statuses', []);

        if (! is_array($bag)) {
            $bag = [];
        }

        $bag[$number] = $status;
        session(['desk_statuses' => $bag]);

        return true;
    }

    /**
     * @return array<string, string>
     */
    public static function targets(string $status): array
    {
        return match ($status) {
            'baru' => ['dikemas' => 'Tandai dikemas', 'batal' => 'Batalkan'],
            'dikemas' => ['dikirim' => 'Tandai dikirim', 'batal' => 'Batalkan'],
            'dikirim' => ['selesai' => 'Tandai selesai'],
            default => [],
        };
    }

    public static function attentionCount(): int
    {
        return count(array_filter(
            self::compiled(),
            fn (array $order): bool => in_array($order['status'], ['baru', 'dikemas'], true),
        ));
    }

    /**
     * @return array<string, mixed>
     */
    public static function snapshot(): array
    {
        $now = now('Asia/Jakarta');
        $previous = $now->copy()->subMonth();
        $monthKey = $now->format('Y-m');
        $previousKey = $previous->format('Y-m');
        $current = 0;
        $last = 0;
        $baru = 0;
        $dikemas = 0;

        foreach (self::compiled() as $order) {
            $key = substr((string) $order['at'], 0, 7);

            if ($order['paid'] && $key === $monthKey) {
                $current += $order['total'];
            }

            if ($order['paid'] && $key === $previousKey) {
                $last += $order['total'];
            }

            if ($order['status'] === 'baru') {
                $baru++;
            }

            if ($order['status'] === 'dikemas') {
                $dikemas++;
            }
        }

        $previousLabel = $previous->translatedFormat('F');
        $delta = self::delta($current, $last, $previousLabel);
        $low = self::lowStock();

        return [
            'month_label' => $now->translatedFormat('F Y'),
            'revenue_month' => $current,
            'revenue_previous' => $last,
            'previous_label' => $previousLabel,
            'delta_label' => $delta['label'],
            'delta_basis' => $delta['basis'],
            'attention' => $baru + $dikemas,
            'attention_caption' => $baru.' baru · '.$dikemas.' dikemas',
            'low_stock' => count($low),
            'low_caption' => self::lowCaption($low),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function products(): array
    {
        $overrides = session('desk_stock', []);

        if (! is_array($overrides)) {
            $overrides = [];
        }

        $labels = [];

        foreach (Catalog::categories() as $category) {
            $labels[$category['slug']] = $category['label'];
        }

        $rows = [];

        foreach (Catalog::products() as $index => $product) {
            $stock = array_key_exists($product['slug'], $overrides)
                ? (int) $overrides[$product['slug']]
                : (int) $product['stock'];
            $level = self::level($stock);

            $rows[] = [
                'slug' => $product['slug'],
                'name' => $product['name'],
                'sku' => 'WD-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'category' => $labels[$product['category']] ?? $product['category'],
                'price' => (int) $product['price'],
                'stock' => $stock,
                'par' => self::PAR[$product['slug']] ?? 40,
                'image' => $product['image'],
                'level' => $level['label'],
                'tone' => $level['tone'],
            ];
        }

        return $rows;
    }

    public static function setStock(string $slug, int $stock): bool
    {
        if (Catalog::find($slug) === null) {
            return false;
        }

        $stock = max(0, min(999, $stock));
        $bag = session('desk_stock', []);

        if (! is_array($bag)) {
            $bag = [];
        }

        $bag[$slug] = $stock;
        session(['desk_stock' => $bag]);
        Catalog::setStock($slug, $stock);

        return true;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function lowStock(): array
    {
        return array_values(array_filter(
            self::products(),
            fn (array $product): bool => $product['stock'] <= self::LOW_STOCK,
        ));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function customers(?string $query = null): array
    {
        $grouped = [];

        foreach (self::compiled() as $order) {
            $email = $order['email'];

            if (! isset($grouped[$email])) {
                $grouped[$email] = [
                    'name' => $order['name'],
                    'email' => $email,
                    'phone' => $order['phone'],
                    'phone_label' => self::phoneLabel($order['phone']),
                    'initials' => self::initials($order['name']),
                    'city' => $order['city'],
                    'area' => $order['area'],
                    'orders' => 0,
                    'spent' => 0,
                ];
            }

            $grouped[$email]['orders']++;

            if ($order['paid']) {
                $grouped[$email]['spent'] += $order['total'];
            }
        }

        $customers = array_values($grouped);
        usort($customers, fn (array $a, array $b): int => $b['spent'] <=> $a['spent']);

        $needle = mb_strtolower(trim((string) $query));

        if ($needle === '') {
            return $customers;
        }

        return array_values(array_filter($customers, function (array $customer) use ($needle): bool {
            $haystack = mb_strtolower(implode(' ', [
                $customer['name'],
                $customer['email'],
                $customer['phone'],
                $customer['phone_label'],
                $customer['city'],
                $customer['area'],
            ]));

            return str_contains($haystack, $needle);
        }));
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function customer(string $email): ?array
    {
        $email = strtolower(trim($email));

        foreach (self::customers() as $customer) {
            if (strtolower($customer['email']) === $email) {
                return $customer;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function ordersFor(string $email): array
    {
        $email = strtolower(trim($email));

        return array_values(array_filter(
            self::compiled(),
            fn (array $order): bool => strtolower($order['email']) === $email,
        ));
    }

    /**
     * @return array{orders: array<int, array<string, mixed>>, customers: array<int, array<string, mixed>>, query: string}
     */
    public static function search(string $query): array
    {
        $query = trim($query);
        $needle = mb_strtolower($query);

        if ($needle === '') {
            return ['orders' => [], 'customers' => [], 'query' => ''];
        }

        $orders = array_values(array_filter(self::compiled(), function (array $order) use ($needle): bool {
            $haystack = mb_strtolower(implode(' ', [
                $order['number'],
                $order['name'],
                $order['email'],
                $order['summary'],
                $order['phone'],
                $order['city'],
            ]));

            return str_contains($haystack, $needle);
        }));

        return [
            'orders' => $orders,
            'customers' => self::customers($query),
            'query' => $query,
        ];
    }

    /**
     * @return array{months: array<int, array<string, mixed>>, statuses: array<int, array<string, mixed>>, products: array<int, array<string, mixed>>, paid_total: int, order_count: int}
     */
    public static function report(): array
    {
        $orders = self::compiled();
        $now = now('Asia/Jakarta')->startOfMonth();
        $buckets = [];

        for ($i = 2; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $buckets[$month->format('Y-m')] = [
                'label' => $month->translatedFormat('F Y'),
                'total' => 0,
            ];
        }

        $statusCounts = array_fill_keys(array_keys(self::STATUSES), 0);
        $sold = [];
        $paidTotal = 0;

        foreach ($orders as $order) {
            $statusCounts[$order['status']] = ($statusCounts[$order['status']] ?? 0) + 1;

            if (! $order['paid']) {
                continue;
            }

            $paidTotal += $order['total'];
            $key = substr((string) $order['at'], 0, 7);

            if (! isset($buckets[$key])) {
                $buckets[$key] = [
                    'label' => Carbon::parse($order['at'])->locale('id')->translatedFormat('F Y'),
                    'total' => 0,
                ];
            }

            $buckets[$key]['total'] += $order['total'];

            foreach ($order['items'] as $item) {
                $slug = $item['slug'];

                if (! isset($sold[$slug])) {
                    $product = Catalog::find($slug);
                    $sold[$slug] = [
                        'name' => $item['name'],
                        'qty' => 0,
                        'revenue' => 0,
                        'price' => (int) ($product['price'] ?? 0),
                    ];
                }

                $sold[$slug]['qty'] += $item['qty'];
                $sold[$slug]['revenue'] += $item['qty'] * $sold[$slug]['price'];
            }
        }

        ksort($buckets);
        $months = array_values($buckets);
        $maxMonth = max(1, ...array_column($months, 'total'));

        foreach ($months as &$month) {
            $month['width'] = (int) round($month['total'] / $maxMonth * 100);
        }
        unset($month);

        $statuses = [];
        $maxStatus = max(1, ...array_values($statusCounts));

        foreach (self::STATUSES as $key => $label) {
            $count = $statusCounts[$key] ?? 0;
            $statuses[] = [
                'key' => $key,
                'label' => $label,
                'count' => $count,
                'width' => (int) round($count / $maxStatus * 100),
            ];
        }

        $products = array_values($sold);
        usort($products, fn (array $a, array $b): int => [$b['qty'], $b['revenue']] <=> [$a['qty'], $a['revenue']]);
        $maxQty = max(1, ...array_map(fn (array $product): int => $product['qty'], $products ?: [['qty' => 1]]));

        foreach ($products as &$product) {
            $product['width'] = (int) round($product['qty'] / $maxQty * 100);
        }
        unset($product);

        return [
            'months' => $months,
            'statuses' => $statuses,
            'products' => $products,
            'paid_total' => $paidTotal,
            'order_count' => count($orders),
        ];
    }

    /**
     * @return array{label: string, tone: string}
     */
    public static function pill(string $status): array
    {
        return match ($status) {
            'baru' => ['label' => 'Baru', 'tone' => 'warn'],
            'dikirim' => ['label' => 'Dikirim', 'tone' => 'info'],
            'selesai' => ['label' => 'Selesai', 'tone' => 'ok'],
            'batal' => ['label' => 'Batal', 'tone' => 'bad'],
            default => ['label' => 'Dikemas', 'tone' => 'info'],
        };
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function compiled(): array
    {
        $overrides = session('desk_statuses', []);

        if (! is_array($overrides)) {
            $overrides = [];
        }

        $rows = self::bases();
        $live = self::live();

        if ($live !== null) {
            $rows[] = $live;
        }

        foreach ($rows as &$row) {
            $status = $overrides[$row['number']] ?? $row['status'];

            if (! isset(self::STATUSES[$status])) {
                $status = $row['status'];
            }

            $row['status'] = $status;
            $row['paid'] = $row['payment'] !== '' && in_array($status, ['dikemas', 'dikirim', 'selesai'], true);

            if ($status !== 'baru' && $status !== 'batal' && $row['payment'] === '') {
                $row['note'] = 'Belum dibayar. Status ini hanya tersimpan di dasbor.';
            }
            $row['summary'] = self::summary($row['items']);
            $date = Carbon::parse($row['at'])->locale('id');
            $row['date_label'] = $date->translatedFormat('j M Y');
            $row['date_short'] = $date->translatedFormat('j M');
            $row['payment_label'] = Quote::PAYMENTS[$row['payment']]['label'] ?? 'Belum dibayar';
            $row['courier_label'] = Quote::COURIERS[$row['courier']]['label'] ?? 'Belum dipilih';
            $row['phone_label'] = self::phoneLabel($row['phone']);
        }
        unset($row);

        usort($rows, fn (array $a, array $b): int => [$b['at'], $b['number']] <=> [$a['at'], $a['number']]);

        return $rows;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function bases(): array
    {
        $budi = [
            'name' => 'Budi Santoso',
            'email' => Account::DEMO_EMAIL,
            'phone' => '081234567890',
            'city' => 'Sleman',
            'area' => 'Sleman, DI Yogyakarta',
        ];
        $placed = now('Asia/Jakarta')->subDays(2)->toDateString();

        return [
            self::raw(
                number: 'WD1048',
                status: 'baru',
                at: '2026-11-01',
                total: 48000,
                items: [self::item('kopi-arabika-250g', 1)],
                customer: $budi,
                resi: null,
                payment: '',
                courier: '',
                note: 'Pesanan baru, belum dibayar. Hanya tampil di dasbor.',
            ),
            self::raw(
                number: 'WD1049',
                status: 'dikirim',
                at: $placed,
                total: 239000,
                items: [
                    self::item('kopi-arabika-250g', 2),
                    self::item('madu-hutan-500ml', 1),
                    self::item('keripik-tempe', 3),
                ],
                customer: $budi,
                resi: 'JNE0123456789',
                payment: 'qris',
                courier: 'jne',
                note: null,
            ),
            self::raw(
                number: 'WD1046',
                status: 'selesai',
                at: '2026-11-08',
                total: 95000,
                items: [self::item('madu-hutan-500ml', 1)],
                customer: $budi,
                resi: 'JNE0098765432',
                payment: 'qris',
                courier: 'jne',
                note: null,
            ),
            self::raw(
                number: 'WD1043',
                status: 'batal',
                at: '2026-11-03',
                total: 70000,
                items: [self::item('sambal-roa-botol', 2)],
                customer: $budi,
                resi: null,
                payment: '',
                courier: 'jne',
                note: 'Dibatalkan pembeli sebelum dibayar.',
            ),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function live(): ?array
    {
        $live = session('order');

        if (! is_array($live) || ($live['status'] ?? null) === 'menunggu') {
            return null;
        }

        $number = (string) ($live['number'] ?? '');
        $known = array_column(self::bases(), 'number');

        if ($number === '' || in_array($number, $known, true)) {
            return null;
        }

        $email = is_string($live['buyer'] ?? null) ? strtolower($live['buyer']) : '';
        $account = $email !== '' ? Account::find($email) : null;
        $items = [];

        foreach ($live['items'] ?? [] as $item) {
            if (! is_array($item)) {
                continue;
            }

            $items[] = [
                'slug' => (string) ($item['slug'] ?? ''),
                'name' => (string) ($item['name'] ?? 'Produk'),
                'qty' => (int) ($item['qty'] ?? 1),
                'image' => (string) ($item['image'] ?? ''),
            ];
        }

        $isDemo = $email === Account::DEMO_EMAIL;

        return self::raw(
            number: $number,
            status: 'dikemas',
            at: now('Asia/Jakarta')->toDateString(),
            total: (int) ($live['quote']['total'] ?? 0),
            items: $items,
            customer: [
                'name' => $account['name'] ?? 'Pembeli',
                'email' => $account['email'] ?? ($email !== '' ? $email : 'pembeli@warung.digital'),
                'phone' => $account['phone'] ?? '',
                'city' => $isDemo ? 'Sleman' : '—',
                'area' => $isDemo ? 'Sleman, DI Yogyakarta' : '—',
            ],
            resi: null,
            payment: (string) ($live['payment'] ?? ''),
            courier: (string) ($live['courier'] ?? ''),
            note: 'Pesanan dari sesi etalase ini.',
        );
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @param  array{name: string, email: string, phone: string, city: string, area: string}  $customer
     * @return array<string, mixed>
     */
    private static function raw(
        string $number,
        string $status,
        string $at,
        int $total,
        array $items,
        array $customer,
        ?string $resi,
        string $payment,
        string $courier,
        ?string $note,
    ): array {
        return [
            'number' => $number,
            'status' => $status,
            'at' => $at,
            'total' => $total,
            'items' => $items,
            'name' => $customer['name'],
            'email' => $customer['email'],
            'phone' => $customer['phone'],
            'city' => $customer['city'],
            'area' => $customer['area'],
            'resi' => $resi,
            'payment' => $payment,
            'courier' => $courier,
            'note' => $note,
        ];
    }

    /**
     * @return array{slug: string, name: string, qty: int, image: string}
     */
    private static function item(string $slug, int $qty): array
    {
        $product = Catalog::find($slug);

        return [
            'slug' => $slug,
            'name' => $product['name'] ?? ucwords(str_replace('-', ' ', $slug)),
            'qty' => $qty,
            'image' => $product['image'] ?? 'images/products/kopi-arabika.jpg',
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    private static function summary(array $items): string
    {
        return implode(', ', array_map(
            fn (array $item): string => $item['name'].' ×'.$item['qty'],
            $items,
        ));
    }

    /**
     * @return array{label: string, tone: string}
     */
    private static function level(int $stock): array
    {
        if ($stock <= 0) {
            return ['label' => 'Habis', 'tone' => 'bad'];
        }

        if ($stock <= self::LOW_STOCK) {
            return ['label' => 'Menipis', 'tone' => 'warn'];
        }

        return ['label' => 'Aman', 'tone' => 'ok'];
    }

    /**
     * @param  array<int, array<string, mixed>>  $low
     */
    private static function lowCaption(array $low): string
    {
        if ($low === []) {
            return 'Semua produk di atas '.self::LOW_STOCK.' pcs';
        }

        if (count($low) === 1) {
            return $low[0]['name'].' · '.$low[0]['stock'].' pcs';
        }

        return count($low).' produk, '.self::LOW_STOCK.' pcs atau kurang';
    }

    /**
     * @return array{label: string, basis: string}
     */
    private static function delta(int $current, int $last, string $previousLabel): array
    {
        if ($last === 0) {
            return [
                'label' => $current === 0 ? 'Belum ada pesanan lunas' : 'Belum ada pembanding bulan lalu',
                'basis' => 'Dihitung dari pesanan lunas',
            ];
        }

        $percent = (int) round((($current - $last) / $last) * 100);

        if ($percent === 0) {
            return [
                'label' => 'Sama dengan '.$previousLabel,
                'basis' => 'Pesanan lunas dibanding '.$previousLabel,
            ];
        }

        $arrow = $percent > 0 ? '▲' : '▼';

        return [
            'label' => $arrow.' '.number_format(abs($percent), 0, ',', '.').'% dari '.$previousLabel,
            'basis' => 'Pesanan lunas dibanding '.$previousLabel,
        ];
    }

    private static function phoneLabel(string $digits): string
    {
        if (strlen($digits) === 12) {
            return substr($digits, 0, 4).'-'.substr($digits, 4, 4).'-'.substr($digits, 8);
        }

        return $digits !== '' ? $digits : '—';
    }

    private static function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $letters = '';

        foreach (array_slice(array_filter($parts), 0, 2) as $part) {
            $letters .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $letters !== '' ? $letters : 'WD';
    }
}
