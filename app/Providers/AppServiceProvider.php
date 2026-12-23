<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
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
        Paginator::useBootstrapFive();

        // CSS/JS statis diberi ?v=<waktu ubah file> agar cache CDN/tunnel ganti setiap file berubah.
        Blade::directive('versionedAsset', fn (string $expression): string => "<?php echo asset({$expression}).'?v='.filemtime(public_path({$expression})); ?>");
    }
}
