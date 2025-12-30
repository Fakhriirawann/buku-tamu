<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Great+Vibes&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Global Style Override untuk Admin */
            :root {
                --admin-bg: #FFF7ED; /* Cream */
                --admin-text: #431407; /* Dark Brown */
                --admin-primary: #C2410C; /* Terracotta */
            }
            
            body {
                font-family: 'Lato', sans-serif;
                background-color: var(--admin-bg);
                color: var(--admin-text);
            }

            h1, h2, h3, h4, h5, h6 {
                font-family: 'Cormorant Garamond', serif;
            }

            /* Custom Scrollbar */
            ::-webkit-scrollbar { width: 8px; }
            ::-webkit-scrollbar-track { background: #FFF7ED; }
            ::-webkit-scrollbar-thumb { background: #FED7AA; border-radius: 4px; }
            ::-webkit-scrollbar-thumb:hover { background: #C2410C; }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-[#FFF7ED]">
            @include('layouts.navigation')

            @if (isset($header))
                <header class="bg-white shadow-sm border-b border-orange-100">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>