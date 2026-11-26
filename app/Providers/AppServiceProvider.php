<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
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
        #задание 16 "глобальные ограничения параметров" slug буквы цифры дефис подчеркивание
        Route::pattern('slug', '[a-z0-9_-]+');

        #задание 17 "глобальные ограничения параметров" id только цифры
        Route::pattern('id', '[0-9]+');
    }
}
