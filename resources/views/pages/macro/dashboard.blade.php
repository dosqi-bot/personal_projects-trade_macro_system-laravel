@extends('layouts.app')

@section('content')
<div class="p-8 space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-gray-800/40 backdrop-blur-sm rounded-2xl border border-gray-700/50 p-5 card-hover">
            <div class="flex justify-between items-start">
                <div><p class="text-gray-400 text-sm font-medium">Current Equity</p><p class="text-2xl font-bold mt-1 stat-number text-emerald-400">${{ number_format($currentBalance ?? 0, 2) }}</p></div>
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center"><i class="fas fa-wallet text-emerald-400 text-lg"></i></div>
            </div>
        </div>
        <div class="bg-gray-800/40 backdrop-blur-sm rounded-2xl border border-gray-700/50 p-5 card-hover">
            <div class="flex justify-between items-start">
                <div><p class="text-gray-400 text-sm font-medium">BTC/USDT</p><p class="text-2xl font-bold mt-1 stat-number text-blue-400">76,839.7</p></div>
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center"><i class="fab fa-bitcoin text-blue-400 text-lg"></i></div>
            </div>
        </div>
        <div class="bg-gray-800/40 backdrop-blur-sm rounded-2xl border border-gray-700/50 p-5 card-hover">
            <div class="flex justify-between items-start">
                <div><p class="text-gray-400 text-sm font-medium">DXY Index</p><p class="text-2xl font-bold mt-1 stat-number text-amber-400">104.53</p></div>
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center"><i class="fas fa-dollar-sign text-amber-400 text-lg"></i></div>
            </div>
        </div>
        <div class="bg-gray-800/40 backdrop-blur-sm rounded-2xl border border-gray-700/50 p-5 card-hover">
            <div class="flex justify-between items-start">
                <div><p class="text-gray-400 text-sm font-medium">Fear & Greed</p><p class="text-2xl font-bold mt-1 stat-number text-emerald-400">Greed</p></div>
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center"><i class="fas fa-gauge-high text-emerald-400 text-lg"></i></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-gray-800/40 backdrop-blur-sm rounded-2xl border border-gray-700/50 p-5">
            <h3 class="text-white font-semibold mb-4">CPI Trends (MoM)</h3>
            <canvas id="macroChart" height="200"></canvas>
        </div>
        <div class="bg-gray-800/40 backdrop-blur-sm rounded-2xl border border-gray-700/50 p-5">
            <h3 class="text-white font-semibold mb-4 text-center">Market Sentiment</h3>
            <canvas id="sentimentChart" height="200"></canvas>
            <div class="flex justify-center gap-6 mt-4 text-xs">
                <div class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span><span class="text-gray-400">Bullish 45%</span></div>
                <div class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-yellow-500"></span><span class="text-gray-400">Neutral 30%</span></div>
                <div class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-red-500"></span><span class="text-gray-400">Bearish 25%</span></div>
            </div>
        </div>
    </div>

    <div class="bg-gray-800/40 backdrop-blur-sm rounded-2xl border border-gray-700/50 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-700/50 flex justify-between items-center">
            <h3 class="text-white font-semibold text-sm">Key Economic Indicators (Latest)</h3>
            <a href="{{ route('macro.index') }}" class="text-[10px] text-blue-400 hover:underline">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900/50 text-gray-400 text-[10px] uppercase tracking-wider">
                    <tr><th class="px-6 py-3 text-left">Indicator</th><th class="px-6 py-3 text-center">Actual</th><th class="px-6 py-3 text-center">Forecast</th><th class="px-6 py-3 text-right">Impact</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-700/30">
                    @forelse($keyIndicators ?? [] as $item)
                    @php $unit = preg_match('/MoM|Rate|Growth/i', $item->name) ? '%' : (preg_match('/Payrolls|Claims/i', $item->name) ? 'K' : ''); @endphp
                    <tr class="hover:bg-gray-700/20">
                        <td class="px-6 py-3 text-xs">{{ $item->name }}</td>
                        <td class="px-6 py-3 text-center font-mono {{ $item->impact == 'strong_usd' ? 'text-blue-400' : 'text-red-400' }}">{{ number_format($item->actual, 1) }}{{ $unit }}</td>
                        <td class="px-6 py-3 text-center text-gray-500">{{ number_format($item->forecast, 1) }}{{ $unit }}</td>
                        <td class="px-6 py-3 text-right"><span class="text-[9px] font-bold {{ $item->impact == 'strong_usd' ? 'text-blue-400' : 'text-red-400' }} uppercase">{{ str_replace('_', ' ', $item->impact) }}</span></td>
                    </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-gray-800/40 backdrop-blur-sm rounded-2xl border border-gray-700/50 p-5">
            <h3 class="text-white font-semibold text-sm mb-4">Recent Trades</h3>
            <div class="space-y-3">
                @forelse($recentTrades ?? [] as $trade)
                <div class="flex items-center justify-between p-3 rounded-xl bg-gray-900/40 hover:bg-gray-700/20 transition">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-lg {{ $trade->final_pnl > 0 ? 'bg-emerald-500/10' : 'bg-red-500/10' }} flex items-center justify-center"><i class="fas fa-chart-line {{ $trade->final_pnl > 0 ? 'text-emerald-400' : 'text-red-400' }} text-xs"></i></div>
                        <div><p class="text-sm font-medium">{{ $trade->pair }}</p><p class="text-[10px] text-gray-500">{{ $trade->created_at->format('M d, Y') }}</p></div>
                    </div>
                    <div class="text-right font-mono text-sm {{ $trade->final_pnl > 0 ? 'text-emerald-400' : 'text-red-400' }}">
                        {{ $trade->final_pnl > 0 ? '+' : '' }}${{ number_format($trade->final_pnl, 2) }}
                    </div>
                </div>
                @empty
                @endforelse
            </div>
        </div>
        <div class="bg-gradient-to-br from-blue-900/20 to-emerald-900/20 rounded-2xl border border-gray-700/50 p-5">
            <h3 class="text-white font-semibold text-sm mb-4">Next Fed Schedule</h3>
            <div class="space-y-4">
                <div class="p-3 bg-gray-900/50 rounded-xl border border-gray-800">
                    <p class="text-xs text-blue-400 font-bold mb-1">FOMC Meeting</p>
                    <p class="text-[10px] text-gray-400">Interest rate decision and economic projections.</p>
                    <div class="mt-2 flex items-center space-x-2"><i class="far fa-clock text-gray-500 text-[10px]"></i><span class="text-[10px] text-gray-500">May 1, 2026 • 14:00 EST</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection