<x-shop.layout title="Lupa kata sandi" :nav="false" :wide="false" :auth="true">
    <div class="md:grid md:min-h-dvh md:grid-cols-2">
        <x-shop.auth-brand />

        <div>
            <x-shop.page-header title="Lupa kata sandi" :back="route('login')" />

            <form method="post" action="{{ route('password.forgot.store') }}" class="space-y-4 px-5 pb-10 md:mx-auto md:w-full md:max-w-md md:px-8">
        @csrf

        <p class="text-sm text-neutral-500">
            Masukkan email akunmu. Di prototipe ini tautan reset dibuka langsung, tanpa mengirim email.
        </p>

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

        <button type="submit" class="w-full rounded-md bg-primary py-2.5 text-sm font-semibold text-white">Lanjut atur kata sandi</button>
            </form>
        </div>
    </div>
</x-shop.layout>
