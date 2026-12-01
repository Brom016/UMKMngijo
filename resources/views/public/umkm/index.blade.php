@extends('layouts.public')

@section('meta')
    <x-seo-meta :title="'Daftar UMKM '.$settings['village_name'].' | '.$settings['site_name']"
        :description="'Daftar UMKM aktif di '.$settings['village_name'].', Kota Semarang. Cari usaha berdasarkan nama dan kategori.'" />
@endsection

@section('content')
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-8">
        <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Katalog UMKM']]" />

        <div data-hero class="reveal mt-4 mb-2" style="opacity:1">
            <h1 class="text-display text-brand-900 font-extrabold">Katalog UMKM {{ $settings['village_name'] }}</h1>
            <p class="text-gray-600 mt-2">Ditemukan {{ $umkms->total() }} usaha.</p>
        </div>

        <form method="GET" class="flex flex-wrap gap-2 mb-6" role="search">
            <label for="q" class="sr-only">Cari nama usaha</label>
            <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama usaha…"
                   enterkeyhint="search"
                   class="flex-1 min-w-0 rounded-xl border-gray-300 focus:border-brand-600 focus:ring-brand-600 text-base px-4">
            <label for="kategori" class="sr-only">Kategori</label>
            <select id="kategori" name="kategori" class="rounded-xl border-gray-300 focus:border-brand-600 focus:ring-brand-600 text-base min-h-11 px-3">
                <option value="">Semua kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('kategori') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <label for="sort" class="sr-only">Urutkan</label>
            <select id="sort" name="sort" class="rounded-xl border-gray-300 focus:border-brand-600 focus:ring-brand-600 text-base min-h-11 px-3">
                <option value="terbaru" @selected(request('sort') !== 'nama')>Terbaru</option>
                <option value="nama" @selected(request('sort') === 'nama')>Nama A–Z</option>
            </select>
            <button type="submit" class="btn btn-primary">Terapkan</button>
        </form>

        @if ($umkms->isEmpty())
            <div class="reveal rounded-2xl border border-dashed border-gray-300 p-12 text-center text-gray-500">
                Tidak ada UMKM yang cocok. Coba ubah kata kunci atau kategori.
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" data-stagger-grid>
            @foreach ($umkms as $u)
                <x-umkm-card :umkm="$u" />
            @endforeach
        </div>

        <div class="mt-8">{{ $umkms->links() }}</div>
    </div>
@endsection
