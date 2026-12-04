<x-shop.layout title="Alamat Saya">
    <x-shop.page-header title="Alamat Saya" :back="route('profile')" />

    <form method="post" action="{{ route('address.update') }}" class="space-y-4 px-5 pb-10 md:mx-auto md:max-w-xl md:pt-4">
        @csrf
        @if ($next)
            <input type="hidden" name="next" value="{{ $next }}">
        @endif

        @if (session('status'))
            <p class="rounded-md border border-green-300 bg-green-50 px-3 py-2.5 text-sm text-green-800">{{ session('status') }}</p>
        @endif

        <p class="text-sm text-neutral-500">Alamat ini dipakai saat checkout.</p>

        <label class="block">
            <span class="mb-1 block text-sm font-semibold">Label</span>
            <select name="label" class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none">
                @foreach (['Rumah', 'Kantor', 'Kos'] as $label)
                    <option value="{{ $label }}" @selected(old('label', $address['label'] ?? 'Rumah') === $label)>{{ $label }}</option>
                @endforeach
            </select>
        </label>

        <label class="block">
            <span class="mb-1 block text-sm font-semibold">Nama penerima</span>
            <input type="text" name="recipient" value="{{ old('recipient', $address['recipient'] ?? $user['name']) }}" required class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none {{ $errors->has('recipient') ? 'border-red-500' : '' }}">
            @error('recipient')
                <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
            @enderror
        </label>

        <label class="block">
            <span class="mb-1 block text-sm font-semibold">Nomor WhatsApp</span>
            <input type="tel" name="phone" value="{{ old('phone', $address['phone_label'] ?? $user['phone_label']) }}" inputmode="tel" required class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none {{ $errors->has('phone') ? 'border-red-500' : '' }}">
            @error('phone')
                <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
            @enderror
        </label>

        <label class="block">
            <span class="mb-1 block text-sm font-semibold">Alamat lengkap</span>
            <textarea name="line" rows="2" required class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none {{ $errors->has('line') ? 'border-red-500' : '' }}">{{ old('line', $address['line'] ?? '') }}</textarea>
            @error('line')
                <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
            @enderror
        </label>

        <label class="block">
            <span class="mb-1 block text-sm font-semibold">Kecamatan, kota</span>
            <input type="text" name="area" value="{{ old('area', $address['area'] ?? '') }}" placeholder="Sleman, DI Yogyakarta" required class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none placeholder:text-neutral-400 {{ $errors->has('area') ? 'border-red-500' : '' }}">
            @error('area')
                <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
            @enderror
        </label>

        <label class="block">
            <span class="mb-1 block text-sm font-semibold">Kode pos</span>
            <input type="text" name="postal" value="{{ old('postal', $address['postal'] ?? '') }}" inputmode="numeric" maxlength="5" required class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none {{ $errors->has('postal') ? 'border-red-500' : '' }}">
            @error('postal')
                <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
            @enderror
        </label>

        <button type="submit" class="w-full rounded-md bg-primary py-2.5 text-sm font-semibold text-white">Simpan alamat</button>
    </form>
</x-shop.layout>
