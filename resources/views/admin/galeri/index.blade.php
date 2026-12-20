@extends('layouts.admin')

@section('title', 'Kelola Galeri Cuplik')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="bg-white dark:bg-[#121914] p-5 rounded-xl border border-gray-200 dark:border-zinc-800 shadow-sm h-fit space-y-4">
        <div>
            <h2 class="text-sm font-extrabold text-gray-900 dark:text-white">Tambah Foto Galeri</h2>
            <p class="text-xs text-gray-400">Foto otomatis diubah ke WebP supaya hemat storage</p>
        </div>

        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="judul" required class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#008a24]">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Keterangan</label>
                <input type="text" name="keterangan" class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#008a24]">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                <select name="category_id" class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#008a24]"><option value="">— Tanpa kategori —</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->nama }}</option>@endforeach</select>
            </div>
            <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#008a24]">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Tampil</label>
                <select name="tampil" class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#008a24]"><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select>
            </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Foto (JPG/PNG/WEBP, maks 5 MB) <span class="text-red-500">*</span></label>
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" required class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#008a24]">
            </div>
            @foreach(['judul','gambar','tanggal','category_id'] as $f)
                @error($f) <span class="text-[11px] text-red-500 block">{{ $message }}</span> @enderror
            @endforeach
            <button type="submit" class="w-full py-2 bg-[#008a24] hover:bg-[#006f1c] text-white font-bold text-xs rounded-lg transition-colors shadow-sm">Simpan Foto</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white dark:bg-[#121914] rounded-xl border border-gray-200 dark:border-zinc-800 shadow-sm overflow-hidden flex flex-col">
        <div class="p-5 border-b border-gray-200 dark:border-zinc-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="text-sm font-extrabold text-gray-900 dark:text-white">Daftar Foto Galeri</h2>
            <form method="GET" action="{{ route('admin.galeri.index') }}" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari foto..." class="px-3 py-1.5 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-xs text-gray-800 dark:text-gray-200 focus:outline-none">
                <button type="submit" class="px-3 py-1.5 bg-gray-900 dark:bg-zinc-700 text-white rounded-lg text-xs font-bold">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto flex-1">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 dark:bg-zinc-800/60 text-gray-500 font-bold border-b border-gray-200 dark:border-zinc-800 uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 w-20">Foto</th>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-center">Tampil</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-zinc-800">
                    @forelse($galeris as $g)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="px-4 py-3">
                                <div class="w-16 h-11 bg-gray-900 rounded overflow-hidden">
                                    <img src="{{ $g->gambar_url }}" alt="" loading="lazy" class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="px-4 py-3 font-bold text-gray-900 dark:text-white">
                                <span class="line-clamp-2">{{ $g->judul }}</span>
                                @if($g->keterangan)<span class="block text-[10px] font-normal text-gray-400 line-clamp-1">{{ $g->keterangan }}</span>@endif
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ $g->category->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                @if($g->tampil === 'Ya')<span class="badge-status-ok">Ya</span>@else<span class="badge-status-no">Tidak</span>@endif
                            </td>
                            <td class="px-4 py-3 text-gray-400 whitespace-nowrap">{{ $g->tanggal ? $g->tanggal->format('d/m/Y') : '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" onclick="openEditGaleri(this)"
                                        data-id="{{ $g->id }}" data-judul="{{ $g->judul }}" data-ket="{{ $g->keterangan }}"
                                        data-kat="{{ $g->category_id }}" data-tgl="{{ $g->tanggal ? $g->tanggal->format('Y-m-d') : '' }}" data-tampil="{{ $g->tampil }}"
                                        class="px-2 py-1 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:text-[#008a24] bg-gray-50 dark:bg-zinc-800 rounded border border-gray-200 dark:border-zinc-700">Edit</button>
                                    <form action="{{ route('admin.galeri.destroy', $g) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:text-red-600 bg-gray-50 dark:bg-zinc-800 rounded border border-gray-200 dark:border-zinc-700">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada foto di galeri.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($galeris->hasPages())
            <div class="p-4 border-t border-gray-200 dark:border-zinc-800">{{ $galeris->links() }}</div>
        @endif
    </div>
</div>

<div id="editGaleriModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white dark:bg-[#121914] rounded-xl border border-gray-200 dark:border-zinc-800 shadow-xl max-w-md w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-100 dark:border-zinc-800 pb-3">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white">Edit Foto Galeri</h3>
            <button type="button" onclick="closeEditGaleri()" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
        <form id="editGaleriForm" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Judul <span class="text-red-500">*</span></label>
                <input type="text" id="egJudul" name="judul" required class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#008a24]">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Keterangan</label>
                <input type="text" id="egKet" name="keterangan" class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#008a24]">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                <select id="egKat" name="category_id" class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#008a24]"><option value="">— Tanpa kategori —</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->nama }}</option>@endforeach</select>
            </div>
            <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" id="egTgl" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#008a24]">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Tampil</label>
                <select id="egTampil" name="tampil" class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#008a24]"><option value="Ya">Ya</option><option value="Tidak">Tidak</option></select>
            </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Ganti Foto (kosongkan jika tidak diganti)</label>
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#008a24]">
            </div>
            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditGaleri()" class="px-4 py-2 bg-gray-100 dark:bg-zinc-800 text-gray-700 dark:text-gray-300 rounded-lg text-xs font-bold">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#008a24] hover:bg-[#006f1c] text-white rounded-lg text-xs font-bold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openEditGaleri(btn) {
        var d = btn.dataset;
        document.getElementById('editGaleriForm').action = '/admin/galeri/' + d.id;
        document.getElementById('egJudul').value = d.judul || '';
        document.getElementById('egKet').value = d.ket || '';
        document.getElementById('egKat').value = d.kat || '';
        document.getElementById('egTgl').value = d.tgl || '';
        document.getElementById('egTampil').value = d.tampil || 'Ya';
        document.getElementById('editGaleriModal').classList.remove('hidden');
    }
    function closeEditGaleri() {
        document.getElementById('editGaleriModal').classList.add('hidden');
    }
</script>
@endpush
@endsection
