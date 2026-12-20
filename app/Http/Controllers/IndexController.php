<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\IklanGambar;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class IndexController extends Controller
{
    /** Jumlah berita per muatan. Cukup kecil agar ringan, cukup besar agar tidak terlalu sering klik. */
    private const PER_PAGE = 15;

    public function index(Request $request)
    {
        // simplePaginate: tidak menjalankan COUNT(*) sehingga tetap cepat
        // walaupun tabel berita sudah sangat besar.
        // Kolom 'isi' (longText) sengaja tidak diambil karena daftar tidak membutuhkannya.
        $articles = Article::query()
            ->select(['id', 'judul', 'slug', 'lead', 'foto', 'foto_2', 'tanggal', 'category_id'])
            ->where('status', 'Terbit')
            ->with('category:id,nama,slug')
            ->orderByDesc('tanggal')
            ->orderByDesc('id') // pemisah urutan: 'tanggal' hanya tipe date, banyak berita satu hari
            ->simplePaginate(self::PER_PAGE);

        // Permintaan AJAX dari tombol "Muat berita lainnya": kirim potongan HTML saja.
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html'    => view('frontend.partials.index-items', compact('articles'))->render(),
                'hasMore' => $articles->hasMorePages(),
                'nextUrl' => $articles->nextPageUrl(),
            ]);
        }

        // Sidebar tidak berubah tiap menit, jadi di-cache.
        // PENTING: config/cache.php memakai 'serializable_classes' => false, sehingga objek Eloquent
        // yang disimpan di cache kembali rusak. Karena itu yang di-cache hanya array biasa,
        // lalu diubah jadi objek ringan (stdClass) agar view tetap memakai $x->properti.
        $populerData = Cache::remember('index.populer_v3', 600, function () {
            return Article::query()
                ->select(['id', 'judul', 'slug', 'dibaca', 'category_id'])
                ->where('status', 'Terbit')
                ->orderByDesc('dibaca')
                ->with('category:id,nama,slug')
                ->take(5)
                ->get()
                ->map(fn ($a) => [
                    'judul'    => $a->judul,
                    'slug'     => $a->slug,
                    'dibaca'   => (int) $a->dibaca,
                    'category' => $a->category ? ['nama' => $a->category->nama] : null,
                ])
                ->all();
        });
        $beritaPopuler = collect($populerData)->map(function ($a) {
            $a['category'] = $a['category'] ? (object) $a['category'] : null;
            return (object) $a;
        });

        $topikData = Cache::remember('index.topik_v3', 600, function () {
            return Tag::withCount('articles')
                ->orderByDesc('articles_count')
                ->take(8)
                ->get()
                ->map(fn ($t) => [
                    'nama'           => $t->nama,
                    'slug'           => $t->slug,
                    'articles_count' => (int) $t->articles_count,
                ])
                ->all();
        });
        $topikHangat = collect($topikData)->map(fn ($t) => (object) $t);

        $iklanIndex = IklanGambar::where('posisi', 'like', '%Sidebar%')->where('status', 'Tayang')->first();

        return view('frontend.index', compact('articles', 'beritaPopuler', 'topikHangat', 'iklanIndex'));
    }
}