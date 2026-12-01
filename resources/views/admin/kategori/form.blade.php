@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
    <h1 class="text-xl font-semibold mb-4">{{ $category->exists ? 'Edit Kategori' : 'Tambah Kategori' }}</h1>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $category->exists ? route('admin.kategori.update', $category) : route('admin.kategori.store') }}"
          class="max-w-xl space-y-4">
        @csrf
        @if ($category->exists) @method('PUT') @endif

        <div>
            <label for="name" class="block text-sm font-medium mb-1">Nama *</label>
            <input id="name" name="name" required value="{{ old('name', $category->name) }}" class="w-full rounded-md border-gray-300 text-base">
        </div>

        <div>
            <label for="slug" class="block text-sm font-medium mb-1">Slug <span class="text-gray-400">(kosongkan untuk otomatis)</span></label>
            <input id="slug" name="slug" value="{{ old('slug', $category->slug) }}" class="w-full rounded-md border-gray-300 text-base">
            @error('slug') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="w-full rounded-md border-gray-300 text-base">{{ old('description', $category->description) }}</textarea>
        </div>

        <div>
            <label for="image" class="block text-sm font-medium mb-1">Gambar kategori (opsional)</label>
            @if ($category->image)
                <img src="{{ asset('storage/'.$category->image) }}" alt="Gambar kategori {{ $category->name }}" class="h-16 w-16 object-cover rounded-md mb-2">
            @endif
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm">
        </div>

        <div class="flex gap-2 pt-2">
            <button class="min-h-11 px-5 rounded-md bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-800">Simpan</button>
            <a href="{{ route('admin.kategori.index') }}" class="min-h-11 inline-flex items-center px-4 rounded-md border border-gray-300 text-sm hover:bg-gray-50">Batal</a>
        </div>
    </form>
@endsection
