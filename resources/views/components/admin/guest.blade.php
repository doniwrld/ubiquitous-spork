@props(['title' => 'Masuk dasbor'])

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
    <body class="bg-white font-sans text-neutral-900 antialiased">
        <div class="mx-auto w-full max-w-md px-5 py-10">
            <div class="border border-neutral-200 bg-white">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
