@props(['status'])

@php
    $pill = \App\Support\Desk::pill($status);
    $tone = match ($pill['tone']) {
        'ok' => 'border-green-300 text-green-800',
        'bad' => 'border-red-300 text-red-700',
        'warn' => 'border-amber-300 text-amber-800',
        default => 'border-neutral-300 text-neutral-600',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-block shrink-0 rounded border px-2 py-0.5 text-xs font-semibold {$tone}"]) }}>{{ $pill['label'] }}</span>
