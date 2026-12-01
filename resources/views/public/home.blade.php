@extends('layouts.public')

@section('meta')
    <x-seo-meta
        :title="$settings['seo_default_title'] ?? $settings['site_name']"
        :description="$settings['seo_default_description'] ?? $settings['site_description']"
        :image="$settings['og_default_image']" />
@endsection

@push('jsonld')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $settings['site_name'],
        'url' => url('/'),
        'description' => $settings['site_description'],
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => route('umkm.index').'?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ], JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    @php($featuredCount = $featured->count())
    <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 pt-14 pb-12" data-hero-section>
        <div data-hero class="max-w-2xl">
            <h1 class="text-display text-brand-900 font-extrabold">
                {{ $heroTitle }}
            </h1>
            <p class="mt-4 text-base sm:text-lg text-gray-600 leading-relaxed">{{ $heroDescription }}</p>

            <form action="{{ route('umkm.index') }}" method="GET" class="mt-8 flex gap-2 sm:gap-3 max-w-xl" role="search">
                <label for="hero-search" class="sr-only">Cari UMKM</label>
                <input id="hero-search" name="q" type="search" placeholder="Cari nama usaha atau produk…"
                       enterkeyhint="search"
                       class="flex-1 min-w-0 rounded-xl border-gray-300 focus:border-brand-600 focus:ring-brand-600 text-base px-4">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 pb-12" aria-labelledby="kategori-heading">
        <h2 id="kategori-heading" class="text-xl sm:text-2xl font-extrabold tracking-tight text-brand-900 mb-1">Kategori UMKM</h2>
        <p class="text-sm text-gray-500 mb-5">Telusuri usaha berdasarkan bidangnya.</p>
        <ul class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3" data-stagger-grid>
            @foreach ($categories as $cat)
                <li class="reveal">
                    <a href="{{ route('umkm.index', ['kategori' => $cat->id]) }}"
                       class="block rounded-xl border border-gray-200 p-4 transition-colors hover:border-brand-600 hover:bg-brand-50 min-h-11">
                        <span class="font-semibold text-gray-900 text-sm">{{ $cat->name }}</span>
                        <span class="block text-xs text-gray-500 mt-1">{{ $cat->umkms_count }} UMKM</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    @if ($featured->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 pb-12" aria-labelledby="unggulan-heading">
            <div class="flex items-end justify-between mb-5">
                <div class="reveal">
                    <h2 id="unggulan-heading" class="text-xl sm:text-2xl font-extrabold tracking-tight text-brand-900">UMKM Terbaru</h2>
                    <p class="text-sm text-gray-500 mt-1">Usaha yang baru bergabung dengan katalog.</p>
                </div>
                <a href="{{ route('umkm.index') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800 transition-colors whitespace-nowrap">Lihat semua</a>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" data-stagger-grid>
                @foreach ($featured as $u)
                    <x-umkm-card :umkm="$u" />
                @endforeach
            </div>
        </section>
    @endif

    @if ($latestProducts->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 pb-12" aria-labelledby="produk-heading">
            <div class="flex items-end justify-between mb-5">
                <div class="reveal">
                    <h2 id="produk-heading" class="text-xl sm:text-2xl font-extrabold tracking-tight text-brand-900">Produk Terbaru</h2>
                    <p class="text-sm text-gray-500 mt-1">Racikan terbaru dari dapur dan jenis usaha warga.</p>
                </div>
                <a href="{{ route('produk.index') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800 transition-colors whitespace-nowrap">Lihat semua</a>
            </div>
            <div class="grid gap-4 grid-cols-2 lg:grid-cols-4" data-stagger-grid>
                @foreach ($latestProducts as $p)
                    <x-product-card :product="$p" />
                @endforeach
            </div>
        </section>
    @endif

    <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 pb-16">
        <div class="reveal rounded-2xl bg-brand-800 text-white px-6 py-10 sm:px-10 sm:py-14 relative overflow-hidden">
            <h2 class="text-xl sm:text-3xl font-extrabold tracking-tight max-w-xl">Dukung UMKM {{ $settings['village_name'] }}</h2>
            <p class="mt-3 text-brand-50/90 max-w-xl leading-relaxed">Temukan produk lokal, hubungi penjual langsung, dan bantu perekonomian warga.</p>
            <a href="{{ route('umkm.index') }}" class="btn mt-6 bg-white text-brand-800 hover:bg-brand-50">
                Jelajahi katalog
            </a>
        </div>
    </section>
@endsection
