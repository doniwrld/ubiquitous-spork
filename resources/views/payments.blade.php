<x-shop.layout title="Metode Pembayaran">
    <x-shop.page-header title="Metode Pembayaran" :back="route('profile')" />

    <form method="post" action="{{ route('payments.update') }}" class="space-y-3 px-5 pb-10 md:mx-auto md:max-w-xl md:pt-4">
        @csrf

        @if (session('status'))
            <p class="rounded-md border border-green-300 bg-green-50 px-3 py-2.5 text-sm text-green-800">{{ session('status') }}</p>
        @endif

        <p class="text-sm text-neutral-500">Pilihan ini jadi metode awal di halaman checkout. Kamu tetap bisa menggantinya saat bayar.</p>

        @foreach ($methods as $key => $method)
            <label class="flex cursor-pointer items-center gap-3 border border-neutral-300 bg-white p-3 has-[:checked]:border-primary">
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold">{{ $method['label'] }}</span>
                    <span class="block text-xs text-neutral-500">{{ $method['hint'] }}</span>
                </span>
                <input type="radio" name="payment" value="{{ $key }}" class="size-4 accent-primary" @checked(old('payment', $selected) === $key) required>
            </label>
        @endforeach

        @error('payment')
            <p class="text-xs text-red-700">{{ $message }}</p>
        @enderror

        <button type="submit" class="mt-2 w-full rounded-md bg-primary py-2.5 text-sm font-semibold text-white">Simpan</button>
    </form>
</x-shop.layout>
