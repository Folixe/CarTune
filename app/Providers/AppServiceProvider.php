<?php

namespace App\Providers;

use App\Models\Payment;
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
        // Reusable Admin Sidebar Notification Composer
        View::composer('layouts.admin', function ($view) {
            $pendingPaymentsCount = auth()->check() && auth()->user()->isAdmin()
                ? Payment::where('payment_status', 'waiting_verification')->count()
                : 0;

            $view->with('pendingPaymentsCount', $pendingPaymentsCount);
        });
    }
}
