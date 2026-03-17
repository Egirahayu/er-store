<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ isset($title) ? "$title - " . config('app.name') : config('app.name') }}
    </title>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('ER.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('ER.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('ER.png') }}">
    <link rel="manifest" href="/site.webmanifest">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    @livewireStyles
</head>

<body>
    <x-navigation />

    {{ $slot }}

    <x-footer />

    @livewireScripts
</body>

</html>
