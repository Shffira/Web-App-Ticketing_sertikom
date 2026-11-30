<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Tanggal berbahasa Indonesia (translatedFormat).
        \Carbon\Carbon::setLocale(config('app.locale'));

        // @rupiah($angka) -> "Rp 150.000"
        Blade::directive('rupiah', fn (string $expression) =>
            "<?php echo 'Rp ' . number_format((int) ({$expression}), 0, ',', '.'); ?>"
        );

        // Deteksi N+1: lazy loading dicatat ke log (tidak membuat error) saat bukan produksi.
        Model::preventLazyLoading(! $this->app->isProduction());
        Model::handleLazyLoadingViolationUsing(function (Model $model, string $relation): void {
            logger()->warning('Lazy loading terdeteksi: '.get_class($model).'::'.$relation);
        });
    }
}
