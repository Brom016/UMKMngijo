@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-xl font-semibold mb-6">Ringkasan</h1>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        @foreach ([
            'Total UMKM' => $stats['umkm'],
            'UMKM Published' => $stats['umkm_published'],
            'UMKM Draft' => $stats['umkm_draft'],
            'Total Produk' => $stats['products'],
            'Produk Published' => $stats['products_published'],
            'Produk Draft' => $stats['products_draft'],
            'Kategori' => $stats['categories'],
        ] as $label => $value)
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="text-2xl font-semibold mt-1">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <section class="mt-8" aria-labelledby="recent-logs">
        <h2 id="recent-logs" class="font-semibold mb-2">Aktivitas terbaru</h2>
        <ol class="text-sm divide-y divide-gray-100 rounded-lg border border-gray-200 bg-white">
            @forelse ($recentLogs as $log)
                <li class="px-4 py-2 flex justify-between gap-4">
                    <span>{{ $log->action }} @if($log->user) — {{ $log->user->name }} @endif</span>
                    <span class="text-gray-400">{{ $log->created_at->diffForHumans() }}</span>
                </li>
            @empty
                <li class="px-4 py-3 text-gray-500">Belum ada aktivitas.</li>
            @endforelse
        </ol>
    </section>
@endsection
