<?php

namespace Larukit\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use function public_path;

class LaruKitServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Tempat daftar binding service ke container kalau perlu
    }

    public function boot()
    {
        // Load views
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'larukit');

        // Register Blade components
        Blade::component('larukit::components.button', 'larukit-button');
        Blade::component('larukit::components.input', 'larukit-input');
        Blade::component('larukit::components.modal', 'larukit-modal');
        

        if ($this->app->runningInConsole()) {
            $this->commands([
                \Larukit\Console\Commands\MakeComponent::class,
            ]);
        }
    }
}
