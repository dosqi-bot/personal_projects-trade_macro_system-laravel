<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\MacroIndicator;
use App\Models\TradingJournal;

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
        View::composer(['layouts.app', 'pages.macro.dashboard', 'pages.journal.index'], function ($view) {
            $keyIndicators = \App\Models\MacroIndicator::orderBy('release_date', 'desc')->take(5)->get();

            // Ambil modal awal dari .env, jika tidak ada default ke 100
            $initialEquity = env('INITIAL_EQUITY', 100);

            $totalPnl = \App\Models\TradingJournal::where('status', 'closed')->sum('final_pnl');
            $currentBalance = $initialEquity + $totalPnl;

            $view->with([
                'currentBalance' => $currentBalance,
                'keyIndicators' => $keyIndicators,
                // ... (variabel lainnya)
            ]);
        });
    }
}
