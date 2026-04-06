<?php

namespace Developerawam\Calender;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Developerawam\Calender\Livewire\Calendar;
use Developerawam\Calender\Livewire\CalendarWithEvents;
use Developerawam\Calender\Calender;

class CalenderServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     */
    public function boot()
    {
        /*
         * Optional methods to load your package assets
         */
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'calender');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'calender');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        // $this->loadRoutesFrom(__DIR__.'/routes.php');

        // Register Livewire components using multiple methods
        $this->registerLivewireComponents();

        // Also try namespace-based discovery for Livewire 4+
        $this->registerLivewireNamespace();

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/config.php' => config_path('calender.php'),
            ], 'calender-config');

            // Publishing the views.
            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/calender'),
            ], 'calender-views');

            // Publishing migrations
            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'calender-migrations');

            // Publishing assets.
            /*$this->publishes([
                __DIR__.'/../resources/assets' => public_path('vendor/calender'),
            ], 'assets');*/

            // Publishing the translation files.
            /*$this->publishes([
                __DIR__.'/../resources/lang' => resource_path('lang/vendor/calender'),
            ], 'lang');*/

            // Registering package commands.
            // $this->commands([]);
        }
    }

    /**
     * Register Livewire components
     */
    private function registerLivewireComponents()
    {
        try {
            // Log registration attempt
            error_log('Registering Livewire components for calender package...');

            // Register components with simple names for direct discovery
            Livewire::component('calendar', Calendar::class);
            Livewire::component('calendar-with-events', CalendarWithEvents::class);

            error_log('✅ Livewire components registered successfully!');
        } catch (\Exception $e) {
            // Log error if Livewire not available
            error_log('❌ Failed to register Livewire components: ' . $e->getMessage());
            if (class_exists('Illuminate\Support\Facades\Log')) {
                \Illuminate\Support\Facades\Log::warning('Failed to register Livewire components: ' . $e->getMessage());
            }
        }
    }

    /**
     * Register Livewire components using namespace discovery (Livewire 4+)
     */
    private function registerLivewireNamespace()
    {
        try {
            error_log('Attempting Livewire namespace discovery...');

            if (method_exists(Livewire::class, 'componentNamespace')) {
                Livewire::componentNamespace('Developerawam\\Calender\\Livewire')
                    ->prefix('calender::')
                    ->register();

                error_log('✅ Livewire namespace discovery successful!');
            }
        } catch (\Exception $e) {
            error_log('ℹ️ Namespace discovery not available or failed: ' . $e->getMessage());
        }
    }

    /**
     * Register the application services.
     */
    public function register()
    {
        // Automatically apply the package configuration
        $this->mergeConfigFrom(__DIR__.'/../config/config.php', 'calender');

        // Register the main class to use with the facade
        $this->app->singleton('calender', function () {
            return new Calender;
        });
    }
}
