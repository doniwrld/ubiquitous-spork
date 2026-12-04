<?php

namespace App\Support;

use Illuminate\Support\Facades\Hash;

class Admin
{
    public const EMAIL = 'rina.pratama@email.com';

    public const PASSWORD = 'warung123';

    public const NAME = 'Rina Pratama';

    public const SHOP = 'Toko Utama';

    /**
     * @return array{name: string, first_name: string, email: string, shop: string, initials: string}|null
     */
    public static function user(): ?array
    {
        if (session('admin_email') !== self::EMAIL) {
            return null;
        }

        return [
            'name' => self::NAME,
            'first_name' => 'Rina',
            'email' => self::EMAIL,
            'shop' => self::SHOP,
            'initials' => 'RP',
        ];
    }

    public static function attempt(string $email, string $password): bool
    {
        $email = strtolower(trim($email));

        if ($email !== self::EMAIL || ! Hash::check($password, self::passwordHash())) {
            return false;
        }

        session(['admin_email' => self::EMAIL]);

        return true;
    }

    public static function logout(): void
    {
        session()->forget('admin_email');
    }

    private static function passwordHash(): string
    {
        $hash = session('admin_password_hash');

        if (! is_string($hash) || ! Hash::check(self::PASSWORD, $hash)) {
            $hash = Hash::make(self::PASSWORD);
            session(['admin_password_hash' => $hash]);
        }

        return $hash;
    }
}
