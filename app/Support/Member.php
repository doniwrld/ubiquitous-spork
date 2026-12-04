<?php

namespace App\Support;

class Member
{
    /**
     * @return array{label: string, recipient: string, phone: string, phone_label: string, line: string, area: string, postal: string, summary: string, short: string}|null
     */
    public static function address(): ?array
    {
        $bag = self::bag();

        if (array_key_exists('address', $bag)) {
            return is_array($bag['address']) ? $bag['address'] : null;
        }

        $user = Account::user();

        if ($user === null || $user['email'] !== Account::DEMO_EMAIL) {
            return null;
        }

        return [
            'label' => 'Rumah',
            'recipient' => $user['name'],
            'phone' => $user['phone'],
            'phone_label' => $user['phone_label'],
            'line' => 'Jl. Kaliurang Km 5 No. 12',
            'area' => 'Sleman, DI Yogyakarta',
            'postal' => '55281',
            'summary' => 'Jl. Kaliurang Km 5 No. 12, Sleman, DI Yogyakarta 55281',
            'short' => 'Jl. Kaliurang Km 5, Sleman',
        ];
    }

    public static function saveAddress(string $label, string $recipient, string $phone, string $line, string $area, string $postal): void
    {
        $bag = self::bag();
        $bag['address'] = [
            'label' => $label,
            'recipient' => $recipient,
            'phone' => $phone,
            'phone_label' => self::phoneLabel($phone),
            'line' => $line,
            'area' => $area,
            'postal' => $postal,
            'summary' => $line.', '.$area.' '.$postal,
            'short' => $line.', '.$area,
        ];
        self::put($bag);
    }

    public static function payment(): string
    {
        $method = self::bag()['payment'] ?? 'qris';

        return isset(Quote::PAYMENTS[$method]) ? $method : 'qris';
    }

    public static function savePayment(string $method): void
    {
        $bag = self::bag();
        $bag['payment'] = $method;
        self::put($bag);
    }

    /**
     * @return array<int, string>
     */
    public static function favoriteSlugs(): array
    {
        $bag = self::bag();

        if (isset($bag['favorites']) && is_array($bag['favorites'])) {
            return array_values($bag['favorites']);
        }

        $user = Account::user();

        if ($user !== null && $user['email'] === Account::DEMO_EMAIL) {
            return ['kopi-arabika-250g', 'madu-hutan-500ml'];
        }

        return [];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function favorites(): array
    {
        $items = [];

        foreach (self::favoriteSlugs() as $slug) {
            $product = Catalog::find($slug);

            if ($product !== null) {
                $items[] = $product;
            }
        }

        return $items;
    }

    public static function isFavorite(string $slug): bool
    {
        return in_array($slug, self::favoriteSlugs(), true);
    }

    public static function toggle(string $slug): void
    {
        $slugs = self::favoriteSlugs();

        if (in_array($slug, $slugs, true)) {
            $slugs = array_values(array_filter($slugs, fn (string $item): bool => $item !== $slug));
        } else {
            $slugs[] = $slug;
        }

        $bag = self::bag();
        $bag['favorites'] = $slugs;
        self::put($bag);
    }

    /**
     * @return array<int, array{code: string, amount: int, minimum: int, until: string, active: bool, auto: bool}>
     */
    public static function vouchers(): array
    {
        $vouchers = [
            [
                'code' => 'WARUNGHEMAT',
                'amount' => 10000,
                'minimum' => 100000,
                'until' => '31 Des 2026',
                'active' => true,
                'auto' => true,
            ],
        ];

        $user = Account::user();

        if ($user !== null && $user['email'] === Account::DEMO_EMAIL) {
            $vouchers[] = [
                'code' => 'MERAPI11',
                'amount' => 11000,
                'minimum' => 50000,
                'until' => '11 Nov 2026',
                'active' => false,
                'auto' => false,
            ];
        }

        return $vouchers;
    }

    public static function activeVoucherCount(): int
    {
        return count(array_filter(self::vouchers(), fn (array $voucher): bool => $voucher['active']));
    }

    /**
     * @return array<int, array{id: string, title: string, body: string, time: string, href: string, read: bool}>
     */
    public static function notices(): array
    {
        $read = self::bag()['notices_read'] ?? [];
        $notices = [];

        foreach (self::noticeTemplates() as $notice) {
            $notice['read'] = in_array($notice['id'], $read, true);
            $notices[] = $notice;
        }

        return $notices;
    }

    public static function unreadCount(): int
    {
        return count(array_filter(self::notices(), fn (array $notice): bool => ! $notice['read']));
    }

    public static function markNoticesRead(): void
    {
        $bag = self::bag();
        $bag['notices_read'] = array_column(self::noticeTemplates(), 'id');
        self::put($bag);
    }

    /**
     * @return array<string, mixed>
     */
    private static function bag(): array
    {
        $user = Account::user();

        if ($user === null) {
            return [];
        }

        $all = session('member', []);
        $bag = $all[$user['email']] ?? [];

        return is_array($bag) ? $bag : [];
    }

    /**
     * @param  array<string, mixed>  $bag
     */
    private static function put(array $bag): void
    {
        $user = Account::user();

        if ($user === null) {
            return;
        }

        $all = session('member', []);
        $all[$user['email']] = $bag;
        session(['member' => $all]);
    }

    /**
     * @return array<int, array{id: string, title: string, body: string, time: string, href: string}>
     */
    private static function noticeTemplates(): array
    {
        $user = Account::user();

        if ($user === null || $user['email'] !== Account::DEMO_EMAIL) {
            return [];
        }

        return [
            [
                'id' => 'ship-1049',
                'title' => 'Paket dalam pengiriman',
                'body' => 'Pesanan #WD1049 sudah sampai Hub Sleman. Estimasi tiba dua hari lagi.',
                'time' => 'Kemarin',
                'href' => route('orders.show', 'WD1049'),
            ],
            [
                'id' => 'done-1046',
                'title' => 'Pesanan selesai',
                'body' => 'Madu Hutan di pesanan #WD1046 sudah diterima.',
                'time' => '8 Nov 2026',
                'href' => route('orders.show', 'WD1046'),
            ],
            [
                'id' => 'voucher-hemat',
                'title' => 'Voucher masih berlaku',
                'body' => 'WARUNGHEMAT memotong Rp10.000 untuk belanja minimal Rp100.000, sampai 31 Des 2026.',
                'time' => 'Promo',
                'href' => route('vouchers'),
            ],
        ];
    }

    private static function phoneLabel(string $digits): string
    {
        if (strlen($digits) === 12) {
            return substr($digits, 0, 4).'-'.substr($digits, 4, 4).'-'.substr($digits, 8);
        }

        return $digits;
    }
}
