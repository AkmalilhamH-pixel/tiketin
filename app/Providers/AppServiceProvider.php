<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        // pemakaian di Blade: @rp($angka)  ->  Rp 1.125.000
        Blade::directive('rp', fn ($e) => "<?php echo 'Rp '.number_format($e, 0, ',', '.'); ?>");
    }
}
