<x-shop.layout title="Masuk" :nav="false" :wide="false" :auth="true">
    <div class="md:grid md:min-h-dvh md:grid-cols-2">
        <x-shop.auth-brand />

        <div class="md:flex md:flex-col md:justify-center">
            <section class="bg-primary px-7 pt-14 pb-10 text-white md:hidden">
                <h1 class="text-2xl font-bold">Warung Digital</h1>
                <p class="mt-2 max-w-[18rem] text-sm">Belanja produk UMKM lokal, langsung dari pemiliknya.</p>
            </section>

            <form method="post" action="{{ route('login.store') }}" class="space-y-4 px-5 py-6 md:mx-auto md:w-full md:max-w-md md:px-8 md:py-10">
        @csrf

        <div>
            <h2 class="text-xl font-bold">Masuk ke akunmu</h2>
            <p class="mt-1 text-sm text-neutral-500">Gunakan email yang terdaftar di Warung Digital.</p>
        </div>

        @if (session('status'))
            <p class="rounded-md border border-green-300 bg-green-50 px-3 py-2.5 text-sm text-green-800">{{ session('status') }}</p>
        @endif

        <label class="block">
            <span class="mb-1 block text-sm font-semibold">Email</span>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="email"
                placeholder="budi.santoso@email.com"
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

        <div class="flex justify-end">
            <a href="{{ route('password.forgot') }}" class="text-sm font-semibold text-primary">Lupa kata sandi?</a>
        </div>

        <button type="submit" class="w-full rounded-md bg-primary py-2.5 text-sm font-semibold text-white">Masuk</button>

        <div class="flex items-center gap-3 text-xs text-neutral-500">
            <span class="h-px flex-1 bg-neutral-200"></span>
            <span>atau</span>
            <span class="h-px flex-1 bg-neutral-200"></span>
        </div>

        <button type="submit" form="google" class="w-full rounded-md border border-neutral-300 bg-white py-2.5 text-sm font-semibold">Masuk dengan Google</button>
        @error('google')
            <p class="-mt-2 text-xs text-red-700">{{ $message }}</p>
        @enderror

        <p class="text-center text-sm text-neutral-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-primary">Daftar</a>
        </p>

        <p class="rounded-md border border-neutral-200 bg-neutral-100 px-3 py-2.5 text-xs text-neutral-600">
            Akun contoh: <span class="font-semibold">{{ \App\Support\Account::DEMO_EMAIL }}</span>
            · kata sandi <span class="font-semibold">{{ \App\Support\Account::DEMO_PASSWORD }}</span>
            </p>
            </form>
        </div>
    </div>

    <form id="google" method="post" action="{{ route('login.google') }}" class="hidden">
        @csrf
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
</x-shop.layout>
