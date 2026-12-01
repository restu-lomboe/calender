<?php

namespace Developerawam\Calender;

use Developerawam\Calender\Livewire\Calendar;
use Developerawam\Calender\Livewire\CalendarWithEvents;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class CalenderServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'calender');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        $this->registerLivewireComponents();

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/config.php' => config_path('calender.php'),
            ], 'calender-config');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/calender'),
            ], 'calender-views');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'calender-migrations');

            $this->publishes([
                __DIR__.'/../resources/dist' => public_path('vendor/calender'),
            ], 'calender-assets');
        }
    }

    /**
     * Register the package Livewire components.
     */
    private function registerLivewireComponents(): void
    {
        Livewire::component('calendar', Calendar::class);
        Livewire::component('calendar-with-events', CalendarWithEvents::class);
    }

    /**
     * Register the application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/config.php', 'calender');

        $this->app->singleton('calender', function () {
            return new Calender;
        });
    }
}
