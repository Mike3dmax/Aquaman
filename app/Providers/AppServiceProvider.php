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
        Route::bind('request', fn($value) => DB::table('requests')->where('id', $value)->first());
        Route::bind('announcement', fn($value) => DB::table('announcements')->where('id', $value)->first());
        Route::bind('documentType', fn($value) => DB::table('document_types')->where('id', $value)->first());
    }
}
