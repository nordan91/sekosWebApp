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
        \Illuminate\Support\Facades\RateLimiter::for('ai-generator', function (\Illuminate\Http\Request $request) {
            return \Illuminate\Cache\RateLimiting\Limit::perHour(10)
                ->by($request->user()?->user_id ?: $request->ip())
                ->response(function () {
                    return back()->with('error', 'Batas maksimal pembuatan resep AI adalah 10 kali per jam untuk menghindari penimbunan database.');
                });
        });

        \Illuminate\Support\Facades\RateLimiter::for('ai-planner', function (\Illuminate\Http\Request $request) {
            return \Illuminate\Cache\RateLimiting\Limit::perHour(10)
                ->by($request->user()?->user_id ?: $request->ip())
                ->response(function () {
                    return back()->with('error', 'Batas maksimal penyusunan jadwal makan AI adalah 10 kali per jam untuk menghindari penimbunan database.');
                });
        });
    }
}
