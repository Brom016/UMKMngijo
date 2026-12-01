@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <h1 class="text-xl font-semibold mb-4">{{ $product->exists ? 'Edit Produk' : 'Tambah Produk' }}</h1>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $product->exists ? route('admin.produk.update', $product) : route('admin.produk.store') }}"
          class="max-w-2xl space-y-4">
        @csrf
        @if ($product->exists) @method('PUT') @endif

        <div>
            <label for="umkm_id" class="block text-sm font-medium mb-1">UMKM *</label>
            <select id="umkm_id" name="umkm_id" required class="w-full rounded-md border-gray-300 text-base min-h-11">
                <option value="">— pilih —</option>
                @foreach ($umkms as $u)
                    <option value="{{ $u->id }}" @selected(old('umkm_id', $product->umkm_id) == $u->id)>{{ $u->name }}</option>
                @endforeach
            </select>
            @error('umkm_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="name" class="block text-sm font-medium mb-1">Nama produk *</label>
            <input id="name" name="name" required value="{{ old('name', $product->name) }}" class="w-full rounded-md border-gray-300 text-base">
        </div>

        <div>
            <label for="slug" class="block text-sm font-medium mb-1">Slug <span class="text-gray-400">(kosongkan untuk otomatis)</span></label>
            <input id="slug" name="slug" value="{{ old('slug', $product->slug) }}" class="w-full rounded-md border-gray-300 text-base">
            @error('slug') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="category_id" class="block text-sm font-medium mb-1">Kategori</label>
                <select id="category_id" name="category_id" class="w-full rounded-md border-gray-300 text-base min-h-11">
                    <option value="">—</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="price" class="block text-sm font-medium mb-1">Harga (Rp)</label>
                <input id="price" name="price" type="number" inputmode="numeric" min="0" value="{{ old('price', $product->price) }}" class="w-full rounded-md border-gray-300 text-base">
                @error('price') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea id="description" name="description" rows="4" class="w-full rounded-md border-gray-300 text-base">{{ old('description', $product->description) }}</textarea>
        </div>

        <div>
            <label for="image" class="block text-sm font-medium mb-1">Foto utama</label>
            @if ($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="Foto produk {{ $product->name }}" class="h-20 w-20 object-cover rounded-md mb-2">
            @endif
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm">
            @error('image') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        @if ($product->exists)
            <fieldset>
                <legend class="block text-sm font-medium mb-1">Galeri foto</legend>
                @if ($product->images->isNotEmpty())
                    <div class="flex flex-wrap gap-3 mb-2">
                        @foreach ($product->images as $img)
                            <label class="relative block">
                                <img src="{{ asset('storage/'.$img->path) }}" alt="Galeri {{ $product->name }} {{ $loop->iteration }}" class="h-16 w-16 object-cover rounded-md {{ old('remove_gallery.'. $img->id) ? 'opacity-40' : '' }}">
                                <input type="checkbox" name="remove_gallery[]" value="{{ $img->id }}"
                                       @checked(old('remove_gallery.'.$img->id)) class="absolute top-1 right-1 rounded" title="Hapus foto ini">
                            </label>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-500">Centang foto untuk menghapusnya saat menyimpan.</p>
                @endif
                <label class="block text-sm text-gray-600 mt-1">Tambah foto baru</label>
                <input type="file" name="gallery[]" accept="image/jpeg,image/png,image/webp" multiple class="block w-full text-sm">
            </fieldset>
        @endif

        <fieldset>
            <legend class="block text-sm font-medium mb-1">Status publikasi</legend>
            <label class="flex items-center gap-2 text-sm">
                <input type="radio" name="status" value="draft" @checked(old('status', $product->status) === 'draft') class="border-gray-300">
                Draft
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="radio" name="status" value="published" @checked(old('status', $product->status) === 'published') class="border-gray-300">
                Published
            </label>
        </fieldset>

        <details class="rounded-md border border-gray-200 p-4">
            <summary class="text-sm font-medium cursor-pointer">SEO (opsional)</summary>
            <div class="mt-3 space-y-3">
                <div>
                    <label for="seo_title" class="block text-sm font-medium mb-1">SEO title</label>
                    <input id="seo_title" name="seo_title" maxlength="70" value="{{ old('seo_title', $product->seo_title) }}" class="w-full rounded-md border-gray-300 text-base">
                </div>
                <div>
                    <label for="seo_description" class="block text-sm font-medium mb-1">SEO description</label>
                    <textarea id="seo_description" name="seo_description" rows="2" maxlength="170" class="w-full rounded-md border-gray-300 text-base">{{ old('seo_description', $product->seo_description) }}</textarea>
                </div>
            </div>
        </details>

        <div class="flex gap-2 pt-2">
            <button class="min-h-11 px-5 rounded-md bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-800">Simpan</button>
            <a href="{{ route('admin.produk.index') }}" class="min-h-11 inline-flex items-center px-4 rounded-md border border-gray-300 text-sm hover:bg-gray-50">Batal</a>
        </div>
    </form>
@endsection
