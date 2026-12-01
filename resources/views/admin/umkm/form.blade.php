@extends('layouts.admin')

@section('title', $umkm->exists ? 'Edit UMKM' : 'Tambah UMKM')

@section('content')
    <h1 class="text-xl font-semibold mb-4">{{ $umkm->exists ? 'Edit UMKM' : 'Tambah UMKM' }}</h1>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $umkm->exists ? route('admin.umkm.update', $umkm) : route('admin.umkm.store') }}"
          class="max-w-2xl space-y-4">
        @csrf
        @if ($umkm->exists) @method('PUT') @endif

        <div>
            <label for="name" class="block text-sm font-medium mb-1">Nama usaha *</label>
            <input id="name" name="name" required value="{{ old('name', $umkm->name) }}" class="w-full rounded-md border-gray-300 text-base">
        </div>

        <div>
            <label for="slug" class="block text-sm font-medium mb-1">Slug <span class="text-gray-400">(kosongkan untuk otomatis)</span></label>
            <input id="slug" name="slug" value="{{ old('slug', $umkm->slug) }}" class="w-full rounded-md border-gray-300 text-base">
            @error('slug') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="owner_name" class="block text-sm font-medium mb-1">Nama pemilik</label>
            <input id="owner_name" name="owner_name" value="{{ old('owner_name', $umkm->owner_name) }}" class="w-full rounded-md border-gray-300 text-base">
        </div>

        <div>
            <label for="description" class="block text-sm font-medium mb-1">Deskripsi usaha</label>
            <textarea id="description" name="description" rows="5" class="w-full rounded-md border-gray-300 text-base">{{ old('description', $umkm->description) }}</textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="category_id" class="block text-sm font-medium mb-1">Kategori</label>
                <select id="category_id" name="category_id" class="w-full rounded-md border-gray-300 text-base min-h-11">
                    <option value="">—</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $umkm->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="whatsapp" class="block text-sm font-medium mb-1">Nomor WhatsApp</label>
                <input id="whatsapp" name="whatsapp" inputmode="tel" placeholder="08xxxxxxxxxx"
                       value="{{ old('whatsapp', $umkm->whatsapp) }}" class="w-full rounded-md border-gray-300 text-base">
                @error('whatsapp') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="address" class="block text-sm font-medium mb-1">Alamat</label>
            <input id="address" name="address" value="{{ old('address', $umkm->address) }}" class="w-full rounded-md border-gray-300 text-base">
        </div>

        <div class="grid sm:grid-cols-4 gap-3">
            <div>
                <label for="village" class="block text-sm font-medium mb-1">Desa/Kel.</label>
                <input id="village" name="village" value="{{ old('village', $umkm->village) }}" class="w-full rounded-md border-gray-300 text-base">
            </div>
            <div>
                <label for="district" class="block text-sm font-medium mb-1">Kecamatan</label>
                <input id="district" name="district" value="{{ old('district', $umkm->district) }}" class="w-full rounded-md border-gray-300 text-base">
            </div>
            <div>
                <label for="city" class="block text-sm font-medium mb-1">Kota</label>
                <input id="city" name="city" value="{{ old('city', $umkm->city) }}" class="w-full rounded-md border-gray-300 text-base">
            </div>
            <div>
                <label for="province" class="block text-sm font-medium mb-1">Provinsi</label>
                <input id="province" name="province" value="{{ old('province', $umkm->province) }}" class="w-full rounded-md border-gray-300 text-base">
            </div>
        </div>

        <div>
            <label for="gmaps_link" class="block text-sm font-medium mb-1">Link Google Maps</label>
            <input id="gmaps_link" name="gmaps_link" type="url" value="{{ old('gmaps_link', $umkm->gmaps_link) }}" class="w-full rounded-md border-gray-300 text-base">
            @error('gmaps_link') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="logo" class="block text-sm font-medium mb-1">Logo/foto usaha</label>
            @if ($umkm->logo)
                <img src="{{ asset('storage/'.$umkm->logo) }}" alt="Logo {{ $umkm->name }}" class="h-20 w-20 object-cover rounded-md mb-2">
            @endif
            <input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm">
            @error('logo') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <fieldset class="space-y-2">
            <legend class="block text-sm font-medium mb-1">Kontrol visibilitas</legend>
            <label class="flex items-center gap-2 text-sm">
                <input type="hidden" name="show_owner" value="0">
                <input type="checkbox" name="show_owner" value="1" @checked(old('show_owner', $umkm->show_owner)) class="rounded border-gray-300">
                Tampilkan nama pemilik
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="hidden" name="show_whatsapp" value="0">
                <input type="checkbox" name="show_whatsapp" value="1" @checked(old('show_whatsapp', $umkm->show_whatsapp)) class="rounded border-gray-300">
                Tampilkan tombol WhatsApp
            </label>
        </fieldset>

        <fieldset>
            <legend class="block text-sm font-medium mb-1">Status publikasi</legend>
            <label class="flex items-center gap-2 text-sm">
                <input type="radio" name="status" value="draft" @checked(old('status', $umkm->status) === 'draft') class="border-gray-300">
                Draft
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="radio" name="status" value="published" @checked(old('status', $umkm->status) === 'published') class="border-gray-300">
                Published
            </label>
        </fieldset>

        <details class="rounded-md border border-gray-200 p-4">
            <summary class="text-sm font-medium cursor-pointer">SEO (opsional)</summary>
            <div class="mt-3 space-y-3">
                <div>
                    <label for="seo_title" class="block text-sm font-medium mb-1">SEO title</label>
                    <input id="seo_title" name="seo_title" maxlength="70" value="{{ old('seo_title', $umkm->seo_title) }}" class="w-full rounded-md border-gray-300 text-base">
                </div>
                <div>
                    <label for="seo_description" class="block text-sm font-medium mb-1">SEO description</label>
                    <textarea id="seo_description" name="seo_description" rows="2" maxlength="170" class="w-full rounded-md border-gray-300 text-base">{{ old('seo_description', $umkm->seo_description) }}</textarea>
                </div>
            </div>
        </details>

        <div class="flex gap-2 pt-2">
            <button class="min-h-11 px-5 rounded-md bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-800">Simpan</button>
            <a href="{{ route('admin.umkm.index') }}" class="min-h-11 inline-flex items-center px-4 rounded-md border border-gray-300 text-sm hover:bg-gray-50">Batal</a>
        </div>
    </form>
@endsection
