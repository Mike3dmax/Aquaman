<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Route::bind('request', fn($value) => (int) $value);
        Route::bind('announcement', fn($value) => (int) $value);
        Route::bind('documentType', fn($value) => (int) $value);
    }
}
