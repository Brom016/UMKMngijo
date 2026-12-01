@extends('layouts.public')

@php
    $pageTitle = $umkm->seo_title ?: ($umkm->name.' - Katalog UMKM '.$settings['village_name']);
    $pageDesc = $umkm->seo_description ?: 'Kenali '.$umkm->name.', usaha lokal di '.$settings['village_name'].', dengan informasi produk, alamat, dan kontak pemesanan.';
@endphp

@section('meta')
    <x-seo-meta :title="$pageTitle" :description="$pageDesc" :image="$umkm->logo" :canonical="route('umkm.show', $umkm)" />
@endsection

@push('jsonld')
    <script type="application/ld+json">
    {!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => $umkm->name,
        'description' => $umkm->description,
        'url' => route('umkm.show', $umkm),
        'image' => $umkm->logo ? asset('storage/'.$umkm->logo) : null,
        'telephone' => $umkm->show_whatsapp && $umkm->whatsapp ? $umkm->whatsapp : null,
        'address' => $umkm->address ? [
            '@type' => 'PostalAddress',
            'streetAddress' => $umkm->address,
            'addressLocality' => $umkm->city ?: 'Semarang',
            'addressRegion' => $umkm->province ?: 'Jawa Tengah',
            'addressCountry' => 'ID',
        ] : null,
    ]), JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-8">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Katalog UMKM', 'url' => route('umkm.index')],
            ['label' => $umkm->name],
        ]" />

        <div class="mt-6 grid gap-6 md:grid-cols-[300px_1fr] md:gap-10">
            <div class="reveal">
                <div class="aspect-square rounded-2xl bg-gray-100 overflow-hidden border border-gray-200">
                    @if ($umkm->logo)
                        <img src="{{ asset('storage/'.$umkm->logo) }}" alt="Foto usaha {{ $umkm->name }}" width="300" height="300"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Tidak ada foto</div>
                    @endif
                </div>
            </div>

            <div class="reveal">
                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-brand-900">{{ $umkm->name }}</h1>

                <div class="flex flex-wrap gap-x-4 gap-y-1 mt-3 text-sm text-gray-600">
                    @if ($umkm->category)
                        <span class="text-brand-700 font-semibold">{{ $umkm->category->name }}</span>
                    @endif
                    @if ($umkm->show_owner && $umkm->owner_name)
                        <span>Pemilik: {{ $umkm->owner_name }}</span>
                    @endif
                </div>

                <div class="mt-4 text-gray-700 space-y-1 leading-relaxed">
                    <p>{!! nl2br(e($umkm->description)) !!}</p>
                </div>

                <dl class="mt-4 space-y-1 text-sm text-gray-600">
                    @if ($umkm->address)
                        <div><dt class="inline font-medium text-gray-800">Alamat: </dt><dd class="inline">{{ $umkm->address }}</dd></div>
                    @endif
                    @if ($umkm->gmaps_link)
                        <div><a href="{{ $umkm->gmaps_link }}" target="_blank" rel="noopener" class="text-emerald-700 hover:underline">Lihat di Google Maps</a></div>
                    @endif
                </dl>

                @php($waUrl = \App\Models\WhatsAppLink::url($umkm->whatsapp, 'Halo, saya tertarik dengan produk '.$umkm->name.' dari katalog UMKM '.$settings['village_name'].'.'))
                @if ($umkm->show_whatsapp && $waUrl)
                    <a href="{{ $waUrl }}"
                       target="_blank" rel="noopener"
                       class="btn btn-primary mt-5">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5" aria-hidden="true"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.87 9.87 0 004.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.8 14.06c-.24.68-1.4 1.3-1.93 1.35-.52.05-1.01.24-3.4-.71-2.88-1.13-4.7-4.06-4.84-4.25-.14-.19-1.15-1.53-1.15-2.92 0-1.39.73-2.07 1-2.36.24-.27.52-.34.7-.34h.5c.16 0 .38-.06.6.45.24.56.8 1.94.87 2.08.07.14.12.3.02.5-.1.19-.15.3-.29.47l-.44.5c-.14.14-.3.3-.13.6.17.29.75 1.24 1.61 2 1.11.99 2.03 1.3 2.33 1.44.29.14.46.12.63-.07.17-.2.72-.84.92-1.13.19-.29.39-.24.65-.14.26.09 1.67.79 1.95.93.29.14.48.21.55.33.07.12.07.68-.17 1.36z"/></svg>
                        Hubungi Penjual via WhatsApp
                    </a>
                @endif
            </div>
        </div>

        @if ($umkm->products->isNotEmpty())
            <section class="mt-14" aria-labelledby="produk-umkm-heading">
                <h2 id="produk-umkm-heading" class="text-xl sm:text-2xl font-extrabold tracking-tight text-brand-900 mb-5">Produk dari {{ $umkm->name }}</h2>
                <div class="grid gap-4 grid-cols-2 lg:grid-cols-4" data-stagger-grid>
                    @foreach ($umkm->products as $p)
                        <x-product-card :product="$p" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
