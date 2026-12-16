<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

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
        if (! $this->app->runningInConsole()) {
            try {
                if (! Schema::hasTable('sessions')) {
                    Artisan::call('migrate', ['--force' => true, '--seed' => true]);
                    Artisan::call('storage:link');
                }
            } catch (\Throwable $e) {
                // Abaikan jika gagal
            }
        }
    }
}