<?php

use App\Support\Catalog;

test('beranda menampilkan sapaan, kategori, dan nama warung', function () {
    $this->post(route('login.store'), [
        'email' => 'budi.santoso@email.com',
        'password' => 'warung123',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Halo, Budi')
        ->assertSee('Camilan')
        ->assertSee('UMKM Kopi Lereng Merapi')
        ->assertSee('Gratis ongkir');
});

test('filter kategori camilan hanya menampilkan camilan', function () {
    $this->get(route('home', ['kategori' => 'camilan']))
        ->assertOk()
        ->assertSee('Keripik Tempe')
        ->assertDontSee('Kopi Arabika 250g');
});

test('detail produk memakai badge tersedia', function () {
    $this->get(route('products.show', 'kopi-arabika-250g'))
        ->assertOk()
        ->assertSee('Tersedia')
        ->assertSee('UMKM Kopi Lereng Merapi')
        ->assertDontSee('>Selesai<', false);
});

test('pembeli bisa menambah produk lalu checkout', function () {
    $this->post(route('login.store'), [
        'email' => 'budi.santoso@email.com',
        'password' => 'warung123',
    ]);

    $this->post(route('cart.store'), [
        'slug' => 'kopi-arabika-250g',
        'qty' => 2,
    ])->assertRedirect(route('cart'));

    $this->get(route('cart'))
        ->assertOk()
        ->assertSee('Kopi Arabika 250g')
        ->assertSee(Catalog::rupiah(96000));

    $this->post(route('checkout.store'), [
        'courier' => 'jne',
        'payment' => 'qris',
    ])->assertRedirect(route('qris'));

    $this->post(route('qris.confirm'))
        ->assertRedirect(route('success'));

    $this->get(route('orders'))
        ->assertOk()
        ->assertSee('Dikemas')
        ->assertSee('Kopi Arabika 250g')
        ->assertSee('WD1046')
        ->assertSee('Resi menyusul');
});
