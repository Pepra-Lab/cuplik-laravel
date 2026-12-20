<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Galeri extends Model
{
    protected $table = 'galeris';

    protected $fillable = [
        'judul',
        'gambar',
        'keterangan',
        'category_id',
        'tanggal',
        'tampil',
        'legacy_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * URL gambar. Path relatif di-encode per segmen karena nama file lama bisa memuat
     * karakter seperti "#" atau "&" yang merusak URL kalau tidak di-encode.
     */
    public function getGambarUrlAttribute(): ?string
    {
        $value = $this->getRawOriginal('gambar');

        if (! $value) {
            return null;
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        $path = implode('/', array_map('rawurlencode', explode('/', ltrim($value, '/'))));

        return asset($path);
    }
}
