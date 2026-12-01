@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Pengaturan Website</h1>

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}" class="max-w-2xl space-y-4">
        @csrf @method('PUT')

        @foreach ([
            ['site_name', 'Nama website', 'Katalog UMKM Kelurahan Ngijo'],
            ['village_name', 'Nama kelurahan', 'Kelurahan Ngijo'],
            ['site_description', 'Deskripsi website', ''],
            ['address', 'Alamat kelurahan', ''],
            ['contact', 'Kontak resmi', ''],
            ['email', 'Email', ''],
            ['footer_text', 'Teks footer', ''],
            ['hero_title', 'Hero title', ''],
            ['hero_description', 'Hero description', ''],
            ['seo_default_title', 'SEO default title', ''],
            ['seo_default_description', 'SEO default description', ''],
            ['gsc_verification', 'Google Search Console verification code', ''],
            ['ga4_id', 'Google Analytics 4 ID (G-XXXX)', ''],
            ['instagram_url', 'Instagram URL', ''],
            ['facebook_url', 'Facebook URL', ''],
            ['twitter_url', 'Twitter/X URL', ''],
        ] as [$key, $label, $placeholder])
            <div>
                <label for="{{ $key }}" class="block text-sm font-medium mb-1">{{ $label }}</label>
                <input id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $settings[$key] ?? '') }}"
                       placeholder="{{ $placeholder }}" class="w-full rounded-md border-gray-300 text-base">
                @error($key) <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        @endforeach

        <div>
            <label for="logo" class="block text-sm font-medium mb-1">Logo website</label>
            @if ($settings['logo'] ?? false)
                <img src="{{ asset('storage/'.$settings['logo']) }}" alt="Logo website" class="h-12 w-auto mb-2">
            @endif
            <input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm">
        </div>

        <div>
            <label for="og_default_image" class="block text-sm font-medium mb-1">Default Open Graph image</label>
            @if ($settings['og_default_image'] ?? false)
                <img src="{{ asset('storage/'.$settings['og_default_image']) }}" alt="OG image" class="h-20 w-auto mb-2">
            @endif
            <input id="og_default_image" name="og_default_image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm">
        </div>

        <button class="min-h-11 px-5 rounded-md bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-800">Simpan Pengaturan</button>
    </form>
@endsection
