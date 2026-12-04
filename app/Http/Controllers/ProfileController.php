<?php

namespace App\Http\Controllers;

use App\Support\Account;
use App\Support\Catalog;
use App\Support\Member;
use App\Support\Orders;
use App\Support\Quote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $address = Member::address();
        $unread = Member::unreadCount();
        $favoriteCount = count(Member::favoriteSlugs());

        return view('profile', [
            'user' => Account::user(),
            'orderCount' => Orders::count(),
            'reviewCount' => 0,
            'voucherCount' => Member::activeVoucherCount(),
            'menu' => [
                [
                    'href' => route('address.edit'),
                    'label' => 'Alamat Saya',
                    'hint' => $address['short'] ?? 'Belum diisi',
                ],
                [
                    'href' => route('payments.edit'),
                    'label' => 'Metode Pembayaran',
                    'hint' => Quote::PAYMENTS[Member::payment()]['label'],
                ],
                [
                    'href' => route('vouchers'),
                    'label' => 'Voucher Saya',
                    'hint' => 'WARUNGHEMAT',
                ],
                [
                    'href' => route('favorites'),
                    'label' => 'Produk Favorit',
                    'hint' => $favoriteCount === 0 ? 'Belum ada' : $favoriteCount.' produk',
                ],
                [
                    'href' => route('notifications'),
                    'label' => 'Notifikasi',
                    'hint' => $unread === 0 ? 'Tidak ada yang baru' : $unread.' belum dibaca',
                ],
            ],
        ]);
    }

    public function address(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        return view('address', [
            'address' => Member::address(),
            'user' => Account::user(),
            'next' => $request->string('next')->toString() === 'checkout' ? 'checkout' : null,
        ]);
    }

    public function updateAddress(Request $request): RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $request->merge([
            'phone' => preg_replace('/\D+/', '', (string) $request->input('phone')) ?? '',
        ]);

        $data = $request->validate([
            'label' => ['required', 'in:Rumah,Kantor,Kos'],
            'recipient' => ['required', 'string', 'min:3', 'max:60'],
            'phone' => ['required', 'regex:/^08\d{8,12}$/'],
            'line' => ['required', 'string', 'min:8', 'max:120'],
            'area' => ['required', 'string', 'min:3', 'max:80'],
            'postal' => ['required', 'digits:5'],
            'next' => ['nullable', 'in:checkout'],
        ], [
            'recipient.required' => 'Isi nama penerima dulu.',
            'recipient.min' => 'Nama penerima minimal 3 karakter.',
            'phone.required' => 'Isi nomor WhatsApp dulu.',
            'phone.regex' => 'Nomor diawali 08, 10–14 digit.',
            'line.required' => 'Isi alamat lengkap dulu.',
            'line.min' => 'Alamat masih terlalu singkat.',
            'area.required' => 'Isi kecamatan atau kota dulu.',
            'postal.required' => 'Isi kode pos dulu.',
            'postal.digits' => 'Kode pos harus 5 digit.',
        ]);

        Member::saveAddress($data['label'], $data['recipient'], $data['phone'], $data['line'], $data['area'], $data['postal']);

        $redirect = ($data['next'] ?? null) === 'checkout'
            ? redirect()->route('checkout')
            : redirect()->route('address.edit');

        return $redirect->with('status', 'Alamat tersimpan.');
    }

    public function payments(): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        return view('payments', [
            'methods' => Quote::PAYMENTS,
            'selected' => Member::payment(),
        ]);
    }

    public function updatePayment(Request $request): RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $data = $request->validate([
            'payment' => ['required', 'in:qris,transfer,cod'],
        ], [
            'payment.required' => 'Pilih metode pembayaran dulu.',
        ]);

        Member::savePayment($data['payment']);

        return redirect()->route('payments.edit')->with('status', 'Metode pembayaran tersimpan.');
    }

    public function vouchers(): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        return view('vouchers', [
            'vouchers' => Member::vouchers(),
        ]);
    }

    public function favorites(): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        return view('favorites', [
            'products' => Member::favorites(),
        ]);
    }

    public function toggleFavorite(Request $request): RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $data = $request->validate([
            'slug' => ['required', 'string'],
        ]);

        abort_if(Catalog::find($data['slug']) === null, 404);

        Member::toggle($data['slug']);

        return back();
    }

    public function notifications(): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $notices = Member::notices();
        Member::markNoticesRead();

        return view('notifications', [
            'notices' => $notices,
        ]);
    }

    public function reviews(): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        return view('reviews');
    }

    private function guest(): ?RedirectResponse
    {
        if (Account::user() !== null) {
            return null;
        }

        return redirect()->guest(route('login'));
    }
}
