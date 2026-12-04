<x-shop.layout title="Daftar" :nav="false" :wide="false" :auth="true">
    <div class="md:grid md:min-h-dvh md:grid-cols-2">
        <x-shop.auth-brand />

        <div>
            <x-shop.page-header title="Daftar Akun" :back="route('login')" />

            <form method="post" action="{{ route('register.store') }}" class="space-y-4 px-5 pb-10 md:mx-auto md:w-full md:max-w-md md:px-8">
        @csrf

        <p class="text-sm text-neutral-500">Buat akun baru untuk mulai belanja produk UMKM pilihan.</p>

        <label class="block">
            <span class="mb-1 block text-sm font-semibold">Nama lengkap</span>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                autocomplete="name"
                placeholder="Budi Santoso"
                required
                @class([
                    'w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none placeholder:text-neutral-400',
                    'border-red-500' => $errors->has('name'),
                ])
            >
            @error('name')
                <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
            @enderror
        </label>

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

        <label class="block">
            <span class="mb-1 block text-sm font-semibold">Nomor WhatsApp</span>
            <input
                type="tel"
                name="phone"
                value="{{ old('phone') }}"
                autocomplete="tel"
                inputmode="tel"
                placeholder="0812-3456-7890"
                required
                @class([
                    'w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none placeholder:text-neutral-400',
                    'border-red-500' => $errors->has('phone'),
                ])
            >
            @error('phone')
                <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
            @enderror
        </label>

        <x-shop.password autocomplete="new-password" />

        <label class="flex items-start gap-3 text-sm">
            <input type="checkbox" name="terms" value="1" class="mt-0.5 size-5 shrink-0 accent-primary" @checked(old('terms')) required>
            <span>
                Saya menyetujui
                <a href="{{ route('terms') }}" class="font-semibold text-primary">Syarat & Ketentuan</a>
                serta
                <a href="{{ route('terms') }}#privasi" class="font-semibold text-primary">Kebijakan Privasi</a>.
            </span>
        </label>
        @error('terms')
            <p class="-mt-2 text-xs text-red-700">{{ $message }}</p>
        @enderror

        <button type="submit" class="w-full rounded-md bg-primary py-2.5 text-sm font-semibold text-white">Buat Akun</button>

        <p class="text-center text-sm text-neutral-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-primary">Masuk</a>
        </p>
            </form>
        </div>
    </div>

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
