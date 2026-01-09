<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>CSN - Cargo Solutions Network</title>
        <link rel="icon" href="/favicon.ico">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        
        <!-- Static Styles -->
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        
        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            rink: ["var(--font-Rink)"],
                            helvena: ["var(--font-helvena)"],
                            mono: ["var(--font-mono)"],
                        },
                        colors: {
                           // Define any custom colors if needed, though most seem to be hex codes in the templates
                        }
                    },
                },
                darkMode: "class",
            }
        </script>
        
        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Google Tag Manager / Analytics Scripts (Copied from original layout) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-G9RTB3YBCR"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', 'G-G9RTB3YBCR');
        </script>
        <script id="cookieyes" type="text/javascript" src="https://cdn-cookieyes.com/client_data/263cde0b1382a73d3c8b1cef48ded9b4/script.js"></script>
    </head>
    <body class="min-h-screen text-foreground bg-background font-rink antialiased Hide-scrollBar">
        <div class="relative flex flex-col h-screen">
            <x-header />
            
            <main>
                {{ $slot }}
            </main>

            <x-footer />
        </div>
    </body>
</html>
