<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'Dashboard') — Admin {{ $settings['site_name'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
    <header class="bg-white border-b border-gray-200">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button class="md:hidden p-2 -ml-2 text-gray-600" x-data @click="$dispatch('toggle-sidebar')" aria-label="Menu">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <span class="font-semibold text-emerald-800">Admin — {{ $settings['site_name'] }}</span>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <span class="text-gray-600">{{ auth()->user()?->name }} ({{ auth()->user()?->role }})</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600 hover:text-red-700 min-h-11 px-3">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-6 flex gap-6" x-data="{ sidebar: false }">
        @php($nav = [
            ['Dashboard', route('admin.dashboard'), 'admin.dashboard'],
            ['UMKM', route('admin.umkm.index'), 'admin.umkm.*'],
            ['Produk', route('admin.produk.index'), 'admin.produk.*'],
            ['Kategori', route('admin.kategori.index'), 'admin.kategori.*'],
            ['Pengelola', auth()->user()->isAdmin() ? route('admin.pengelola.index') : null, 'admin.pengelola.*'],
            ['Pengaturan', auth()->user()->isAdmin() ? route('admin.settings.edit') : null, 'admin.settings.*'],
            ['Activity Logs', route('admin.logs.index'), 'admin.logs.*'],
        ])
        <aside class="w-56 shrink-0 hidden md:block">
            <nav class="space-y-1 text-sm">
                @foreach ($nav as [$label, $href, $pattern])
                    @if ($href)
                        <a href="{{ $href }}"
                           @class([
                               'block px-3 py-2 rounded-md min-h-11',
                               'bg-emerald-100 text-emerald-900 font-medium' => request()->routeIs($pattern),
                               'hover:bg-gray-100' => ! request()->routeIs($pattern),
                           ])>{{ $label }}</a>
                    @endif
                @endforeach
            </nav>
        </aside>

        <div class="flex-1 min-w-0">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800" role="status">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</body>
</html>
