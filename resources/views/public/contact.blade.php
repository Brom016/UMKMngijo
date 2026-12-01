@extends('layouts.public')

@section('meta')
    <x-seo-meta :title="'Kontak | '.$settings['site_name']" :description="'Kontak resmi '.$settings['village_name'].', Kota Semarang.'" />
@endsection

@section('content')
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-display text-brand-900 font-extrabold mb-8 reveal">Kontak {{ $settings['village_name'] }}</h1>
        <dl class="space-y-3 text-gray-700 reveal">
            @if ($settings['address'])
                <div><dt class="inline font-medium">Alamat: </dt><dd class="inline">{{ $settings['address'] }}</dd></div>
            @endif
            @if ($settings['contact'])
                <div><dt class="inline font-medium">Telepon: </dt><dd class="inline">{{ $settings['contact'] }}</dd></div>
            @endif
            @if ($settings['email'])
                <div><dt class="inline font-medium">Email: </dt><dd class="inline">{{ $settings['email'] }}</dd></div>
            @endif
        </dl>

        <p class="mt-6 text-sm text-gray-500">
            Untuk mendata usaha Anda ke katalog, silakan hubungi kantor kelurahan.
        </p>
    </div>
@endsection
