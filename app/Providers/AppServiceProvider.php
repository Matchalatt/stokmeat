<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\InboundDetail;
use App\Observers\InboundDetailObserver;
use App\Models\Production;
use App\Models\ProductionOutput;
use App\Observers\ProductionObserver;
use App\Observers\ProductionOutputObserver;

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
        InboundDetail::observe(InboundDetailObserver::class);
        Production::observe(ProductionObserver::class);
        ProductionOutput::observe(ProductionOutputObserver::class);
    }
}
