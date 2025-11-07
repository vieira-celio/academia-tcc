<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="min-h-screen flex flex-col justify-center items-center bg-neutral-800">
        
            
         <!--<div class="flex justify-center mb-6">
                <a href="">
                    <x-application-logo class="w-16 h-16 fill-current text-white" /
                </a>
            </div>>-->

            <div class="w-full sm:max-w-md mt-6 px-8 py-6 bg-neutral-900 shadow-lg sm:rounded-lg">

                {{ $slot }}
            </div>
        
    </body>
</html>
