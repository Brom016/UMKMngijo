@extends('layouts.public')

@section('meta')
    <x-seo-meta :title="'Katalog Produk UMKM '.$settings['village_name'].' | '.$settings['site_name']"
        :description="'Daftar produk UMKM '.$settings['village_name'].': makanan, minuman, kerajinan, dan lainnya. Hubungi penjual langsung.'" />
@endsection

@section('content')
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-8">
        <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Katalog Produk']]" />

        <div class="reveal mt-4 mb-2" style="opacity:1">
            <h1 class="text-display text-brand-900 font-extrabold">Katalog Produk</h1>
            <p class="text-gray-600 mt-2">Ditemukan {{ $products->total() }} produk.</p>
        </div>

        <form method="GET" class="flex flex-wrap gap-2 mb-6" role="search">
            <label for="q" class="sr-only">Cari produk</label>
            <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Cari produk…"
                   enterkeyhint="search"
                   class="flex-1 min-w-0 rounded-xl border-gray-300 focus:border-brand-600 focus:ring-brand-600 text-base px-4">
            <label for="kategori" class="sr-only">Kategori</label>
            <select name="kategori" class="rounded-xl border-gray-300 focus:border-brand-600 focus:ring-brand-600 text-base min-h-11 px-3">
                <option value="">Semua kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('kategori') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <label for="umkm" class="sr-only">UMKM</label>
            <select name="umkm" class="rounded-xl border-gray-300 focus:border-brand-600 focus:ring-brand-600 text-base min-h-11 px-3">
                <option value="">Semua UMKM</option>
                @foreach ($umkms as $u)
                    <option value="{{ $u->id }}" @selected(request('umkm') == $u->id)>{{ $u->name }}</option>
                @endforeach
            </select>
            <label for="sort" class="sr-only">Urutkan</label>
            <select name="sort" class="rounded-md border-gray-300 text-base min-h-11">
                <option value="terbaru" @selected(request('sort') !== 'harga')>Terbaru</option>
                <option value="harga" @selected(request('sort') === 'harga')>Harga terendah</option>
            </select>
            <button type="submit" class="btn btn-primary">Terapkan</button>
        </form>

        @if ($products->isEmpty())
            <div class="rounded-lg border border-dashed border-gray-300 p-10 text-center text-gray-500">
                Tidak ada produk yang cocok. Coba ubah kata kunci atau filter.
            </div>
        @endif

        <div class="grid gap-4 grid-cols-2 lg:grid-cols-4" data-stagger-grid>
            @foreach ($products as $p)
                <x-product-card :product="$p" />
            @endforeach
        </div>

        <div class="mt-8">{{ $products->links() }}</div>
    </div>
@endsection
