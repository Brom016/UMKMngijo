<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Halaman tidak ditemukan | {{ $settings['site_name'] ?? 'Katalog UMKM' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white flex flex-col items-center justify-center min-h-dvh px-4 text-center">
    <p class="text-6xl font-semibold text-emerald-800">404</p>
    <h1 class="mt-2 text-xl font-medium">Halaman tidak ditemukan</h1>
    <p class="mt-2 text-gray-600">Halaman mungkin sudah dihapus atau tautan salah.</p>
    <a href="{{ url('/') }}" class="mt-6 min-h-11 inline-flex items-center px-4 rounded-md bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-800">
        Kembali ke beranda
    </a>
</body>
</html>
