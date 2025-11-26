<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;

class ViewServiceProvider extends ServiceProvider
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
        // Share common data with all frontend views
        View::composer('layouts.frontend', function ($view) {
            try {
                $view->with([
                    'headerName' => Setting::getValue('name', config('app.name')),
                    'primaryColor' => Setting::getValue('primary_color', '#13a4ec'),
                ]);
            } catch (\Exception $e) {
                $view->with([
                    'headerName' => config('app.name'),
                    'primaryColor' => '#13a4ec',
                ]);
            }
        });
    }
}

