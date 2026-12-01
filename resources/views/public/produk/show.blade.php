@extends('layouts.public')

@php
    $pageTitle = $product->seo_title ?: ($product->name.' - '.$product->umkm->name.' | Katalog UMKM '.$settings['village_name']);
    $pageDesc = $product->seo_description ?: 'Produk '.$product->name.' dari '.$product->umkm->name.', usaha UMKM '.$settings['village_name'].'. Hubungi penjual via WhatsApp.';
@endphp

@section('meta')
    <x-seo-meta :title="$pageTitle" :description="$pageDesc"
        :image="$product->image ?: $product->umkm->logo" :canonical="route('produk.show', $product)" />
@endsection

@push('jsonld')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'description' => $product->description,
        'image' => $product->image ? [asset('storage/'.$product->image)] : null,
        'brand' => ['@type' => 'Brand', 'name' => $product->umkm->name],
        'category' => $product->category?->name,
        'offers' => $product->price !== null ? [
            '@type' => 'Offer',
            'priceCurrency' => 'IDR',
            'price' => (string) $product->price,
            'availability' => 'https://schema.org/InStock',
            'url' => route('produk.show', $product),
        ] : null,
    ], JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-8">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Produk', 'url' => route('produk.index')],
            ['label' => $product->name],
        ]" />

        <div class="mt-6 grid gap-6 md:grid-cols-2 md:gap-10">
            <div class="reveal">
                <div class="aspect-square rounded-2xl bg-gray-100 overflow-hidden border border-gray-200">
                    @if ($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" alt="Foto produk {{ $product->name }}"
                             width="600" height="600" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Tidak ada foto</div>
                    @endif
                </div>

                @if ($product->images->isNotEmpty())
                    <div class="grid grid-cols-4 gap-2 mt-2">
                        @foreach ($product->images as $img)
                            <img src="{{ asset('storage/'.$img->path) }}" alt="Foto tambahan {{ $product->name }} {{ $loop->iteration }}"
                                 loading="lazy" width="150" height="150" class="aspect-square w-full object-cover rounded-md border border-gray-200">
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="reveal">
                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-brand-900">{{ $product->name }}</h1>

                @if ($product->price !== null)
                    <p class="mt-3 text-2xl font-bold text-brand-800">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                @endif

                <p class="mt-2 text-sm text-gray-600">
                    Kategori:
                    @if ($product->category)
                        <a href="{{ route('produk.index', ['kategori' => $product->category->id]) }}" class="text-emerald-700 hover:underline">{{ $product->category->name }}</a>
                    @else
                        —
                    @endif
                </p>

                <div class="mt-4 text-gray-700">
                    {!! nl2br(e($product->description)) !!}
                </div>

                <div class="mt-6 rounded-2xl border border-gray-200 bg-gray-50/60 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Dijual oleh</p>
                    <a href="{{ route('umkm.show', $product->umkm) }}" class="block font-bold text-gray-900 mt-1 hover:text-brand-700 transition-colors">{{ $product->umkm->name }}</a>
                    @if ($product->umkm->show_whatsapp && $product->umkm->whatsapp)
                        @php($waUrl = \App\Models\WhatsAppLink::url($product->umkm->whatsapp, 'Halo, saya tertarik membeli produk '.$product->name.'.'))
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                           class="btn btn-primary mt-4">
                            Hubungi Penjual via WhatsApp
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
