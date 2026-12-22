<?php

namespace App\Providers;

use App\Models\Loan;
use Illuminate\Support\Facades\Schema;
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
        View::composer('layouts.sidebar', function ($view) {
            $pending = 0;

            if (auth()->check() && class_exists(Loan::class) && Schema::hasTable('loans')) {
                $pending = Loan::where('status', Loan::STATUS_MENUNGGU)->count();
            }

            $view->with('pendingLoans', $pending);
        });
    }
}
