<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manik Jaya Trans</title>
    @vite('resources/css/app.css')

    <style>
        body { background-color: #ffffff; color: #000000; }
        .nav-link { @apply text-black hover:text-gray-500; }
    </style>
</head>

<body class="min-h-screen flex flex-col font-sans">

    <!-- NAVBAR -->
    <nav class="flex items-center justify-between px-6 py-4 shadow-sm bg-white">
        <div class="text-2xl font-bold">
            <a href="/{{ $locale }}">{{ __('messages.home_title'); }}</a>
        </div>

        <div class="space-x-6 hidden md:block">
            <a class="nav-link" href="/{{ $locale }}/rentals">Rental</a>
            <a class="nav-link" href="/{{ $locale }}/tours">Tours</a>
            <a class="nav-link" href="/{{ $locale }}/transfers">Airport Transfer</a>
        </div>

        <div class="flex items-center gap-3">
            <a href="/id" class="text-sm {{ $locale=='id'?'font-bold':'' }}">ID</a>
            <a href="/en" class="text-sm {{ $locale=='en'?'font-bold':'' }}">EN</a>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="py-6 bg-black text-white text-center text-sm">
        © {{ date('Y') }} Manik Jaya Trans. All rights reserved.
    </footer>

</body>
</html>
