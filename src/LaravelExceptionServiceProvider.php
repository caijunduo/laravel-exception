<?php

namespace Caijunduo\LaravelException;

use Illuminate\Support\ServiceProvider;

class LaravelExceptionServiceProvider extends ServiceProvider
{
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/laravel-exception.php' => config_path('laravel-exception.php'),
            ]);
        }
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'caijunduo/laravel-exception');
        dd(1);
    }
}
