<?php

use App\Support\Account;

test('tamu diarahkan ke masuk sebelum melihat pesanan', function () {
    $this->get(route('orders'))->assertRedirect(route('login'));
});

test('budi melihat lacak aktif dan riwayat selesai serta batal', function () {
    $this->post(route('login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => Account::DEMO_PASSWORD,
    ]);

    $this->get(route('orders'))
        ->assertOk()
        ->assertSee('WD1049')
        ->assertSee('JNE0123456789')
        ->assertSee('Hub Sleman')
        ->assertSee('Estimasi tiba')
        ->assertSee('WD1046')
        ->assertSee('8 Nov 2026')
        ->assertSee('Madu Hutan 500ml')
        ->assertSee('WD1043')
        ->assertSee('Sambal Roa Botol')
        ->assertSee('Batal');

    $this->get(route('profile'))->assertSee('>3<', false);
});

test('tab pesanan menyaring status', function () {
    $this->post(route('login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => Account::DEMO_PASSWORD,
    ]);

    $this->get(route('orders', ['status' => 'dikirim']))
        ->assertOk()
        ->assertSee('WD1049')
        ->assertDontSee('WD1046')
        ->assertDontSee('WD1043');

    $this->get(route('orders', ['status' => 'selesai']))
        ->assertOk()
        ->assertSee('WD1046')
        ->assertDontSee('WD1049')
        ->assertDontSee('WD1043');

    $this->get(route('orders', ['status' => 'batal']))
        ->assertOk()
        ->assertSee('WD1043')
        ->assertDontSee('WD1049');

    $this->get(route('orders', ['status' => 'diproses']))
        ->assertOk()
        ->assertSee('Tidak ada di tab Diproses')
        ->assertDontSee('WD1049');
});

test('halaman lacak menampilkan resi dan menolak nomor orang lain', function () {
    $this->post(route('login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => Account::DEMO_PASSWORD,
    ]);

    $this->get(route('orders.show', 'WD1049'))
        ->assertOk()
        ->assertSee('Salin resi')
        ->assertSee('Dalam pengiriman · Hub Sleman')
        ->assertSee('Rp239.000');

    $this->get(route('orders.show', 'WD1043'))
        ->assertOk()
        ->assertSee('Dibatalkan pembeli sebelum dibayar.')
        ->assertDontSee('Resi terbit');

    $this->get(route('orders.show', 'WD9999'))->assertNotFound();
});

test('akun baru tidak melihat riwayat budi', function () {
    $this->post(route('login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => Account::DEMO_PASSWORD,
    ]);

    $this->post(route('cart.store'), [
        'slug' => 'kopi-arabika-250g',
        'qty' => 1,
    ]);

    $this->post(route('checkout.store'), [
        'courier' => 'jne',
        'payment' => 'cod',
    ])->assertRedirect(route('success'));

    $this->post(route('logout'));

    $this->post(route('register.store'), [
        'name' => 'Sari Wulandari',
        'email' => 'sari@email.com',
        'phone' => '081299990000',
        'password' => 'rahasia123',
        'terms' => '1',
    ]);

    $this->get(route('orders'))
        ->assertOk()
        ->assertSee('Belum ada pesanan')
        ->assertDontSee('WD1049')
        ->assertDontSee('Kopi Arabika 250g');

    $this->get(route('orders.show', 'WD1049'))->assertNotFound();
});
