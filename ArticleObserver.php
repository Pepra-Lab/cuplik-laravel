<?php

namespace App\Observers;

use App\Models\Article;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\ArticlePublished;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class ArticleObserver
{
    public function created(Article $article): void
    {
        if ($article->status === 'Terbit') {
            $this->notifyMembers($article);
        }
    }

    public function updated(Article $article): void
    {
        if ($article->wasChanged('status') && $article->status === 'Terbit') {
            $this->notifyMembers($article);
        }
    }

    private function notifyMembers(Article $article): void
    {
        // Admin bisa mematikan notifikasi email lewat Pengaturan > Profil Situs.
        if (!Setting::current()->notifikasi_artikel_aktif) {
            return;
        }

        // Dijalankan SETELAH respons dikirim ke browser, jadi form simpan berita
        // tidak lagi menunggu pengiriman email. Kegagalan email (mis. kuota Gmail
        // habis) juga tidak boleh membuat penyimpanan berita error.
        dispatch(function () use ($article) {
            try {
                User::where('role', User::ROLE_MEMBER)
                    ->where('status', User::STATUS_ACTIVE)
                    ->select(['id', 'name', 'email'])
                    ->chunkById(100, function ($members) use ($article) {
                        Notification::send($members, new ArticlePublished($article));
                    });
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim notifikasi berita: ' . $e->getMessage());
            }
        })->afterResponse();
    }
}
