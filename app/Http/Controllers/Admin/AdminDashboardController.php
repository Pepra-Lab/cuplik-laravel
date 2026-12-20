<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Video;
use App\Models\IklanBaris;
use App\Models\Curhat;
use App\Models\User;
use App\Models\Poll;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->user()->isAdmin()) {
            return redirect()->route('admin.articles.index');
        }

        $now = Carbon::now();
        $month = $request->query('month', $now->month);
        $year = $request->query('year', $now->year);

        $totalBerita = Article::count();
        $totalVideo = Video::count();
        $totalIklan = IklanBaris::count();
        $totalCurhat = Curhat::where('status', 'Baru')->count();
        $totalDibaca = Article::sum('dibaca');

        // Productivity matrix by Editor
        $editors = User::whereIn('role', [...User::MANAGER_ROLES, User::ROLE_REDAKTUR])->get();
        // Role Member tidak ditampilkan di dashboard.
        $writers = User::where('role', User::ROLE_REDAKTUR)->get();

        $articlesThisMonth = Article::whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month)
            ->get();

        $articlesToday = Article::whereDate('tanggal', Carbon::today())->get();
        $articlesThisYear = Article::whereYear('tanggal', $year)->get();

        $editorStats = [];
        foreach ($editors as $ed) {
            $harian = $articlesToday->where('editor_nama', $ed->name)->count();
            $bulanan = $articlesThisMonth->where('editor_nama', $ed->name)->count();
            $tahunan = $articlesThisYear->where('editor_nama', $ed->name)->count();
            // Lewati yang tidak punya berita di bulan berjalan.
            if ($bulanan === 0) {
                continue;
            }
            $editorStats[] = [
                'nama' => $ed->name,
                'peran' => $ed->role,
                'harian' => $harian,
                'bulanan' => $bulanan,
                'tahunan' => $tahunan,
            ];
        }

        $writerStats = [];
        foreach ($writers as $wr) {
            $harian = $articlesToday->where('penulis_nama', $wr->name)->count();
            $bulanan = $articlesThisMonth->where('penulis_nama', $wr->name)->count();
            $tahunan = $articlesThisYear->where('penulis_nama', $wr->name)->count();
            // Lewati yang tidak punya berita di bulan berjalan.
            if ($bulanan === 0) {
                continue;
            }
            $writerStats[] = [
                'nama' => $wr->name,
                'peran' => $wr->role,
                'harian' => $harian,
                'bulanan' => $bulanan,
                'tahunan' => $tahunan,
            ];
        }

        // ===== Data grafik (ApexCharts) =====
        // 1) Berita per hari, 30 hari terakhir (tidak terpengaruh filter bulan/tahun)
        $startDate = Carbon::today()->subDays(29);
        $perHari = DB::table('articles')
            ->whereDate('tanggal', '>=', $startDate->toDateString())
            ->whereDate('tanggal', '<=', Carbon::today()->toDateString())
            ->groupBy('tanggal')
            ->selectRaw('tanggal as d, count(*) as total')
            ->pluck('total', 'd');

        $chartHarianLabels = [];
        $chartHarianData = [];
        for ($i = 0; $i < 30; $i++) {
            $day = $startDate->copy()->addDays($i);
            $chartHarianLabels[] = $day->format('d M');
            $chartHarianData[] = (int) ($perHari[$day->toDateString()] ?? 0);
        }

        // 3) Berita per kategori pada bulan & tahun yang dipilih
        $kategoriNama = Category::pluck('nama', 'id');
        $perKategori = $articlesThisMonth
            ->groupBy('category_id')
            ->map(fn ($items) => $items->count())
            ->sortDesc()
            ->take(10);
        $chartKategoriLabels = $perKategori->keys()->map(fn ($id) => $kategoriNama[$id] ?? 'Tanpa Kategori')->values()->all();
        $chartKategoriData = $perKategori->values()->all();

        // 5) Produktivitas editor/redaktur pada bulan & tahun yang dipilih
        $editorSorted = collect($editorStats)->sortByDesc('bulanan')->take(10)->values();
        $chartEditorLabels = $editorSorted->pluck('nama')->all();
        $chartEditorData = $editorSorted->pluck('bulanan')->all();

        $recentArticles = Article::with('category')->latest('tanggal')->take(5)->get();
        $popularArticles = Article::with('category')->orderByDesc('dibaca')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBerita',
            'totalVideo',
            'totalIklan',
            'totalCurhat',
            'totalDibaca',
            'editorStats',
            'writerStats',
            'recentArticles',
            'popularArticles',
            'month',
            'year',
            'chartHarianLabels',
            'chartHarianData',
            'chartKategoriLabels',
            'chartKategoriData',
            'chartEditorLabels',
            'chartEditorData'
        ));
    }
}
