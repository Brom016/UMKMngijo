<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light">
    <meta name="theme-color" content="#ffffff">

    @yield('meta', '')

    @if ($settings['gsc_verification'] ?? false)
        <meta name="google-site-verification" content="{{ $settings['gsc_verification'] }}">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('jsonld')
</head>
<body class="bg-white text-gray-900 antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 focus:bg-brand-700 focus:text-white focus:px-4 focus:py-2 focus:rounded-lg focus:z-50">Langsung ke isi</a>

    <header class="sticky top-0 z-40 border-b border-gray-200/80 bg-white/90 backdrop-blur-sm" style="padding-top: env(safe-area-inset-top)">
        <nav class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16" aria-label="Utama">
            <a href="{{ route('home') }}" class="font-extrabold tracking-tight text-brand-800 flex items-center gap-2 text-[15px]">
                @if ($settings['logo'] ?? false)
                    <img src="{{ asset('storage/'.$settings['logo']) }}" alt="Logo {{ $settings['site_name'] }}" class="h-8 w-8 object-contain rounded">
                @else
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-brand-700 text-white text-xs font-bold">UM</span>
                @endif
                <span class="leading-tight">{{ $settings['site_name'] }}</span>
            </a>

            <div class="hidden md:flex items-center gap-1 text-sm font-medium">
                @foreach ([
                    ['UMKM', route('umkm.index'), 'umkm.*'],
                    ['Produk', route('produk.index'), 'produk.*'],
                    ['Tentang', route('about'), 'about'],
                    ['Kontak', route('kontak'), 'kontak'],
                ] as [$label, $href, $pattern])
                    <a href="{{ $href }}"
                       @class([
                           'px-3 py-2 rounded-lg transition-colors',
                           'text-brand-800 bg-brand-50' => request()->routeIs($pattern),
                           'text-gray-600 hover:text-gray-900 hover:bg-gray-50' => ! request()->routeIs($pattern),
                       ])>{{ $label }}</a>
                @endforeach
            </div>

            <div class="md:hidden" x-data="{ open: false }">
                <button @click="open = !open" :aria-expanded="open" aria-controls="mobile-menu" aria-label="Menu"
                        class="p-2 -mr-2 min-w-11 min-h-11 text-gray-700 inline-flex items-center justify-center rounded-lg">
                    <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <div id="mobile-menu" x-show="open" x-cloak @click.outside="open = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="absolute right-4 top-[calc(100%+0.5rem)] z-50 w-56 rounded-xl border border-gray-200 bg-white p-1.5 shadow-lg shadow-gray-900/5">
                    @foreach ([['Katalog UMKM', route('umkm.index')], ['Produk', route('produk.index')], ['Tentang', route('about')], ['Kontak', route('kontak')]] as [$label, $href])
                        <a href="{{ $href }}" class="block px-3 py-3 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
        </nav>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="mt-20 border-t border-gray-200" style="padding-bottom: env(safe-area-inset-bottom)">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-12 grid gap-10 sm:grid-cols-3">
            <div>
                <p class="font-extrabold tracking-tight text-brand-800 text-[15px]">{{ $settings['village_name'] }}</p>
                <p class="mt-2 text-sm text-gray-600 leading-relaxed max-w-xs">{{ $settings['address'] }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-3">Jelajahi</p>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('umkm.index') }}" class="text-gray-600 hover:text-brand-700 transition-colors">Katalog UMKM</a></li>
                    <li><a href="{{ route('produk.index') }}" class="text-gray-600 hover:text-brand-700 transition-colors">Produk</a></li>
                    <li><a href="{{ route('about') }}" class="text-gray-600 hover:text-brand-700 transition-colors">Tentang</a></li>
                    <li><a href="{{ route('kontak') }}" class="text-gray-600 hover:text-brand-700 transition-colors">Kontak</a></li>
                </ul>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-3">Kontak</p>
                <ul class="space-y-2 text-sm text-gray-600">
                    @if ($settings['contact'] ?? false)<li>{{ $settings['contact'] }}</li>@endif
                    @if ($settings['email'] ?? false)<li>{{ $settings['email'] }}</li>@endif
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-100">
            <p class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-5 text-xs text-gray-500">
                {{ $settings['footer_text'] ?: '© '.date('Y').' '.$settings['site_name'] }}
            </p>
        </div>
    </footer>

    @if ($settings['ga4_id'] ?? false)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings['ga4_id'] }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $settings['ga4_id'] }}');
        </script>
    @endif
</body>
</html>
