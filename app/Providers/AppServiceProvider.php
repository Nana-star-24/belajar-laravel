<?php

namespace App\Providers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.app', function ($view) {
            if (Auth::check()) {
                $view->with('jumlahNotifikasi', Notifikasi::where('user_id', Auth::id())->belumDibaca()->count());
                $view->with('notifikasiTerbaru', Notifikasi::where('user_id', Auth::id())->latest()->take(5)->get());
            }
        });
    }
}