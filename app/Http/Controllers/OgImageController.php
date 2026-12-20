<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Membuat gambar preview (og:image) berformat JPEG 1200x630 dari foto artikel.
 *
 * Kenapa perlu: foto artikel disimpan sebagai WebP dengan ukuran asli, sedangkan
 * WhatsApp/Facebook/Telegram lebih andal membaca JPEG ukuran kecil (< 300 KB).
 * Hasil konversi di-cache di storage/app/og, jadi hanya dibuat sekali per artikel.
 */
class OgImageController extends Controller
{
    private const WIDTH = 1200;
    private const HEIGHT = 630;
    private const QUALITY = 80;
    private const MAX_PIXELS = 40_000_000;

    public function show(string $slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();

        $source = $article->seoImageSource();
        if (! $source) {
            return $this->fallback();
        }

        $dir = storage_path('app/og');
        $file = $dir . '/' . $article->id . '-' . md5($source . '|' . $article->updated_at) . '.jpg';

        if (! is_file($file)) {
            $jpeg = $this->buildJpeg($source);
            if ($jpeg === null) {
                return $this->fallback();
            }

            File::ensureDirectoryExists($dir);
            // Hapus versi lama artikel ini supaya folder tidak menumpuk.
            foreach (glob($dir . '/' . $article->id . '-*.jpg') ?: [] as $old) {
                @unlink($old);
            }
            file_put_contents($file, $jpeg);
        }

        return response()->file($file, [
            'Content-Type'  => 'image/jpeg',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /** Kalau foto tidak ada / gagal diproses, tampilkan logo supaya preview tetap bergambar. */
    private function fallback()
    {
        return response()->file(public_path('assets/logo-solid.png'), [
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    private function loadSource(string $source): ?string
    {
        if (Str::startsWith($source, ['http://', 'https://'])) {
            $ctx = stream_context_create(['http' => ['timeout' => 8, 'user_agent' => 'CuplikOgImage/1.0']]);
            $data = @file_get_contents($source, false, $ctx);

            return $data === false ? null : $data;
        }

        $path = public_path(ltrim($source, '/'));

        return is_file($path) ? file_get_contents($path) : null;
    }

    private function buildJpeg(string $source): ?string
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagejpeg')) {
            return null;
        }

        $data = $this->loadSource($source);
        if ($data === null) {
            return null;
        }

        $info = @getimagesizefromstring($data);
        if (! $info || $info[0] < 1 || $info[1] < 1 || ($info[0] * $info[1]) > self::MAX_PIXELS) {
            return null;
        }

        $src = @imagecreatefromstring($data);
        unset($data);
        if (! $src) {
            return null;
        }

        [$sw, $sh] = [imagesx($src), imagesy($src)];

        // "Cover": isi penuh 1200x630, potong bagian lebih di tengah.
        $scale = max(self::WIDTH / $sw, self::HEIGHT / $sh);
        $cw = (int) round(self::WIDTH / $scale);
        $ch = (int) round(self::HEIGHT / $scale);
        $cx = (int) floor(($sw - $cw) / 2);
        $cy = (int) floor(($sh - $ch) / 2);

        $dst = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        // Latar putih untuk PNG/WebP transparan (JPEG tidak mengenal transparansi).
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, $cx, $cy, self::WIDTH, self::HEIGHT, $cw, $ch);
        imagedestroy($src);

        ob_start();
        imagejpeg($dst, null, self::QUALITY);
        $jpeg = ob_get_clean();
        imagedestroy($dst);

        return $jpeg ?: null;
    }
}
