<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menu INDEX (semua berita terbaru):
 * 1. Index database supaya daftar berita tetap cepat saat artikel sudah banyak.
 * 2. Kategori "Beranda" (sisa impor menu lama) disembunyikan dari home & navbar.
 *
 * Aman dijalankan ulang: kalau index sudah ada, errornya diabaikan.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->tambahIndex('articles_status_tanggal_id_idx', ['status', 'tanggal', 'id']);
        $this->tambahIndex('articles_cat_status_tanggal_idx', ['category_id', 'status', 'tanggal']);

        // Hanya menyembunyikan, tidak menghapus: artikelnya tetap aman dan tampil di INDEX.
        DB::table('categories')->where('nama', 'Beranda')->update(['tampil' => 'Tidak']);
    }

    public function down(): void
    {
        $this->hapusIndex('articles_status_tanggal_id_idx');
        $this->hapusIndex('articles_cat_status_tanggal_idx');

        DB::table('categories')->where('nama', 'Beranda')->update(['tampil' => 'Ya']);
    }

    private function tambahIndex(string $nama, array $kolom): void
    {
        try {
            Schema::table('articles', function (Blueprint $table) use ($nama, $kolom) {
                $table->index($kolom, $nama);
            });
        } catch (QueryException $e) {
            // MySQL 1061 "Duplicate key name" / PostgreSQL "already exists": index sudah ada, lewati.
            $pesan = $e->getMessage();
            if (! str_contains($pesan, 'Duplicate key name') && ! str_contains($pesan, 'already exists')) {
                throw $e;
            }
        }
    }

    private function hapusIndex(string $nama): void
    {
        try {
            Schema::table('articles', function (Blueprint $table) use ($nama) {
                $table->dropIndex($nama);
            });
        } catch (QueryException $e) {
            // index memang tidak ada: abaikan
        }
    }
};
