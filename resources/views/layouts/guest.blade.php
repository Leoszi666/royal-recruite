<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Royal Recruite') }}</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('assets/royal_recruite_logo_svg_transparan.svg') }}">

        <!-- Fonts (same as the public layout) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Barlow:wght@500;600;700&family=Montserrat:wght@700;800&family=Open+Sans:wght@400;600;700&family=Red+Hat+Mono:wght@500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-secondary text-on-secondary font-body antialiased">
        <!-- Floating card over the hero photo and a dark overlay -->
        <div class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden px-gutter-md py-gutter-xl">
            <img src="{{ asset('assets/moto-himalayan-batch1-and-2.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover" />
            <div class="absolute inset-0 bg-secondary/85" aria-hidden="true"></div>

            <a href="{{ route('home') }}" class="relative z-10 mb-gutter-lg" aria-label="Royal Recruite — kembali ke beranda">
                <img src="{{ asset('assets/royal_recruite_logo_svg_transparan.svg') }}" alt="Royal Recruite" class="h-16 w-auto" />
            </a>

            <div class="relative z-10 w-full max-w-md bg-surface text-on-surface border border-outline-variant px-gutter-lg py-gutter-xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
