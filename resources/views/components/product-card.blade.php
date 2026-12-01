@props(['product'])

<article class="reveal group rounded-2xl border border-gray-200 overflow-hidden flex flex-col h-full bg-white transition-shadow duration-200 hover:shadow-[0_12px_32px_-16px_rgba(15,23,42,0.25)]">
    <a href="{{ route('produk.show', $product) }}" class="block aspect-square bg-gray-100 overflow-hidden">
        @if ($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" alt="Foto produk {{ $product->name }}"
                 loading="lazy" width="300" height="300"
                 class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04] motion-reduce:transition-none motion-reduce:group-hover:scale-100">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Tidak ada foto</div>
        @endif
    </a>
    <div class="p-3 sm:p-4 flex flex-col gap-1 flex-1">
        <h3 class="text-sm font-bold text-gray-900 leading-snug line-clamp-2">
            <a href="{{ route('produk.show', $product) }}" class="hover:text-brand-700 transition-colors">{{ $product->name }}</a>
        </h3>
        @if ($product->price !== null)
            <p class="text-sm font-semibold text-brand-800">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
        @endif
        @if ($product->relationLoaded('umkm') && $product->umkm)
            <p class="text-xs text-gray-500 line-clamp-1">{{ $product->umkm->name }}</p>
        @endif
    </div>
</article>
