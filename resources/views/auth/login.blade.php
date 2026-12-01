<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="robots" content="noindex, nofollow">
    <title>Login — {{ $settings['site_name'] ?? 'Katalog UMKM' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-dvh px-4">
    <main class="w-full max-w-sm">
        <h1 class="text-2xl font-semibold text-gray-900 mb-6 text-center">Login Admin</h1>

        @if ($errors->any())
            <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="bg-white rounded-lg border border-gray-200 p-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       autocomplete="username" autocapitalize="none" class="w-full rounded-md border-gray-300 text-base">
            </div>
            <div x-data="{ show: false }">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <input :type="show ? 'text' : 'password'" id="password" name="password" required
                           autocomplete="current-password" class="w-full rounded-md border-gray-300 text-base pr-12">
                    <button type="button" @click="show = !show"
                            class="absolute right-2 top-1/2 -translate-y-1/2 text-xs font-medium text-gray-600 px-2 py-2 min-h-11"
                            :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                            x-text="show ? 'Sembunyi' : 'Lihat'">Lihat</button>
                </div>
            </div>
            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-gray-300">
                Ingat saya
            </label>
            <button type="submit"
                    class="w-full min-h-11 rounded-md bg-emerald-700 text-white font-medium hover:bg-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                Masuk
            </button>
        </form>
    </main>
</body>
</html>
