@props(['title' => 'Warung Digital', 'nav' => true, 'wide' => true, 'auth' => false])

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#ffffff">
        <title>{{ $title }} · Warung Digital</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body @class([
        'bg-white font-sans text-neutral-900 antialiased',
        'md:[--shop-top:4rem]' => $wide,
    ])>
        @if ($wide)
            <x-shop.topbar />
        @endif
        <div @class([
            'mx-auto min-h-dvh w-full max-w-[430px] border-x border-neutral-200 bg-white',
            'md:max-w-6xl md:border-x-0' => $wide,
            'md:max-w-none' => $auth,
            'pb-24 md:pb-10' => $nav,
        ])>
            {{ $slot }}
        </div>
        @if ($nav)
            <x-shop.bottom-nav />
        @endif
    </body>
</html>
