@props(['umkm'])

<article class="reveal group rounded-2xl border border-gray-200 overflow-hidden flex flex-col h-full bg-white transition-shadow duration-200 hover:shadow-[0_12px_32px_-16px_rgba(15,23,42,0.25)]">
    <a href="{{ route('umkm.show', $umkm) }}" class="block aspect-[4/3] bg-gray-100 overflow-hidden">
        @if ($umkm->logo)
            <img src="{{ asset('storage/'.$umkm->logo) }}" alt="Foto usaha {{ $umkm->name }}"
                 loading="lazy" width="400" height="300"
                 class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04] motion-reduce:transition-none motion-reduce:group-hover:scale-100">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Tidak ada foto</div>
        @endif
    </a>
    <div class="p-4 sm:p-5 flex flex-col gap-2 flex-1">
        @if ($umkm->category)
            <span class="text-[11px] font-semibold uppercase tracking-wider text-brand-700">{{ $umkm->category->name }}</span>
        @endif
        <h3 class="font-bold text-gray-900 leading-snug text-[15px]">
            <a href="{{ route('umkm.show', $umkm) }}" class="hover:text-brand-700 transition-colors">{{ $umkm->name }}</a>
        </h3>
        <p class="text-sm text-gray-600 line-clamp-2 leading-relaxed">{{ $umkm->description ?: '—' }}</p>
        <a href="{{ route('umkm.show', $umkm) }}" class="mt-auto pt-2 text-sm font-semibold text-brand-700 hover:text-brand-800 transition-colors">Lihat detail</a>
    </div>
</article>
