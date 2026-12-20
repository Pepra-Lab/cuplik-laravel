<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Galeri foto (padanan tabel galeri lama yang berisi gambar).
 * Galeri lama yang berisi embed video dipindahkan ke tabel videos.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('galeris')) {
            return;
        }

        Schema::create('galeris', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('gambar');
            $table->string('keterangan')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->date('tanggal')->nullable();
            $table->string('tampil')->default('Ya'); // 'Ya' / 'Tidak'
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeris');
    }
};
