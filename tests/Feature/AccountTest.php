<?php

use App\Support\Account;

test('tamu melihat ajakan masuk dan tidak disapa sebagai budi', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('>Masuk<', false)
        ->assertDontSee('Halo, Budi');
});

test('masuk dengan akun contoh membuka beranda', function () {
    $this->post(route('login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => Account::DEMO_PASSWORD,
    ])->assertRedirect(route('home'));

    $this->get(route('profile'))
        ->assertOk()
        ->assertSee('Budi Santoso')
        ->assertSee('Keluar');
});

test('kata sandi yang salah tetap di halaman masuk', function () {
    $this->from(route('login'))
        ->post(route('login.store'), [
            'email' => Account::DEMO_EMAIL,
            'password' => 'salahbanget',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');
});

test('google belum tersedia', function () {
    $this->from(route('login'))
        ->post(route('login.google'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('google');
});

test('pendaftar baru langsung masuk dan bisa keluar', function () {
    $this->post(route('register.store'), [
        'name' => 'Sari Wulandari',
        'email' => 'sari@email.com',
        'phone' => '0812-9999-0000',
        'password' => 'rahasia123',
        'terms' => '1',
    ])->assertRedirect(route('home'));

    $this->get(route('home'))->assertSee('Halo, Sari');
    $this->get(route('profile'))->assertSee('SW');

    $this->post(route('logout'))->assertRedirect(route('login'));
    $this->get(route('profile'))->assertRedirect(route('login'));
});

test('daftar menolak email yang sudah dipakai', function () {
    $this->from(route('register'))
        ->post(route('register.store'), [
            'name' => 'Budi Lain',
            'email' => Account::DEMO_EMAIL,
            'phone' => '081234567890',
            'password' => 'rahasia123',
            'terms' => '1',
        ])
        ->assertRedirect(route('register'))
        ->assertSessionHasErrors('email');
});

test('lupa kata sandi memperbarui sandi akun contoh', function () {
    $this->post(route('password.forgot.store'), [
        'email' => Account::DEMO_EMAIL,
    ])->assertRedirect(route('password.reset'));

    $this->post(route('password.reset.store'), [
        'password' => 'sandibaru1',
        'password_confirmation' => 'sandibaru1',
    ])->assertRedirect(route('login'));

    $this->post(route('login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => Account::DEMO_PASSWORD,
    ])->assertSessionHasErrors('email');

    $this->post(route('login.store'), [
        'email' => Account::DEMO_EMAIL,
        'password' => 'sandibaru1',
    ])->assertRedirect(route('home'));
});

test('checkout tamu diarahkan ke masuk', function () {
    $this->post(route('cart.store'), [
        'slug' => 'kopi-arabika-250g',
        'qty' => 1,
    ]);

    $this->get(route('checkout'))->assertRedirect(route('login'));
});
