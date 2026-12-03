<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f5f7fa">

        <title>@yield('title', config('app.name', 'QC Manager'))</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body>
        <div class="site-shell">
            @include('partials.header')

            <main class="site-main" id="main-content">
                @yield('content')
            </main>

            @include('partials.footer')
        </div>
    </body>
</html>
