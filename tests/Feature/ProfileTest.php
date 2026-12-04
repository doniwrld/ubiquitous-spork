<?php

use App\Support\Account;

test('tamu diarahkan ke masuk sebelum membuka profil', function () {
    $this->get(route('profile'))->assertRedirect(route('login'));
    $this->get(route('address.edit'))->assertRedirect(route('login'));
    $this->post(route('favorites.toggle'), ['slug' => 'kopi-arabika-250g'])->assertRedirect(route('login'));
});

test('menu profil budi mengarah ke alamat voucher favorit dan notifikasi', function () {
    $this->post(route('login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => Account::DEMO_PASSWORD,
    ]);

    $this->get(route('profile'))
        ->assertOk()
        ->assertSee('Alamat Saya')
        ->assertSee('Jl. Kaliurang Km 5, Sleman')
        ->assertSee('Metode Pembayaran')
        ->assertSee('WARUNGHEMAT')
        ->assertSee('2 produk')
        ->assertSee('3 belum dibaca')
        ->assertDontSee('Menyusul');

    $this->get(route('home'))->assertSee('3 belum dibaca');

    $this->get(route('notifications'))
        ->assertOk()
        ->assertSee('Paket dalam pengiriman')
        ->assertSee('WD1049')
        ->assertSee('WARUNGHEMAT');

    $this->get(route('home'))->assertDontSee('belum dibaca');
});

test('budi bisa mengubah alamat dan pilihan bayar lalu melihatnya di checkout', function () {
    $this->post(route('login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => Account::DEMO_PASSWORD,
    ]);

    $this->post(route('cart.store'), [
        'slug' => 'kopi-arabika-250g',
        'qty' => 1,
    ]);

    $this->post(route('address.update'), [
        'label' => 'Kantor',
        'recipient' => 'Budi Santoso',
        'phone' => '0812-9999-8888',
        'line' => 'Jl. Affandi No. 9',
        'area' => 'Depok, Sleman',
        'postal' => '55281',
        'next' => 'checkout',
    ])->assertRedirect(route('checkout'));

    $this->post(route('payments.update'), [
        'payment' => 'cod',
    ])->assertRedirect(route('payments.edit'));

    $html = $this->get(route('checkout'))->assertOk()->assertSee('Jl. Affandi No. 9')->getContent();

    expect($html)->toMatch('/name="payment" value="cod"[^>]*checked/');
});

test('favorit budi bisa dihapus dari daftar dan dari halaman produk', function () {
    $this->post(route('login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => Account::DEMO_PASSWORD,
    ]);

    $this->get(route('favorites'))
        ->assertOk()
        ->assertSee('Kopi Arabika 250g')
        ->assertSee('Madu Hutan 500ml');

    $this->get(route('products.show', 'madu-hutan-500ml'))->assertSee('Hapus dari favorit');

    $this->post(route('favorites.toggle'), ['slug' => 'kopi-arabika-250g']);

    $this->get(route('favorites'))
        ->assertOk()
        ->assertDontSee('Kopi Arabika 250g')
        ->assertSee('Madu Hutan 500ml');

    $this->get(route('products.show', 'kopi-arabika-250g'))->assertSee('Simpan ke favorit');
});

test('akun baru punya voucher toko tanpa riwayat budi', function () {
    $this->post(route('register.store'), [
        'name' => 'Sari Wulandari',
        'email' => 'sari.profil@email.com',
        'phone' => '081298760000',
        'password' => 'rahasia123',
        'terms' => '1',
    ]);

    $this->get(route('vouchers'))
        ->assertOk()
        ->assertSee('WARUNGHEMAT')
        ->assertDontSee('MERAPI11');

    $this->get(route('favorites'))->assertSee('Belum ada yang disimpan');
    $this->get(route('notifications'))->assertSee('Belum ada notifikasi');
    $this->get(route('reviews'))->assertSee('Belum ada ulasan');

    $this->post(route('cart.store'), [
        'slug' => 'teh-melati-100g',
        'qty' => 1,
    ]);

    $this->get(route('checkout'))->assertRedirect(route('address.edit', ['next' => 'checkout']));
});

test('budi melihat voucher kedaluwarsa yang tidak ikut dipotong', function () {
    $this->post(route('login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => Account::DEMO_PASSWORD,
    ]);

    $this->get(route('vouchers'))
        ->assertOk()
        ->assertSee('WARUNGHEMAT')
        ->assertSee('MERAPI11')
        ->assertSee('Kedaluwarsa')
        ->assertSee('Dipakai otomatis');
});
