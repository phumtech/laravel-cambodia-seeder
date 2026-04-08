<?php

namespace Phumtech\CambodiaSeeder;

use Illuminate\Support\ServiceProvider;
use Phumtech\CambodiaSeeder\Console\SeedCommand;

class CambodiaServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Migrations
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Publish data
        $this->publishes([
            __DIR__ . '/../database/data' => database_path('data/cambodia'),
        ], 'cambodia-data');

        // Register command
        if ($this->app->runningInConsole()) {
            $this->commands([
                SeedCommand::class,
            ]);
        }
    }
}