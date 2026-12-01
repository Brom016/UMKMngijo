@extends('layouts.public')

@section('meta')
    <x-seo-meta :title="'Tentang | '.$settings['site_name']" :description="$settings['site_description']" />
@endsection

@section('content')
    <article class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-display text-brand-900 font-extrabold mb-5 reveal">Tentang Katalog UMKM {{ $settings['village_name'] }}</h1>
        <p class="text-gray-700 leading-relaxed">
            {{ $settings['site_description'] }}
        </p>
        <p class="mt-4 text-gray-700 leading-relaxed">
            Katalog ini merupakan program digitalisasi UMKM untuk membantu warga mempromosikan usaha mereka secara online.
            Semua informasi usaha dan produk dikelola oleh admin {{ $settings['village_name'] }} melalui dashboard resmi.
            Sistem hanya berfungsi sebagai katalog dan penghubung antara pembeli dan penjual melalui WhatsApp.
            Tidak ada transaksi pembayaran melalui website ini.
        </p>
    </article>
@endsection
