<x-admin.guest title="Masuk dasbor">
    <section class="bg-primary px-6 pt-8 pb-7 text-white">
        <h1 class="text-xl font-bold">Warung Digital</h1>
        <p class="mt-1 text-sm">Dasbor penjaga toko</p>
    </section>

    <form method="post" action="{{ route('admin.login.store') }}" class="space-y-4 px-6 py-6">
        @csrf
        <div>
            <h2 class="text-lg font-bold">Masuk ke dasbor</h2>
            <p class="mt-1 text-sm text-neutral-500">Kelola pesanan, stok, dan pelanggan Toko Utama.</p>
        </div>

        <label class="block">
            <span class="mb-1 block text-sm font-semibold">Email</span>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="username"
                placeholder="rina.pratama@email.com"
                required
                @class([
                    'w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none placeholder:text-neutral-400',
                    'border-red-500' => $errors->has('email'),
                ])
            >
            @error('email')
                <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
            @enderror
        </label>

        <x-shop.password autocomplete="current-password" placeholder="Kata sandi" />

        <button type="submit" class="w-full rounded-md bg-primary py-2.5 text-sm font-semibold text-white">Masuk</button>

        <p class="rounded-md border border-neutral-200 bg-neutral-100 px-3 py-2.5 text-xs text-neutral-600">
            Akun penjaga toko: <span class="font-semibold">{{ \App\Support\Admin::EMAIL }}</span>
            · kata sandi <span class="font-semibold">{{ \App\Support\Admin::PASSWORD }}</span>.
            Ini bukan akun pembeli.
        </p>

        <p class="text-center text-sm text-neutral-500">
            <a href="{{ route('home') }}" class="font-semibold text-primary">Kembali ke etalase</a>
        </p>
    </form>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            const input = button.parentElement.querySelector('input');
            button.addEventListener('click', () => {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                button.textContent = show ? 'Tutup' : 'Lihat';
                button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        });
    </script>
</x-admin.guest>
