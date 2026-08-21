<?php

namespace App\Providers;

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
        // 追加：E_NOTICE（通知）レベルの警告をエラーハンドラから除外する
    error_reporting(E_ALL & ~E_NOTICE);
    }
}
