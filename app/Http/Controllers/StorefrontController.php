<?php

namespace App\Http\Controllers;

use App\Support\Account;
use App\Support\Cart;
use App\Support\Catalog;
use App\Support\Member;
use App\Support\Orders;
use App\Support\Quote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(Request $request): View
    {
        $category = $request->string('kategori')->toString() ?: 'semua';
        $query = $request->string('q')->toString();
        $known = array_column(Catalog::categories(), 'slug');

        if (! in_array($category, $known, true)) {
            $category = 'semua';
        }

        $showAll = $request->boolean('tampil');
        $browsingFeatured = $category === 'semua' && trim($query) === '' && ! $showAll;

        return view('home', [
            'categories' => Catalog::categories(),
            'category' => $category,
            'query' => $query,
            'showAll' => $showAll || ! $browsingFeatured,
            'products' => $browsingFeatured ? Catalog::featured() : Catalog::filter($category, $query),
        ]);
    }

    public function show(string $slug): View
    {
        $product = Catalog::find($slug);
        abort_if($product === null, 404);

        return view('product', [
            'product' => $product,
            'favorite' => Member::isFavorite($slug),
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'slug' => ['required', 'string'],
            'qty' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        abort_if(Catalog::find($data['slug']) === null, 404);

        Cart::add($data['slug'], (int) $data['qty']);

        return redirect()->route('cart');
    }

    public function cart(): View
    {
        $subtotal = Cart::subtotal();

        return view('cart', [
            'groups' => Cart::groups(),
            'count' => Cart::count(),
            'subtotal' => $subtotal,
            'discount' => Quote::discount($subtotal),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'slug' => ['required', 'string'],
            'qty' => ['required', 'integer', 'min:0', 'max:20'],
        ]);

        abort_if(Catalog::find($data['slug']) === null, 404);

        Cart::set($data['slug'], (int) $data['qty']);

        return redirect()->route('cart');
    }

    public function checkout(): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        if (Cart::count() === 0) {
            return redirect()->route('cart');
        }

        if (Member::address() === null) {
            return redirect()->route('address.edit', ['next' => 'checkout']);
        }

        $subtotal = Cart::subtotal();
        $payment = Member::payment();

        return view('checkout', [
            'groups' => Cart::groups(),
            'subtotal' => $subtotal,
            'discount' => Quote::discount($subtotal),
            'couriers' => Quote::COURIERS,
            'payments' => Quote::PAYMENTS,
            'quote' => Quote::total($subtotal, 'jne', $payment),
            'preferredPayment' => $payment,
            'address' => Member::address(),
        ]);
    }

    public function pay(Request $request): RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        if (Cart::count() === 0) {
            return redirect()->route('cart');
        }

        if (Member::address() === null) {
            return redirect()->route('address.edit', ['next' => 'checkout']);
        }

        $data = $request->validate([
            'courier' => ['required', 'in:jne,sicepat'],
            'payment' => ['required', 'in:qris,transfer,cod'],
        ]);

        $quote = Quote::total(Cart::subtotal(), $data['courier'], $data['payment']);
        $buyer = Account::user();

        session([
            'order' => [
                'number' => 'WD'.random_int(2000, 9999),
                'buyer' => $buyer['email'] ?? null,
                'items' => Cart::items(),
                'courier' => $data['courier'],
                'payment' => $data['payment'],
                'quote' => $quote,
                'status' => 'menunggu',
                'placed_at' => now()->timezone('Asia/Jakarta')->translatedFormat('j M Y, H:i'),
            ],
        ]);

        if ($data['payment'] === 'qris') {
            return redirect()->route('qris');
        }

        return $this->markPaid();
    }

    public function qris(): View|RedirectResponse
    {
        $order = session('order');

        if (! is_array($order) || ($order['status'] ?? null) !== 'menunggu' || ($order['payment'] ?? null) !== 'qris') {
            return redirect()->route('cart');
        }

        return view('qris', ['order' => $order]);
    }

    public function confirm(): RedirectResponse
    {
        $order = session('order');
        abort_unless(is_array($order), 404);

        return $this->markPaid();
    }

    public function success(): View|RedirectResponse
    {
        $order = session('order');

        if (! is_array($order) || ($order['status'] ?? null) === 'menunggu') {
            return redirect()->route('home');
        }

        return view('success', ['order' => $order]);
    }

    public function orders(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $status = $request->string('status')->toString() ?: 'semua';

        if (! array_key_exists($status, Orders::FILTERS)) {
            $status = 'semua';
        }

        $presented = Orders::present(Orders::list($status));

        return view('orders', [
            'filters' => Orders::FILTERS,
            'status' => $status,
            'featured' => $presented['featured'],
            'history' => $presented['history'],
        ]);
    }

    public function showOrder(string $number): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $order = Orders::find($number);
        abort_if($order === null, 404);

        return view('order', [
            'order' => $order,
        ]);
    }

    private function guest(): ?RedirectResponse
    {
        if (Account::user() !== null) {
            return null;
        }

        return redirect()->guest(route('login'));
    }

    private function markPaid(): RedirectResponse
    {
        $order = session('order');
        abort_unless(is_array($order), 404);

        $order['status'] = 'dikemas';
        $order['paid_at'] = now()->timezone('Asia/Jakarta')->translatedFormat('j M Y, H:i');
        session(['order' => $order]);
        Cart::clear();

        return redirect()->route('success');
    }
}
