<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - POSKU</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-indigo-900 font-sans text-gray-900 antialiased h-screen flex items-center justify-center">
        {{ $slot }}
        @livewireScripts
    </body>
</html>
