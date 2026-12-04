<x-shop.layout title="Kata sandi baru" :nav="false" :wide="false" :auth="true">
    <div class="md:grid md:min-h-dvh md:grid-cols-2">
        <x-shop.auth-brand />

        <div>
            <x-shop.page-header title="Kata sandi baru" :back="route('password.forgot')" />

            <form method="post" action="{{ route('password.reset.store') }}" class="space-y-4 px-5 pb-10 md:mx-auto md:w-full md:max-w-md md:px-8">
        @csrf

        <p class="text-sm text-neutral-500">
            Buat kata sandi baru untuk <span class="font-semibold text-neutral-900">{{ $email }}</span>.
        </p>

        <x-shop.password autocomplete="new-password" />
        <x-shop.password name="password_confirmation" label="Ulangi kata sandi" autocomplete="new-password" placeholder="Ketik ulang kata sandi" />

        <button type="submit" class="w-full rounded-md bg-primary py-2.5 text-sm font-semibold text-white">Simpan kata sandi</button>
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
