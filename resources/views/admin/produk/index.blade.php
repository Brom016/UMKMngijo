@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Produk</h1>
        <a href="{{ route('admin.produk.create') }}" class="min-h-11 inline-flex items-center px-4 rounded-md bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-800">+ Tambah Produk</a>
    </div>

    <form method="GET" class="flex flex-wrap gap-2 mb-4">
        <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama…" class="flex-1 min-w-40 rounded-md border-gray-300 text-base">
        <select name="umkm" class="rounded-md border-gray-300 text-base min-h-11">
            <option value="">Semua UMKM</option>
            @foreach ($umkms as $u)
                <option value="{{ $u->id }}" @selected(($filters['umkm'] ?? '') == $u->id)>{{ $u->name }}</option>
            @endforeach
        </select>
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
                    <th class="px-3 py-2 font-medium">UMKM</th>
                    <th class="px-3 py-2 font-medium">Harga</th>
                    <th class="px-3 py-2 font-medium">Status</th>
                    <th class="px-3 py-2 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($products as $p)
                    <tr @class(['opacity-50' => $p->trashed()])>
                        <td class="px-3 py-2">
                            <span class="font-medium">{{ $p->name }}</span>
                            @if ($p->trashed()) <span class="text-xs text-red-600">(terhapus)</span> @endif
                        </td>
                        <td class="px-3 py-2 text-gray-600">{{ $p->umkm?->name ?? '—' }}</td>
                        <td class="px-3 py-2">{{ $p->price !== null ? 'Rp '.number_format($p->price, 0, ',', '.') : '—' }}</td>
                        <td class="px-3 py-2">{{ $p->status }}</td>
                        <td class="px-3 py-2">
                            <div class="flex justify-end gap-2">
                                @if (! $p->trashed())
                                    <a href="{{ route('admin.produk.edit', $p) }}" class="text-emerald-700 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.produk.destroy', $p) }}" onsubmit="return confirm('Hapus produk {{ $p->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.produk.restore', $p->id) }}">
                                        @csrf @method('PATCH')
                                        <button class="text-emerald-700 hover:underline">Pulihkan</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.produk.forceDelete', $p->id) }}" onsubmit="return confirm('Hapus permanen? Tidak bisa dibatalkan.')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus permanen</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-3 py-6 text-center text-gray-500">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
@endsection
