<?php

namespace App\Support;

use Illuminate\Support\Facades\Hash;

class Account
{
    public const DEMO_EMAIL = 'budi.santoso@email.com';

    public const DEMO_PASSWORD = 'warung123';

    /**
     * @return array{name: string, email: string, phone: string, password: string}|null
     */
    public static function find(string $email): ?array
    {
        $email = self::normalizeEmail($email);
        $accounts = self::accounts();

        return $accounts[$email] ?? null;
    }

    /**
     * @return array{name: string, first_name: string, email: string, phone: string, phone_label: string, initials: string}|null
     */
    public static function user(): ?array
    {
        $email = session('user_email');

        if (! is_string($email)) {
            return null;
        }

        $account = self::find($email);

        if ($account === null) {
            session()->forget('user_email');

            return null;
        }

        return self::present($account);
    }

    public static function attempt(string $email, string $password): bool
    {
        $account = self::find($email);

        if ($account === null || ! Hash::check($password, $account['password'])) {
            return false;
        }

        session(['user_email' => $account['email']]);

        return true;
    }

    public static function register(string $name, string $email, string $phone, string $password): void
    {
        $email = self::normalizeEmail($email);
        $accounts = self::accounts();
        $accounts[$email] = [
            'name' => trim($name),
            'email' => $email,
            'phone' => $phone,
            'password' => Hash::make($password),
        ];

        session([
            'accounts' => $accounts,
            'user_email' => $email,
        ]);
    }

    public static function updatePassword(string $email, string $password): void
    {
        $email = self::normalizeEmail($email);
        $accounts = self::accounts();

        if (! isset($accounts[$email])) {
            return;
        }

        $accounts[$email]['password'] = Hash::make($password);
        session(['accounts' => $accounts]);
    }

    public static function logout(): void
    {
        session()->forget('user_email');
    }

    /**
     * @return array<string, array{name: string, email: string, phone: string, password: string}>
     */
    private static function accounts(): array
    {
        $accounts = session('accounts', []);

        if (! is_array($accounts)) {
            $accounts = [];
        }

        if (! isset($accounts[self::DEMO_EMAIL])) {
            $accounts[self::DEMO_EMAIL] = [
                'name' => 'Budi Santoso',
                'email' => self::DEMO_EMAIL,
                'phone' => '081234567890',
                'password' => Hash::make(self::DEMO_PASSWORD),
            ];
            session(['accounts' => $accounts]);
        }

        return $accounts;
    }

    /**
     * @param  array{name: string, email: string, phone: string, password: string}  $account
     * @return array{name: string, first_name: string, email: string, phone: string, phone_label: string, initials: string}
     */
    private static function present(array $account): array
    {
        $name = $account['name'];

        return [
            'name' => $name,
            'first_name' => explode(' ', $name)[0],
            'email' => $account['email'],
            'phone' => $account['phone'],
            'phone_label' => self::phoneLabel($account['phone']),
            'initials' => self::initials($name),
        ];
    }

    private static function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    private static function phoneLabel(string $digits): string
    {
        if (strlen($digits) === 12) {
            return substr($digits, 0, 4).'-'.substr($digits, 4, 4).'-'.substr($digits, 8);
        }

        return $digits;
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
