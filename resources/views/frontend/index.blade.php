@extends('layouts.app')

@section('title', 'Index — Semua Berita Terbaru — CuplikCom')

@section('content')
<div class="space-y-8">

    <div class="bg-gray-50 dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-xl p-6 sm:p-8">
        <span class="px-2.5 py-1 rounded text-[10px] font-extrabold bg-[#d60000] text-white uppercase inline-block mb-1.5 shadow-xs">
            Semua Kanal
        </span>
        <h1 class="text-2xl sm:text-3xl font-black text-gray-900 dark:text-white uppercase tracking-tight">Index</h1>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
            Kumpulan seluruh berita terbaru dari semua kanal, diurutkan dari yang paling baru.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <div class="lg:col-span-8 space-y-6">
            @if($articles->isNotEmpty())
                <div id="index-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @include('frontend.partials.index-items', ['articles' => $articles])
                </div>

                @if($articles->hasMorePages())
                    <div class="pt-4 text-center">
                        {{-- Link biasa (?page=2): tetap jalan tanpa JavaScript dan ramah mesin pencari. --}}
                        <a id="index-more" href="{{ $articles->nextPageUrl() }}"
                           class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg bg-[#008a24] hover:bg-[#006e1c] text-white text-xs font-extrabold uppercase tracking-wide transition-colors">
                            <span id="index-more-text">Muat Berita Lainnya</span>
                        </a>
                    </div>
                @endif

                @if($articles->currentPage() > 1)
                    <div class="text-center pt-2">
                        <a href="{{ route('index') }}" class="text-xs font-bold text-gray-500 hover:text-[#d60000]">← Kembali ke berita terbaru</a>
                    </div>
                @endif
            @else
                <div class="bg-gray-50 dark:bg-zinc-900 rounded-xl p-12 text-center text-gray-500 text-xs border border-gray-200 dark:border-zinc-800">
                    <p>Belum ada berita.</p>
                </div>
            @endif
        </div>

        <aside class="lg:col-span-4 space-y-8">

            <div class="bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-xl p-5 space-y-4 shadow-sm">
                <div class="flex items-center gap-2 border-b border-gray-100 dark:border-zinc-800 pb-2">
                    <div class="flex items-center gap-1">
                        <div class="w-1.5 h-4 bg-[#d60000] rounded-xs"></div>
                        <div class="w-1.5 h-4 bg-[#008a24] rounded-xs"></div>
                    </div>
                    <h3 class="text-sm font-black uppercase tracking-wider text-gray-900 dark:text-white">Topik Hangat</h3>
                </div>
                <div class="space-y-2">
                    @foreach($topikHangat as $rank => $tt)
                        <a href="{{ route('tag.show', $tt->slug) }}" class="flex items-center justify-between p-2 rounded-lg bg-gray-50 dark:bg-zinc-800/80 border border-gray-200/80 dark:border-zinc-700/80 hover:border-[#008a24] transition-colors group">
                            <div class="flex items-center gap-2.5">
                                <span class="text-xs font-black {{ $rank % 2 === 0 ? 'text-[#d60000]' : 'text-[#008a24]' }}">0{{ $rank + 1 }}</span>
                                <span class="text-xs font-bold text-gray-800 dark:text-gray-200 group-hover:text-[#d60000] transition-colors">#{{ $tt->nama }}</span>
                            </div>
                            <span class="text-[10px] text-gray-400">{{ $tt->articles_count }} berita</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="bg-gray-50 dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-xl p-4 text-center">
                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block mb-2">Space Iklan Sponsor</span>
                @if($iklanIndex && $iklanIndex->gambar)
                    <a href="{{ $iklanIndex->link ?: '#' }}" class="block max-w-[300px] mx-auto">
                        <img src="{{ asset($iklanIndex->gambar) }}" alt="{{ $iklanIndex->judul }}" loading="lazy" class="w-full h-auto rounded-lg mx-auto">
                    </a>
                @else
                    <div class="h-44 bg-zinc-100 dark:bg-zinc-800 rounded-lg flex flex-col items-center justify-center p-4 border border-dashed border-gray-300 dark:border-zinc-700">
                        <span class="text-xs font-bold text-gray-500 uppercase">Banner 300 × 250 px</span>
                        <span class="text-[10px] text-gray-400 mt-1">Advertorial &amp; Promosi</span>
                    </div>
                @endif
            </div>

            <div class="bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-xl p-5 space-y-4 shadow-sm">
                <div class="flex items-center gap-2 border-b border-gray-100 dark:border-zinc-800 pb-2">
                    <div class="flex items-center gap-1">
                        <div class="w-1.5 h-4 bg-[#d60000] rounded-xs"></div>
                        <div class="w-1.5 h-4 bg-[#008a24] rounded-xs"></div>
                    </div>
                    <h3 class="text-sm font-black uppercase tracking-wider text-gray-900 dark:text-white">Paling Populer</h3>
                </div>
                <div class="divide-y divide-gray-100 dark:divide-zinc-800">
                    @foreach($beritaPopuler as $rank => $pop)
                        <article class="py-3 first:pt-0 last:pb-0 flex items-start gap-3.5 group">
                            <span class="text-2xl font-black text-gray-300 dark:text-zinc-700 {{ $rank % 2 === 0 ? 'group-hover:text-[#d60000]' : 'group-hover:text-[#008a24]' }} transition-colors leading-none shrink-0 w-7">0{{ $rank + 1 }}</span>
                            <div class="space-y-1 min-w-0">
                                <div class="flex items-center gap-1.5 text-[10px] text-gray-400">
                                    @if($pop->category && strcasecmp($pop->category->nama, 'Beranda') !== 0)
                                        <span class="font-extrabold {{ $rank % 2 === 0 ? 'text-[#d60000]' : 'text-[#008a24]' }} uppercase">{{ $pop->category->nama }}</span>
                                        <span>·</span>
                                    @endif
                                    <span>{{ number_format($pop->dibaca) }} dibaca</span>
                                </div>
                                <h4 class="font-bold text-xs leading-snug line-clamp-2 text-gray-900 dark:text-white group-hover:text-[#d60000] transition-colors">
                                    <a href="{{ route('article.show', $pop->slug) }}">{{ $pop->judul }}</a>
                                </h4>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
(function () {
    var btn  = document.getElementById('index-more');
    var grid = document.getElementById('index-grid');
    if (!btn || !grid) return;
    var label = document.getElementById('index-more-text');
    var busy = false;

    btn.addEventListener('click', function (e) {
        e.preventDefault();
        if (busy) return;
        busy = true;
        label.textContent = 'Memuat...';

        fetch(btn.getAttribute('href'), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
        .then(function (data) {
            grid.insertAdjacentHTML('beforeend', data.html);
            if (data.hasMore && data.nextUrl) {
                btn.setAttribute('href', data.nextUrl);
                label.textContent = 'Muat Berita Lainnya';
                busy = false;
            } else {
                btn.parentNode.remove(); // sudah habis
            }
        })
        .catch(function () {
            // Gagal (jaringan/server): buka halaman berikutnya seperti link biasa.
            window.location.href = btn.getAttribute('href');
        });
    });
})();
</script>
@endsection