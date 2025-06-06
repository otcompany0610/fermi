<?php

namespace DGII\XML;

use Illuminate\Support\ServiceProvider as LaravelServiceProvider;

class ServiceProvider extends LaravelServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        $this->loadViewsFrom(
            __DIR__.'/../resources/views', 'dgii'
        );
    }
}
