@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ? $title . ' · ' : '' }}{{ config('app.name', 'Crafty Charms') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">

        <!-- Top bar -->
        <header class="cc-nav">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/crafty-charms-logo.jpg') }}" alt="Crafty Charms" class="cc-logo-nav">
                    <span class="cc-script text-2xl font-bold hidden sm:inline">Crafty Charms</span>
                </a>

                <nav class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('home') }}#handcrafts" class="cc-btn cc-btn-sm cc-btn-soft">Handcrafts</a>
                    <a href="{{ route('home') }}#imported" class="cc-btn cc-btn-sm cc-btn-soft">Imported</a>

                    @auth
                        @php $savedCount = auth()->user()->wishlistProducts->count(); @endphp
                        <a href="{{ route('wishlist.index') }}" class="cc-btn cc-btn-sm cc-btn-soft">
                            ♡ Wishlist
                            @if ($savedCount > 0)
                                <span class="ms-1 rounded-full bg-[#E88CA0] px-2 text-xs text-white">{{ $savedCount }}</span>
                            @endif
                        </a>

                        <a href="{{ route('dashboard') }}" class="cc-btn cc-btn-sm cc-btn-soft">My Account</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="cc-btn cc-btn-sm cc-btn-lav">Admin</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="cc-btn cc-btn-sm cc-btn-soft">Log in</a>
                        <a href="{{ route('register') }}" class="cc-btn cc-btn-sm cc-btn-solid">Register</a>
                    @endauth
                </nav>
            </div>
        </header>

        {{ $slot }}

        <footer class="cc-header text-center text-sm py-6 mt-12">
            © {{ date('Y') }} Crafty Charms · Handmade with love, made for you
        </footer>
    </body>
</html>