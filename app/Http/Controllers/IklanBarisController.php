<?php

namespace App\Http\Controllers;

use App\Models\IklanBaris;
use App\Models\IklanKategori;
use Illuminate\Http\Request;

class IklanBarisController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = IklanKategori::orderBy('nama')->pluck('nama');
        $kategori = $request->query('kategori');
        $q = trim((string) $request->query('q', ''));

        $iklans = IklanBaris::where('status', 'Disetujui')
            ->when($kategori && $kategoris->contains($kategori), fn ($query) => $query->where('kategori', $kategori))
            ->when($q !== '', fn ($query) => $query->where('isi', 'like', '%' . addcslashes($q, '%_\\') . '%'))
            ->latest('tanggal')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $jumlahPerKategori = IklanBaris::where('status', 'Disetujui')
            ->selectRaw('kategori, count(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        return view('frontend.iklan-baris', [
            'iklans' => $iklans,
            'kategoris' => $kategoris,
            'kategoriAktif' => $kategoris->contains($kategori) ? $kategori : null,
            'q' => $q,
            'jumlahPerKategori' => $jumlahPerKategori,
        ]);
    }
}
