<?php

use App\Support\Account;
use App\Support\Admin;
use App\Support\Catalog;
use App\Support\Desk;

test('tamu dan pembeli tidak masuk dasbor', function () {
    $this->get(route('admin.home'))->assertRedirect(route('admin.login'));

    $this->post(route('admin.login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => Account::DEMO_PASSWORD,
    ])->assertSessionHasErrors('email');

    $this->post(route('login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => Account::DEMO_PASSWORD,
    ]);

    $this->get(route('admin.orders'))->assertRedirect(route('admin.login'));
    $this->get(route('orders'))
        ->assertOk()
        ->assertSee('WD1049')
        ->assertDontSee('WD1048');
});

test('rina melihat ringkasan dari pesanan dan stok sungguhan', function () {
    $snapshot = Desk::snapshot();

    $this->post(route('admin.login.store'), [
        'email' => Admin::EMAIL,
        'password' => Admin::PASSWORD,
    ])->assertRedirect(route('admin.home'));

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Halo, Rina')
        ->assertSee('Masuk');

    $this->get(route('admin.home'))
        ->assertOk()
        ->assertSee('Ringkasan')
        ->assertSee('Performa toko hari ini')
        ->assertSee('Admin: '.Admin::NAME)
        ->assertSee('Toko Utama')
        ->assertSee(Catalog::rupiah($snapshot['revenue_month']))
        ->assertSee($snapshot['delta_label'])
        ->assertSee($snapshot['attention_caption'])
        ->assertSee('Madu Hutan 500ml')
        ->assertSee('1 perlu tindakan')
        ->assertDontSee('▲ 0%');

    $this->get(route('admin.orders'))
        ->assertOk()
        ->assertSee('WD1048')
        ->assertSee('Baru')
        ->assertSee('Kopi Arabika 250g ×1')
        ->assertSee(Catalog::rupiah(48000))
        ->assertSee('WD1049')
        ->assertSee('WD1046')
        ->assertSee('WD1043');

    $this->get(route('admin.orders', ['status' => 'baru']))
        ->assertOk()
        ->assertSee('WD1048')
        ->assertDontSee('WD1049');

    $this->get(route('admin.products'))
        ->assertOk()
        ->assertSee('WD-001')
        ->assertSee('34 / 40')
        ->assertSee('Menipis')
        ->assertSee('Kopi Arabika 250g');

    $this->get(route('admin.customers'))
        ->assertOk()
        ->assertSee('Budi Santoso')
        ->assertSee('budi.santoso@email.com')
        ->assertSee('0812-3456-7890')
        ->assertSee('Sleman')
        ->assertSee('4 pesanan')
        ->assertSee(Catalog::rupiah(334000));

    $report = Desk::report();

    $this->get(route('admin.report'))
        ->assertOk()
        ->assertSee('Keripik Tempe')
        ->assertSee($report['months'][0]['label'])
        ->assertSee(Catalog::rupiah($report['paid_total']));
});

test('pencarian admin menemukan pesanan dan pelanggan', function () {
    $this->post(route('admin.login.store'), [
        'email' => Admin::EMAIL,
        'password' => Admin::PASSWORD,
    ]);

    $this->get(route('admin.search', ['q' => 'WD1048']))
        ->assertOk()
        ->assertSee('WD1048')
        ->assertSee('Kopi Arabika 250g ×1');

    $this->get(route('admin.search', ['q' => 'budi']))
        ->assertOk()
        ->assertSee('budi.santoso@email.com')
        ->assertSee('WD1049');

    $this->get(route('admin.search', ['q' => 'tidak-ada-pelanggan']))
        ->assertOk()
        ->assertSee('Tidak ada pesanan atau pelanggan');
});

test('status dan stok dasbor langsung tampil di etalase', function () {
    $this->post(route('admin.login.store'), [
        'email' => Admin::EMAIL,
        'password' => Admin::PASSWORD,
    ]);

    $this->post(route('admin.orders.update', 'WD1048'), ['status' => 'dikemas'])
        ->assertRedirect(route('admin.orders.show', 'WD1048'));

    $this->get(route('admin.orders.show', 'WD1048'))
        ->assertOk()
        ->assertSee('>Dikemas<', false)
        ->assertSee('Belum dibayar')
        ->assertDontSee('>Baru<', false);

    $this->get(route('admin.customers'))
        ->assertSee(Catalog::rupiah(334000));

    $this->post(route('admin.orders.update', 'WD1048'), ['status' => 'baru'])
        ->assertSessionHasErrors('status');

    $this->post(route('admin.products.update', 'madu-hutan-500ml'), ['stock' => 30])
        ->assertRedirect(route('admin.products'));

    $this->get(route('admin.products'))
        ->assertOk()
        ->assertSee('30 / 40');

    $this->get(route('products.show', 'madu-hutan-500ml'))
        ->assertOk()
        ->assertSee('Stok 30')
        ->assertDontSee('Stok 18');

    $this->post(route('login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => Account::DEMO_PASSWORD,
    ]);

    $this->get(route('orders'))
        ->assertOk()
        ->assertDontSee('WD1048');

    $this->post(route('admin.logout'))
        ->assertRedirect(route('admin.login'));

    $this->get(route('admin.home'))->assertRedirect(route('admin.login'));
    $this->get(route('orders'))->assertOk();
});

test('tamu tidak bisa membuka form tambah atau ubah produk', function () {
    $this->get(route('admin.products.create'))->assertRedirect(route('admin.login'));
    $this->get(route('admin.products.edit', 'kopi-arabika-250g'))->assertRedirect(route('admin.login'));

    $this->post(route('admin.products.store'), [])->assertRedirect(route('admin.login'));
    $this->put(route('admin.products.save', 'kopi-arabika-250g'), [])->assertRedirect(route('admin.login'));
    $this->delete(route('admin.products.destroy', 'kopi-arabika-250g'))->assertRedirect(route('admin.login'));
});

test('admin menambah produk dan langsung tampil di etalase', function () {
    $this->post(route('admin.login.store'), [
        'email' => Admin::EMAIL,
        'password' => Admin::PASSWORD,
    ]);

    $this->get(route('admin.products.create'))
        ->assertOk()
        ->assertSee('Tambah produk');

    $this->post(route('admin.products.store'), [
        'name' => 'Kopi Robusta 250g',
        'price' => 35000,
        'stock' => 25,
        'category' => 'minuman',
        'umkm' => 'UMKM Kopi Sleman',
        'city' => 'Sleman, DI Yogyakarta',
        'description' => 'Kopi robusta dengan rasa pahit mantap untuk tubruk pagi hari.',
        'image' => 'images/products/kopi-arabika.jpg',
        'featured' => '1',
    ])->assertRedirect(route('admin.products'));

    $this->get(route('admin.products'))
        ->assertOk()
        ->assertSee('Kopi Robusta 250g')
        ->assertSee('25 / 40');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Kopi Robusta 250g');

    $this->get(route('products.show', 'kopi-robusta-250g'))
        ->assertOk()
        ->assertSee('Kopi Robusta 250g')
        ->assertSee('Stok 25');
});

test('validasi tambah produk menolak input yang salah', function () {
    $this->post(route('admin.login.store'), [
        'email' => Admin::EMAIL,
        'password' => Admin::PASSWORD,
    ]);

    $this->from(route('admin.products.create'))
        ->post(route('admin.products.store'), [
            'name' => 'AB',
            'price' => 500,
            'stock' => -1,
            'category' => 'semua',
            'umkm' => 'AB',
            'city' => 'AB',
            'description' => 'pendek',
            'image' => 'images/tidak-ada.jpg',
        ])
        ->assertRedirect(route('admin.products.create'))
        ->assertSessionHasErrors(['name', 'price', 'stock', 'category', 'umkm', 'city', 'description', 'image']);
});

test('admin mengubah lalu menghapus produk', function () {
    $this->post(route('admin.login.store'), [
        'email' => Admin::EMAIL,
        'password' => Admin::PASSWORD,
    ]);

    $this->post(route('admin.products.store'), [
        'name' => 'Teh Hijau 100g',
        'price' => 20000,
        'stock' => 10,
        'category' => 'minuman',
        'umkm' => 'UMKM Kebun Imogiri',
        'city' => 'Bantul, DI Yogyakarta',
        'description' => 'Teh hijau segar dari kebun Imogiri untuk diseduh setiap sore.',
        'image' => 'images/products/teh-melati.jpg',
    ]);

    $this->get(route('admin.products.edit', 'teh-hijau-100g'))
        ->assertOk()
        ->assertSee('Ubah produk')
        ->assertSee('Teh Hijau 100g');

    $this->put(route('admin.products.save', 'teh-hijau-100g'), [
        'name' => 'Teh Hijau 100g',
        'price' => 23000,
        'stock' => 12,
        'category' => 'minuman',
        'umkm' => 'UMKM Kebun Imogiri',
        'city' => 'Bantul, DI Yogyakarta',
        'description' => 'Teh hijau segar dari kebun Imogiri untuk diseduh setiap sore.',
        'image' => 'images/products/teh-melati.jpg',
        'featured' => '1',
    ])->assertRedirect(route('admin.products'));

    $this->get(route('products.show', 'teh-hijau-100g'))
        ->assertOk()
        ->assertSee(Catalog::rupiah(23000))
        ->assertSee('Stok 12');

    $this->get(route('home'))->assertSee('Teh Hijau 100g');

    $this->delete(route('admin.products.destroy', 'teh-hijau-100g'))
        ->assertRedirect(route('admin.products'));

    $this->get(route('admin.products'))
        ->assertOk()
        ->assertDontSee('Teh Hijau 100g');

    $this->get(route('home'))->assertDontSee('Teh Hijau 100g');
    $this->get(route('products.show', 'teh-hijau-100g'))->assertNotFound();
});

test('admin melihat detail pelanggan budi', function () {
    $this->get(route('admin.customers.show', ['email' => Account::DEMO_EMAIL]))
        ->assertRedirect(route('admin.login'));

    $this->post(route('admin.login.store'), [
        'email' => Admin::EMAIL,
        'password' => Admin::PASSWORD,
    ]);

    $this->get(route('admin.customers'))
        ->assertOk()
        ->assertSee(route('admin.customers.show', ['email' => Account::DEMO_EMAIL]), false);

    $this->get(route('admin.customers.show', ['email' => Account::DEMO_EMAIL]))
        ->assertOk()
        ->assertSee('Budi Santoso')
        ->assertSee('budi.santoso@email.com')
        ->assertSee('4 pesanan')
        ->assertSee('WD1048')
        ->assertSee('WD1049')
        ->assertSee(Catalog::rupiah(334000));

    $this->get(route('admin.customers.show', ['email' => 'tidak@ada.email']))
        ->assertNotFound();
});
