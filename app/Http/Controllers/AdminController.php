<?php

namespace App\Http\Controllers;

use App\Support\Admin;
use App\Support\Catalog;
use App\Support\Desk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function loginForm(): View|RedirectResponse
    {
        if (Admin::user() !== null) {
            return redirect()->route('admin.home');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Isi email dulu.',
            'email.email' => 'Format email belum tepat.',
            'password.required' => 'Isi kata sandi dulu.',
        ]);

        if (! Admin::attempt($data['email'], $data['password'])) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi belum cocok.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('admin.home');
    }

    public function logout(Request $request): RedirectResponse
    {
        Admin::logout();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function home(): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        return view('admin.home', [
            'snapshot' => Desk::snapshot(),
            'orders' => array_slice(Desk::orders(), 0, 4),
            'lowStock' => Desk::lowStock(),
        ]);
    }

    public function orders(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $status = (string) $request->query('status', 'semua');

        if (! isset(Desk::FILTERS[$status])) {
            $status = 'semua';
        }

        return view('admin.orders', [
            'orders' => Desk::orders($status),
            'status' => $status,
            'filters' => Desk::FILTERS,
        ]);
    }

    public function showOrder(string $number): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $order = Desk::find($number);

        if ($order === null) {
            abort(404);
        }

        return view('admin.order', [
            'order' => $order,
            'targets' => Desk::targets($order['status']),
        ]);
    }

    public function updateOrder(Request $request, string $number): RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        if (Desk::find($number) === null) {
            abort(404);
        }

        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(Desk::STATUSES))],
        ], [
            'status.required' => 'Pilih status dulu.',
            'status.in' => 'Status itu tidak dikenal.',
        ]);

        if (! Desk::setStatus($number, $data['status'])) {
            return back()->withErrors([
                'status' => 'Status itu tidak bisa dipilih dari kondisi sekarang.',
            ]);
        }

        return redirect()
            ->route('admin.orders.show', $number)
            ->with('status', 'Status #'.$number.' diperbarui di dasbor.');
    }

    public function products(): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        return view('admin.products', [
            'products' => Desk::products(),
        ]);
    }

    public function updateProduct(Request $request, string $slug): RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $data = $request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:999'],
        ], [
            'stock.required' => 'Isi stok dulu.',
            'stock.integer' => 'Stok harus angka.',
            'stock.min' => 'Stok tidak boleh minus.',
            'stock.max' => 'Stok maksimal 999.',
        ]);

        if (! Desk::setStock($slug, (int) $data['stock'])) {
            abort(404);
        }

        return redirect()
            ->route('admin.products')
            ->with('status', 'Stok diperbarui dan langsung tampil di etalase.');
    }

    public function productCreate(): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        return view('admin.product-form', [
            'product' => null,
            'categories' => $this->sellableCategories(),
        ]);
    }

    public function productStore(Request $request): RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $product = Catalog::create($this->productData($request));

        return redirect()
            ->route('admin.products')
            ->with('status', 'Produk '.$product['name'].' ditambahkan dan langsung tampil di etalase.');
    }

    public function productEdit(string $slug): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $product = Catalog::find($slug);

        if ($product === null) {
            abort(404);
        }

        return view('admin.product-form', [
            'product' => $product,
            'categories' => $this->sellableCategories(),
        ]);
    }

    public function productUpdate(Request $request, string $slug): RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        if (Catalog::find($slug) === null) {
            abort(404);
        }

        Catalog::update($slug, $this->productData($request));

        return redirect()
            ->route('admin.products')
            ->with('status', 'Produk diperbarui dan langsung tampil di etalase.');
    }

    public function productDestroy(string $slug): RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        if (! Catalog::remove($slug)) {
            abort(404);
        }

        return redirect()
            ->route('admin.products')
            ->with('status', 'Produk dihapus dari dasbor dan etalase.');
    }

    public function customers(): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        return view('admin.customers', [
            'customers' => Desk::customers(),
        ]);
    }

    public function customerShow(string $email): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $customer = Desk::customer($email);

        if ($customer === null) {
            abort(404);
        }

        return view('admin.customer', [
            'customer' => $customer,
            'orders' => Desk::ordersFor($customer['email']),
        ]);
    }

    public function report(): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        return view('admin.report', [
            'report' => Desk::report(),
        ]);
    }

    public function search(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->guest()) {
            return $redirect;
        }

        $query = trim((string) $request->query('q', ''));

        return view('admin.search', [
            'result' => Desk::search(mb_substr($query, 0, 80)),
        ]);
    }

    /**
     * @return array<int, array{slug: string, label: string}>
     */
    private function sellableCategories(): array
    {
        return array_values(array_filter(
            Catalog::categories(),
            fn (array $category): bool => $category['slug'] !== 'semua',
        ));
    }

    /**
     * @return array{name: string, price: int, stock: int, category: string, umkm: string, city: string, description: string, image: string, featured: bool}
     */
    private function productData(Request $request): array
    {
        $categories = array_column($this->sellableCategories(), 'slug');

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80'],
            'price' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:999'],
            'category' => ['required', 'in:'.implode(',', $categories)],
            'umkm' => ['required', 'string', 'min:3', 'max:80'],
            'city' => ['required', 'string', 'min:3', 'max:80'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            'image' => ['required', 'in:'.implode(',', Catalog::IMAGES)],
        ], [
            'name.required' => 'Isi nama produk dulu.',
            'name.min' => 'Nama produk minimal 3 huruf.',
            'price.required' => 'Isi harga dulu.',
            'price.integer' => 'Harga harus angka.',
            'price.min' => 'Harga minimal Rp1.000.',
            'stock.required' => 'Isi stok dulu.',
            'stock.integer' => 'Stok harus angka.',
            'stock.min' => 'Stok tidak boleh minus.',
            'stock.max' => 'Stok maksimal 999.',
            'category.required' => 'Pilih kategori dulu.',
            'category.in' => 'Kategori itu tidak dikenal.',
            'umkm.required' => 'Isi nama UMKM dulu.',
            'city.required' => 'Isi kota asal dulu.',
            'description.required' => 'Isi deskripsi dulu.',
            'description.min' => 'Deskripsi minimal 10 huruf.',
            'image.required' => 'Pilih gambar dulu.',
            'image.in' => 'Gambar itu tidak tersedia.',
        ]);

        return array_merge($data, [
            'featured' => $request->boolean('featured'),
        ]);
    }

    private function guest(): ?RedirectResponse
    {
        if (Admin::user() !== null) {
            return null;
        }

        return redirect()->route('admin.login');
    }
}
