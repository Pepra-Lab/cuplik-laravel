@extends('layouts.app')

@section('title', 'Iklan Baris — CuplikCom')

@section('content')
<div class="space-y-6">

    <div class="bg-zinc-950 text-white rounded-xl p-6 sm:p-8 border border-zinc-800 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-[#008a24]">Pasang Iklan</span>
            <h1 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-white mt-2">Iklan Baris</h1>
            <p class="text-xs text-gray-400 mt-1">Jual beli, properti, kendaraan, lowongan kerja, dan lainnya dari warga Pantura.</p>
        </div>
        <a href="{{ route('info.iklan') }}" class="shrink-0 px-4 py-2.5 bg-[#008a24] hover:bg-[#d60000] text-white text-xs font-bold rounded-lg transition-colors text-center">
            Cara Pasang Iklan
        </a>
    </div>

    <!-- Filter & Pencarian -->
    <div class="bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-xl p-4 space-y-3">
        <form method="GET" action="{{ route('iklan-baris.index') }}" class="flex items-center gap-2">
            @if($kategoriAktif)
                <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
            @endif
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari isi iklan..."
                   class="flex-1 text-xs px-3 py-2.5 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-1 focus:ring-[#008a24]">
            <button type="submit" class="px-4 py-2.5 bg-[#008a24] hover:bg-[#d60000] text-white text-xs font-bold rounded-lg transition-colors">Cari</button>
        </form>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('iklan-baris.index', array_filter(['q' => $q])) }}"
               class="px-3 py-1.5 rounded-full text-[11px] font-bold border transition-colors {{ ! $kategoriAktif ? 'bg-[#008a24] text-white border-[#008a24]' : 'border-gray-200 dark:border-zinc-700 text-gray-600 dark:text-gray-300 hover:border-[#008a24]' }}">
                Semua
            </a>
            @foreach($kategoris as $k)
                <a href="{{ route('iklan-baris.index', array_filter(['kategori' => $k, 'q' => $q])) }}"
                   class="px-3 py-1.5 rounded-full text-[11px] font-bold border transition-colors {{ $kategoriAktif === $k ? 'bg-[#008a24] text-white border-[#008a24]' : 'border-gray-200 dark:border-zinc-700 text-gray-600 dark:text-gray-300 hover:border-[#008a24]' }}">
                    {{ $k }}
                    @if(($jumlahPerKategori[$k] ?? 0) > 0)
                        <span class="opacity-70">({{ $jumlahPerKategori[$k] }})</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>

    <!-- Daftar Iklan -->
    @if($iklans->count())
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($iklans as $ik)
                <article class="bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-xl p-4 space-y-2.5 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 dark:bg-amber-950 text-amber-700 dark:text-amber-300">{{ $ik->kategori }}</span>
                        <span class="text-[11px] text-gray-400">{{ $ik->tanggal ? $ik->tanggal->format('d/m/Y') : '' }}</span>
                    </div>
                    <p class="text-sm leading-relaxed text-gray-800 dark:text-gray-200 break-words">{!! nl2br(e($ik->isi)) !!}</p>
                    <div class="text-[11px] font-bold text-gray-500 dark:text-gray-400 pt-2 border-t border-gray-100 dark:border-zinc-800">
                        Pemasang: {{ $ik->pemasang }}
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pt-2">{{ $iklans->links() }}</div>
    @else
        <div class="text-center text-sm text-gray-400 py-16">
            Belum ada iklan baris{{ $kategoriAktif || $q ? ' untuk pencarian ini' : '' }}.
        </div>
    @endif

</div>
@endsection
