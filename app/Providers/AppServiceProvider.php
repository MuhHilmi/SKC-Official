<?php

namespace App\Providers;

use App\Models\BlogPost;
use App\Models\Galeri;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Sediakan artikel terbaru yang sudah dipublikasikan untuk section
        // "Berita Terbaru" di halaman utama (skc-official).
        View::composer('skc-official', function ($view) {
            $view->with(
                'latestPost',
                BlogPost::published()->latest('published_at')->first()
            )->with(
                'latestGaleri',
                Galeri::latest()->take(3)->get()
            );
        });
    }
}
