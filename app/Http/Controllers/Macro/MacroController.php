<?php

namespace App\Http\Controllers\Macro;

use App\Http\Controllers\Controller;
use App\Models\MacroIndicator;
use App\Models\TradingJournal;
use Illuminate\Http\Request;

class MacroController extends Controller
{
    public function dashboard()
    {
        // Data untuk Tabel Key Indicators di Dashboard V2
        $keyIndicators = \App\Models\MacroIndicator::orderBy('release_date', 'desc')->take(5)->get();

        // Data untuk Chart CPI (Trend)
        $cpiHistory = \App\Models\MacroIndicator::where('name', 'like', '%CPI (MoM)%')
            ->orderBy('release_date', 'asc')
            ->take(12)->get();

        $chartLabels = $cpiHistory->map(fn($i) => \Carbon\Carbon::parse($i->release_date)->format('M'))->toArray();
        $chartData = $cpiHistory->pluck('actual')->toArray();

        // Statistik Saldo
        $journals = \App\Models\TradingJournal::all();
        $currentBalance = 100 + $journals->sum('final_pnl');

        // PERHATIKAN: Kita arahkan ke view 'dashboard', bukan 'index'
        return view('pages.macro.dashboard', compact('keyIndicators', 'chartLabels', 'chartData', 'currentBalance'));
    }

    public function index()
    {
        // Ini khusus untuk halaman Monthly Overview (Kategori)
        $recentData = \App\Models\MacroIndicator::orderBy('release_date', 'desc')->get();

        $categories = [
            'Inflation'  => $recentData->filter(fn($i) => preg_match('/CPI|PPI|PCE/i', $i->name)),
            'Growth'     => $recentData->filter(fn($i) => preg_match('/GDP|Retail/i', $i->name)),
            'Employment' => $recentData->filter(fn($i) => preg_match('/Payroll|Jobless|Unemployment|Claims/i', $i->name)),
            'Activity'   => $recentData->filter(fn($i) => preg_match('/ISM|PMI/i', $i->name)),
        ];

        $currentBalance = 100 + \App\Models\TradingJournal::sum('final_pnl');

        return view('pages.macro.index', compact('categories', 'currentBalance'));
    }




    public function detail($slug)
    {
        // 1. Mapping slug ke nama asli di database
        $search = match ($slug) {
            'initial-claims' => 'Initial Jobless Claims',
            'cont-claims'    => 'Continuing Jobless Claims',
            'pmi'            => 'PMI',
            'retail'         => 'Retail Sales',
            'cpi'            => 'CPI',
            'ppi'            => 'PPI',
            'pce'            => 'PCE',
            'gdp'            => 'GDP',
            'nfp'            => 'Non-Farm Payrolls',
            'unemployment'   => 'Unemployment',
            default          => $slug
        };

        // 2. Ambil data indikator berdasarkan pencarian
        $indicators = MacroIndicator::where('name', 'like', '%' . $search . '%')
            ->orderBy('release_date', 'desc')
            ->paginate(15);

        // 3. HITUNG SALDO (WAJIB ADA AGAR TIDAK ERROR)
        $journals = \App\Models\TradingJournal::all();
        $currentBalance = 100 + $journals->sum('final_pnl');

        return view('pages.macro.detail', compact('indicators', 'currentBalance', 'slug'));
    }
}
