@extends('layouts.admin')

@section('title', 'UMKM')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">UMKM</h1>
        <a href="{{ route('admin.umkm.create') }}" class="min-h-11 inline-flex items-center px-4 rounded-md bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-800">+ Tambah UMKM</a>
    </div>

    <form method="GET" class="flex flex-wrap gap-2 mb-4">
        <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama…" class="flex-1 min-w-40 rounded-md border-gray-300 text-base">
        <select name="kategori" class="rounded-md border-gray-300 text-base min-h-11">
            <option value="">Semua kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(($filters['kategori'] ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-md border-gray-300 text-base min-h-11">
            <option value="">Semua status</option>
            <option value="published" @selected(($filters['status'] ?? '') === 'published')>Published</option>
            <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>Draft</option>
        </select>
        <button class="min-h-11 px-4 rounded-md bg-gray-200 text-sm font-medium hover:bg-gray-300">Filter</button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-3 py-2 font-medium">Nama</th>
                    <th class="px-3 py-2 font-medium">Kategori</th>
                    <th class="px-3 py-2 font-medium">Status</th>
                    <th class="px-3 py-2 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($umkms as $u)
                    <tr @class(['opacity-50' => $u->trashed()])>
                        <td class="px-3 py-2">
                            <span class="font-medium">{{ $u->name }}</span>
                            @if ($u->trashed()) <span class="text-xs text-red-600">(terhapus)</span> @endif
                        </td>
                        <td class="px-3 py-2 text-gray-600">{{ $u->category?->name ?? '—' }}</td>
                        <td class="px-3 py-2">{{ $u->status }}</td>
                        <td class="px-3 py-2">
                            <div class="flex justify-end gap-2">
                                @if (! $u->trashed())
                                    <a href="{{ route('admin.umkm.edit', $u) }}" class="text-emerald-700 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.umkm.destroy', $u) }}" onsubmit="return confirm('Hapus UMKM {{ $u->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.umkm.restore', $u->id) }}">
                                        @csrf @method('PATCH')
                                        <button class="text-emerald-700 hover:underline">Pulihkan</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.umkm.forceDelete', $u->id) }}" onsubmit="return confirm('Hapus permanen? Tidak bisa dibatalkan.')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus permanen</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-3 py-6 text-center text-gray-500">Belum ada UMKM.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $umkms->links() }}</div>
@endsection
