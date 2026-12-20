@foreach($articles as $art)
    @php
        $namaKategori = $art->category->nama ?? null;
        // Data lama hasil impor masih ada yang berkategori "Beranda": badge-nya disembunyikan.
        $tampilBadge = $namaKategori && strcasecmp($namaKategori, 'Beranda') !== 0;
    @endphp
    <article class="group flex flex-col space-y-2.5">

        <div class="img-zoom-wrap aspect-[16/10] bg-gray-100 dark:bg-zinc-800 rounded-lg overflow-hidden">
            <a href="{{ route('article.show', $art->slug) }}" class="block w-full h-full">
                @if($art->foto || $art->foto_2)
                    <img src="{{ $art->foto ?: $art->foto_2 }}" alt="{{ $art->judul }}"
                         loading="lazy" decoding="async" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400 font-bold text-2xl">
                        {{ strtoupper(substr($namaKategori ?: 'C', 0, 1)) }}
                    </div>
                @endif
            </a>
        </div>

        <div class="flex items-center justify-between text-xs">
            <div class="flex items-center gap-2">
                @if($tampilBadge)
                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold {{ $art->id % 2 === 1 ? 'bg-[#d60000]' : 'bg-[#008a24]' }} text-white uppercase shadow-xs">
                        {{ $namaKategori }}
                    </span>
                @endif
                <span class="text-gray-500 dark:text-gray-400 text-[11px] font-medium">{{ $art->formatted_date }}</span>
            </div>
            <span class="text-gray-400 text-[11px]">{{ $art->time_ago }}</span>
        </div>

        <h3 class="font-bold text-sm sm:text-base leading-snug line-clamp-2 text-gray-900 dark:text-white group-hover:text-[#d60000] transition-colors">
            <a href="{{ route('article.show', $art->slug) }}">{{ $art->judul }}</a>
        </h3>

        @if($art->lead)
            <p class="text-xs text-gray-600 dark:text-gray-400 line-clamp-2 leading-relaxed">{{ $art->lead }}</p>
        @endif
    </article>
@endforeach
