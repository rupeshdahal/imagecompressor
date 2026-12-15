<?php

namespace App\Providers;

use Illuminate\Support\Facades\File;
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
        // Git doesn't track empty folders, so make sure the processing dirs exist.
        File::ensureDirectoryExists(storage_path('app/public/uploads'));
        File::ensureDirectoryExists(storage_path('app/temp-uploads'));
    }
}
