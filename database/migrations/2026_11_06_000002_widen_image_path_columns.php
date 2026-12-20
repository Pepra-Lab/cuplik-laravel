<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Nama file gambar situs lama bisa sepanjang 255 karakter (judul berita ikut dipakai di nama file).
 * Setelah diberi awalan "images/", path-nya bisa melebihi batas varchar(255) bawaan.
 */
return new class extends Migration
{
    /** [tabel, kolom, boleh null] */
    private array $columns = [
        ['articles', 'foto', true],
        ['articles', 'foto_2', true],
        ['article_images', 'foto', false],
        ['galeris', 'gambar', false],
        ['iklan_gambars', 'gambar', true],
        ['paslons', 'foto', true],
        ['pilbups', 'gambar', true],
    ];

    public function up(): void
    {
        foreach ($this->columns as [$tabel, $kolom, $nullable]) {
            if (! Schema::hasTable($tabel) || ! Schema::hasColumn($tabel, $kolom)) {
                continue;
            }

            Schema::table($tabel, function (Blueprint $table) use ($kolom, $nullable) {
                $col = $table->string($kolom, 500);
                if ($nullable) {
                    $col->nullable();
                }
                $col->change();
            });
        }
    }

    public function down(): void
    {
        // Sengaja dikosongkan: mengecilkan kolom kembali bisa memotong path gambar yang sudah tersimpan.
    }
};
