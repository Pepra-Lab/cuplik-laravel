@extends('layouts.app')

@section('title', 'Galeri Foto — CuplikCom')

@section('content')
<div class="space-y-8">

    <div class="bg-zinc-950 text-white rounded-xl p-6 sm:p-8 border border-zinc-800">
        <span class="text-xs font-bold uppercase tracking-wider text-[#008a24]">Saluran Multimedia</span>
        <h1 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-white mt-2">Galeri Foto Cuplik</h1>
        <p class="text-xs text-gray-400 mt-1">Kumpulan foto peristiwa dan kegiatan dari seputar Pantura.</p>
    </div>

    @if($galeris->count())
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($galeris as $g)
                <button type="button"
                        class="galeri-item group text-left bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-xl p-2.5 hover:shadow-md transition-all"
                        data-src="{{ $g->gambar_url }}" data-judul="{{ $g->judul }}" data-ket="{{ $g->keterangan }}">
                    <div class="aspect-[4/3] bg-zinc-800 rounded-lg overflow-hidden">
                        <img src="{{ $g->gambar_url }}" alt="{{ $g->judul }}" loading="lazy"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="pt-2 space-y-0.5">
                        @if($g->category)
                            <div class="text-[10px] font-bold uppercase text-[#008a24]">{{ $g->category->nama }}</div>
                        @endif
                        <h3 class="font-bold text-xs leading-snug line-clamp-2 text-gray-900 dark:text-gray-100">{{ $g->judul }}</h3>
                        @if($g->tanggal)
                            <div class="text-[11px] text-gray-400">{{ $g->tanggal->format('d/m/Y') }}</div>
                        @endif
                    </div>
                </button>
            @endforeach
        </div>

        <div class="pt-2">{{ $galeris->links() }}</div>
    @else
        <div class="text-center text-sm text-gray-400 py-16">Belum ada foto di galeri.</div>
    @endif
</div>

<div id="galeriLightbox" class="fixed inset-0 z-50 hidden bg-black/90 items-center justify-center p-4">
    <button type="button" id="galeriTutup" class="absolute top-4 right-5 text-white text-3xl leading-none" aria-label="Tutup">&times;</button>
    <figure class="max-w-4xl w-full text-center">
        <img id="galeriBesar" src="" alt="" class="max-h-[78vh] mx-auto rounded-lg">
        <figcaption class="mt-3 text-white">
            <div id="galeriJudul" class="font-bold text-sm"></div>
            <div id="galeriKet" class="text-xs text-gray-300 mt-1"></div>
        </figcaption>
    </figure>
</div>

<script>
    (function () {
        var box = document.getElementById('galeriLightbox');
        var img = document.getElementById('galeriBesar');
        function tutup() { box.classList.add('hidden'); box.classList.remove('flex'); img.src = ''; }
        document.querySelectorAll('.galeri-item').forEach(function (el) {
            el.addEventListener('click', function () {
                img.src = el.dataset.src;
                document.getElementById('galeriJudul').textContent = el.dataset.judul || '';
                document.getElementById('galeriKet').textContent = el.dataset.ket || '';
                box.classList.remove('hidden');
                box.classList.add('flex');
            });
        });
        document.getElementById('galeriTutup').addEventListener('click', tutup);
        box.addEventListener('click', function (e) { if (e.target === box) tutup(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(); });
    })();
</script>
@endsection
