@props([
    'name' => 'password',
    'label' => 'Kata sandi',
    'autocomplete' => 'current-password',
    'placeholder' => 'Minimal 8 karakter',
])

<label class="block">
    <span class="mb-1 block text-sm font-semibold">{{ $label }}</span>
    <span @class([
        'flex items-center rounded-md border border-neutral-300 bg-white',
        'border-red-500' => $errors->has($name),
    ])>
        <input
            type="password"
            name="{{ $name }}"
            autocomplete="{{ $autocomplete }}"
            placeholder="{{ $placeholder }}"
            required
            minlength="8"
            class="w-full bg-transparent px-3 py-2.5 text-sm outline-none placeholder:text-neutral-400"
        >
        <button type="button" data-toggle-password class="shrink-0 px-3 text-sm font-semibold text-neutral-500" aria-label="Tampilkan kata sandi">
            Lihat
        </button>
    </span>
    @error($name)
        <span class="mt-1 block text-xs text-red-700">{{ $message }}</span>
    @enderror
</label>
