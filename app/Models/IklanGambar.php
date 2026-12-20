<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class IklanGambar extends Model
{
    use BelongsToUser;

    protected $fillable = [
        'user_id',
        'judul',
        'posisi',
        'ukuran',
        'link',
        'gambar',
        'mulai',
        'selesai',
        'status',
    ];

    protected $casts = [
        'mulai' => 'date',
        'selesai' => 'date',
    ];

    /**
     * Iklan yang boleh tayang sekarang: status Tayang dan hari ini masih
     * dalam rentang tanggal mulai/selesai (kosong = tanpa batas).
     */
    public function scopeTayang(Builder $query): Builder
    {
        $hariIni = now()->toDateString();

        return $query->where('status', 'Tayang')
            ->where(fn ($w) => $w->whereNull('mulai')->orWhereDate('mulai', '<=', $hariIni))
            ->where(fn ($w) => $w->whereNull('selesai')->orWhereDate('selesai', '>=', $hariIni));
    }

    /**
     * Ambil satu iklan bergambar yang sedang tayang untuk sebuah posisi
     * (dicocokkan lewat kata pada nama posisi). Jika ada beberapa, dipilih acak
     * sehingga semua iklan mendapat giliran tayang.
     *
     * @param  string|array<int,string>  $kata    kata kunci nama posisi (salah satu cocok)
     * @param  array<int,string>         $kecuali nama posisi yang mengandung kata ini dilewati
     */
    public static function untukPosisi(string|array $kata, array $kecuali = []): ?self
    {
        $kata = (array) $kata;

        return static::tayang()
            ->whereNotNull('gambar')
            ->where('gambar', '!=', '')
            ->where(function ($q) use ($kata) {
                foreach ($kata as $k) {
                    $q->orWhere('posisi', 'like', '%' . $k . '%');
                }
            })
            ->where(function ($q) use ($kecuali) {
                foreach ($kecuali as $k) {
                    $q->where('posisi', 'not like', '%' . $k . '%');
                }
            })
            ->inRandomOrder()
            ->first();
    }

    // ===== Slot tampilan di website publik =====
    // Nama posisi di data lama berbeda-beda (mis. "News Kanan 300x138",
    // "Kiri Home Tengah 728x150", "Baner Atas Samping"), jadi tiap slot
    // mengenali beberapa kata kunci sekaligus.

    /** Banner lebar di atas beranda. */
    public static function header(): ?self
    {
        return static::untukPosisi(['Header', 'Atas']);
    }

    /** Kotak iklan di sidebar kanan (beranda, kategori, tag, pencarian, info). */
    public static function sidebar(): ?self
    {
        return static::untukPosisi(['Sidebar', 'Kanan'], ['Tengah', 'Detail']);
    }

    /** Sidebar di halaman detail berita. */
    public static function sidebarDetail(): ?self
    {
        return static::untukPosisi(['Detail Kanan', 'Sidebar', 'Kanan'], ['Tengah']);
    }

    /** Banner lebar di sela daftar berita per kategori pada beranda. */
    public static function tengah(): ?self
    {
        return static::untukPosisi(['Tengah', 'Artikel', 'Article']);
    }

    /** Iklan di dalam badan artikel. */
    public static function artikel(): ?self
    {
        return static::untukPosisi('Artikel');
    }

    /** Banner tinggi (skyscraper) di sisi kiri halaman detail berita. */
    public static function detailKiri(): ?self
    {
        return static::untukPosisi('Detail Kiri');
    }

    /**
     * Semua iklan posisi "Slide" yang sedang tayang, untuk slider di sidebar
     * (urutannya diacak tiap kunjungan agar adil).
     */
    public static function slides(int $maks = 6)
    {
        return static::tayang()
            ->whereNotNull('gambar')
            ->where('gambar', '!=', '')
            ->where('posisi', 'like', '%Slide%')
            ->inRandomOrder()
            ->take($maks)
            ->get();
    }
}
