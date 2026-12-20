<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Http\Middleware\EnsureCmsAccess;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'cms' => EnsureCmsAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

// Di hosting, document root (public_html) terpisah dari folder projek.
// Tanpa ini public_path() menunjuk ke <projek>/public, sehingga gambar upload
// tersimpan di tempat yang tidak bisa diakses browser (muncul gambar rusak).
$publicHtml = dirname(__DIR__, 2) . '/public_html';
if (is_file($publicHtml . '/index.php')) {
    $app->usePublicPath($publicHtml);
}

return $app;
