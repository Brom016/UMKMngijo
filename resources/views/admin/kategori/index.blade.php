@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Kategori</h1>
        <a href="{{ route('admin.kategori.create') }}" class="min-h-11 inline-flex items-center px-4 rounded-md bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-800">+ Tambah Kategori</a>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-3 py-2 font-medium">Nama</th>
                    <th class="px-3 py-2 font-medium">Slug</th>
                    <th class="px-3 py-2 font-medium">UMKM</th>
                    <th class="px-3 py-2 font-medium">Produk</th>
                    <th class="px-3 py-2 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($categories as $c)
                    <tr @class(['opacity-50' => $c->trashed()])>
                        <td class="px-3 py-2 font-medium">{{ $c->name }}</td>
                        <td class="px-3 py-2 text-gray-600">{{ $c->slug }}</td>
                        <td class="px-3 py-2">{{ $c->umkms_count }}</td>
                        <td class="px-3 py-2">{{ $c->products_count }}</td>
                        <td class="px-3 py-2">
                            <div class="flex justify-end gap-2">
                                @if (! $c->trashed())
                                    <a href="{{ route('admin.kategori.edit', $c) }}" class="text-emerald-700 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.kategori.destroy', $c) }}" onsubmit="return confirm('Hapus kategori {{ $c->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.kategori.restore', $c->id) }}">
                                        @csrf @method('PATCH')
                                        <button class="text-emerald-700 hover:underline">Pulihkan</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-3 py-6 text-center text-gray-500">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $categories->links() }}</div>
@endsection
