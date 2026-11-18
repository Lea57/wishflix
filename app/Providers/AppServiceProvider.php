<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Model;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    // app/Providers/AppServiceProvider.php
    public function boot(): void
    {
        Model::preventLazyLoading( ! app()->isProduction()
    );
}
}
