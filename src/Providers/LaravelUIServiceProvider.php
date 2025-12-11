<?php

namespace QuickerFaster\LaravelUI\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;

class LaravelUIServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Register package configuration
        $this->mergeConfigFrom(
            __DIR__.'/../../config/quickerfaster-ui.php', 'quickerfaster-ui'
        );
    }

    public function boot()
    {
        // Publish assets
        $this->publishes([
            __DIR__.'/../../resources/views' => resource_path('views/vendor/quickerfaster'),
            __DIR__.'/../../resources/assets' => public_path('vendor/quickerfaster'),
        ], 'quickerfaster-ui-assets');

        // Publish config
        $this->publishes([
            __DIR__.'/../../config/quickerfaster-ui.php' => config_path('quickerfaster-ui.php'),
        ], 'quickerfaster-ui-config');

        // Publish Livewire components
        $this->publishes([
            __DIR__.'/../Livewire' => app_path('Livewire/QuickerFaster'),
        ], 'quickerfaster-ui-components');


        // Load views from both locations
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'quickerfaster');
        $this->loadViewsFrom(__DIR__.'/../../resources/views/vendor/quickerfaster/laravel-ui', 'quickerfaster-ui');


        // Register Livewire components
        $this->registerLivewireComponents();

        // Register Blade components
        $this->registerBladeComponents();

        // Register commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                \QuickerFaster\LaravelUI\Console\InstallCommand::class,
            ]);
        }
    }

    protected function registerLivewireComponents()
    {
        Livewire::component('quickerfaster.counter', 
            \QuickerFaster\LaravelUI\Livewire\Counter::class);
        Livewire::component('quickerfaster.todo-list', 
            \QuickerFaster\LaravelUI\Livewire\TodoList::class);
        Livewire::component('quickerfaster.profile.update-profile', 
            \QuickerFaster\LaravelUI\Livewire\Profile\UpdateProfile::class);
        Livewire::component('quickerfaster.profile.update-password', 
            \QuickerFaster\LaravelUI\Livewire\Profile\UpdatePassword::class);
    }

    protected function registerBladeComponents()
    {
        Blade::component('quickerfaster::components.alert', 'quickerfaster-alert');
        Blade::component('quickerfaster::components.card', 'quickerfaster-card');
        Blade::component('quickerfaster::components.modal', 'quickerfaster-modal');
    }
}