<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Unit Converter - Aplikasi Konversi Satuan')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body>
    <header class="site-header">
        <div class="container">
            <div class="brand-row">
                <a href="{{ route('converter.index') }}" class="brand-title">Unit Converter</a>
                <span class="brand-badge">Konversi Satuan Presisi Tinggi</span>
            </div>
            <x-category-nav :categories="$categories ?? []" :active-category="$activeCategory ?? null" />
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            Unit Converter &mdash; Dibangun dengan Laravel &amp; Blade Template Engine.
        </div>
    </footer>
</body>

</html>