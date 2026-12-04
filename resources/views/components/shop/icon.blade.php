@props(['name' => 'home'])

@php
    $paths = [
        'home' => '<path d="M4 10.5 12 4l8 6.5"/><path d="M6.5 9.8V20h11V9.8"/><path d="M10 20v-5h4v5"/>',
        'receipt' => '<path d="M7 3.5h7.2L19 8.2V20a1.5 1.5 0 0 1-1.5 1.5h-10A1.5 1.5 0 0 1 6 20V5A1.5 1.5 0 0 1 7.5 3.5H7Z"/><path d="M14 3.8V8h4.2"/><path d="M9 12h6M9 16h6"/>',
        'cart' => '<path d="M4 5h2.2l1.2 9.2a1.5 1.5 0 0 0 1.5 1.3H17"/><path d="M7.2 8h12l-1.2 6.2H8.2"/><circle cx="9" cy="19" r="1.2"/><circle cx="16.5" cy="19" r="1.2"/>',
        'user' => '<circle cx="12" cy="8" r="3.2"/><path d="M5.5 19.2a6.5 6.5 0 0 1 13 0"/>',
        'search' => '<circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/>',
        'bell' => '<path d="M6 16.5h12l-1.2-1.4a2 2 0 0 1-.5-1.3V11a4.3 4.3 0 0 0-8.6 0v2.8c0 .5-.2 1-.5 1.3L6 16.5Z"/><path d="M10 16.5a2 2 0 0 0 4 0"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'minus' => '<path d="M5 12h14"/>',
        'back' => '<path d="M15 5 8 12l7 7"/>',
        'box' => '<path d="m4 8 8-4 8 4-8 4-8-4Z"/><path d="M4 8v8l8 4 8-4V8"/><path d="M12 12v8"/>',
        'pin' => '<path d="M12 21s6-5.2 6-10a6 6 0 1 0-12 0c0 4.8 6 10 6 10Z"/><circle cx="12" cy="11" r="2"/>',
        'truck' => '<path d="M3 7h11v8H3z"/><path d="M14 10h4l3 3v2h-7"/><circle cx="7" cy="17.5" r="1.5"/><circle cx="17" cy="17.5" r="1.5"/>',
        'bank' => '<path d="m4 10 8-5 8 5"/><path d="M6 10v7M10 10v7M14 10v7M18 10v7M4 17h16"/>',
        'cash' => '<rect x="3" y="6" width="18" height="12" rx="2"/><circle cx="12" cy="12" r="2.2"/>',
        'qr' => '<path d="M5 5h5v5H5zM14 5h5v5h-5zM5 14h5v5H5z"/><path d="M14 14h2v2h-2zM18 14h1v5h-5v-1"/>',
        'check' => '<path d="m5 12 5 5L20 7"/>',
        'chevron' => '<path d="m9 6 6 6-6 6"/>',
        'eye' => '<path d="M2.5 12S6 6.5 12 6.5 21.5 12 21.5 12 18 17.5 12 17.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="2.5"/>',
        'bag' => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        'logout' => '<path d="M10 5H6.5A1.5 1.5 0 0 0 5 6.5v11A1.5 1.5 0 0 0 6.5 19H10"/><path d="M10 12h9M16 8l4 4-4 4"/>',
        'users' => '<path d="M16 19.2v-1.2a3 3 0 0 0-3-3H7a3 3 0 0 0-3 3v1.2"/><circle cx="10" cy="8" r="2.6"/><path d="M20 19.2v-1a2.6 2.6 0 0 0-2-2.5"/><path d="M16.2 5.5a2.6 2.6 0 0 1 0 4.8"/>',
        'chart' => '<path d="M4 19V5"/><path d="M4 19h16"/><path d="M8 16v-5M12 16V8M16 16v-3"/>',
        'heart' => '<path d="M12 19.2s-6-3.9-6-7.6A3.2 3.2 0 0 1 12 8.8 3.2 3.2 0 0 1 18 11.6c0 3.7-6 7.6-6 7.6Z"/>',
        'star' => '',
        'heart-fill' => '',
    ];
@endphp

@php
    $filled = [
        'star' => 'm12 3.2 2.1 4.7 5.1.6-3.8 3.4.9 5.1L12 14.6 7.7 17l.9-5.1L4.8 8.5l5.1-.6L12 3.2Z',
        'heart-fill' => 'M12 20.2s-6.4-4.1-6.4-8.2A3.5 3.5 0 0 1 12 8.7a3.5 3.5 0 0 1 6.4 3.3c0 4.1-6.4 8.2-6.4 8.2Z',
    ];
@endphp

@if (isset($filled[$name]))
    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" {{ $attributes->merge(['class' => 'size-6']) }}>
        <path d="{{ $filled[$name] }}" />
    </svg>
@else
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => 'size-6']) }}>
        {!! $paths[$name] ?? $paths['box'] !!}
    </svg>
@endif
