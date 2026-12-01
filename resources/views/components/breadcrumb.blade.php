@props(['items']) {{-- [['label' => 'Home', 'url' => route('home')], ['label' => 'Katalog']] --}}

<nav aria-label="Breadcrumb" class="text-sm text-gray-500">
    <ol class="flex flex-wrap items-center gap-1">
        @foreach ($items as $i => $item)
            <li class="flex items-center gap-1">
                @if (! $loop->first)<span aria-hidden="true">/</span>@endif
                @if (!empty($item['url']) && ! $loop->last)
                    <a href="{{ $item['url'] }}" class="hover:text-emerald-700">{{ $item['label'] }}</a>
                @else
                    <span aria-current="page" class="text-gray-700">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

@push('jsonld')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => collect($items)->values()->map(fn ($it, $i) => array_filter([
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $it['label'],
            'item' => $it['url'] ?? null,
        ]))->all(),
    ], JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush
