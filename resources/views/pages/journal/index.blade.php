@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Section dengan Desain Modern -->
    <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 w-full md:w-auto">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg">
                    <i class="fas fa-book text-white text-sm"></i>
                </div>
                <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">
                    Trading Journal
                </h1>
            </div>
            <a href="{{ route('journal.create') }}" 
               class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 shadow-lg shadow-blue-500/20 w-full sm:w-auto justify-center">
                <i class="fas fa-plus text-xs"></i>
                <span>Add New Trade</span>
            </a>
        </div>
        
        <div class="bg-gradient-to-br from-gray-800/80 to-gray-900/80 backdrop-blur-sm p-4 rounded-2xl border border-gray-700 shadow-xl w-full md:w-auto">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center">
                    <i class="fas fa-chart-line text-emerald-400 text-lg"></i>
                </div>
                <div>
                    <span class="text-gray-400 text-xs uppercase tracking-wider">Current Equity</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-2xl font-mono font-bold text-emerald-400">${{ number_format($currentBalance, 2) }}</span>
                        <span class="text-xs text-gray-500">USD</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-br from-gray-800/50 to-gray-900/50 backdrop-blur-sm rounded-2xl border border-gray-700/50 p-5 hover:border-gray-600 transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center">
                    <i class="fas fa-chart-simple text-blue-400 text-lg"></i>
                </div>
                <span class="text-xs text-gray-500">{{ $journals->count() }} total</span>
            </div>
            <p class="text-gray-400 text-sm font-medium mb-1">Total Trades</p>
            <p class="text-2xl font-bold text-white">{{ $journals->count() }}</p>
        </div>

        @php
        
            $winCount = $journals->where('status', 'closed')->where('final_pnl', '>', 0)->count();
            $lossCount = $journals->where('status', 'closed')->where('final_pnl', '<', 0)->count();
            $openCount = $journals->where('status', 'active')->count();
            
            $totalClosed = $winCount + $lossCount;
            $winRate = $totalClosed > 0 ? round(($winCount / $totalClosed) * 100, 1) : 0;
        
        @endphp

        <div class="bg-gradient-to-br from-gray-800/50 to-gray-900/50 backdrop-blur-sm rounded-2xl border border-gray-700/50 p-5 hover:border-gray-600 transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center">
                    <i class="fas fa-trophy text-emerald-400 text-lg"></i>
                </div>
                <span class="text-xs text-gray-500">{{ $winCount }} won</span>
            </div>
            <p class="text-gray-400 text-sm font-medium mb-1">Win Rate</p>
            <p class="text-2xl font-bold text-emerald-400">{{ $winRate }}%</p>
        </div>

        <div class="bg-gradient-to-br from-gray-800/50 to-gray-900/50 backdrop-blur-sm rounded-2xl border border-gray-700/50 p-5 hover:border-gray-600 transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center">
                    <i class="fas fa-chart-line text-amber-400 text-lg"></i>
                </div>
                <span class="text-xs text-gray-500">{{ $openCount }} active</span>
            </div>
            <p class="text-gray-400 text-sm font-medium mb-1">Open Positions</p>
            <p class="text-2xl font-bold text-white">{{ $openCount }}</p>
        </div>

        <div class="bg-gradient-to-br from-gray-800/50 to-gray-900/50 backdrop-blur-sm rounded-2xl border border-gray-700/50 p-5 hover:border-gray-600 transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-purple-400 text-lg"></i>
                </div>
                <span class="text-xs text-gray-500">total return</span>
            </div>
                <p class="text-gray-400 text-sm font-medium mb-1">Total P&L</p>
                <p class="text-2xl font-bold {{ $totalPnl >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                    {{ $totalPnl >= 0 ? '+' : '' }}${{ number_format($totalPnl, 2) }}
                </p>
        </div>
    </div>

    <!-- Trades Table -->
    <div class="bg-gray-800/40 backdrop-blur-sm rounded-2xl overflow-hidden border border-gray-700/50 shadow-2xl">
        <div class="px-6 py-4 border-b border-gray-700/50 flex justify-between items-center">
            <div>
                <h3 class="text-white font-semibold">Trade History</h3>
                <p class="text-gray-500 text-xs mt-0.5">All your trading activities and performance</p>
            </div>
            <button onclick="window.print()" class="text-xs bg-gray-700 hover:bg-gray-600 text-gray-300 px-3 py-1.5 rounded-lg transition">
                <i class="fas fa-print mr-1"></i> Export
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-900/50 border-b border-gray-700/50">
                        <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Pair</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Entry</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">TP / SL</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Margin</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Result</th>
                    </tr>
                </thead>
               <tbody class="divide-y divide-gray-700/30">
                    @forelse($journals as $trade)
                    <tr class="hover:bg-gray-700/20 transition-all duration-200 group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <i class="fas fa-chart-simple text-blue-400 text-xs"></i>
                                </div>
                                <span class="font-bold text-white">{{ $trade->pair }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                @if($trade->type == 'long')
                                    <i class="fas fa-arrow-up text-emerald-400 text-xs"></i>
                                    <span class="text-emerald-400 font-semibold uppercase text-sm">Long</span>
                                @else
                                    <i class="fas fa-arrow-down text-red-400 text-xs"></i>
                                    <span class="text-red-400 font-semibold uppercase text-sm">Short</span>
                                @endif
                                <span class="text-gray-500 text-xs">x{{ $trade->leverage }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <span class="font-mono text-sm text-gray-300">${{ number_format($trade->entry_price, 2) }}</span>
                        </td>

                        <td class="px-6 py-4">
                            <div class="space-y-0.5">
                                <div class="flex items-center gap-1 text-xs">
                                    <i class="fas fa-bullseye text-emerald-400 text-[10px]"></i>
                                    <span class="text-gray-400">TP:</span>
                                    <span class="font-mono text-emerald-400">${{ number_format($trade->take_profit, 2) }}</span>
                                </div>
                                <div class="flex items-center gap-1 text-xs">
                                    <i class="fas fa-shield-alt text-red-400 text-[10px]"></i>
                                    <span class="text-gray-400">SL:</span>
                                    <span class="font-mono text-red-400">${{ number_format($trade->stop_loss, 2) }}</span>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <span class="font-mono text-sm text-gray-300">${{ number_format($trade->margin, 2) }}</span>
                        </td>

                        <td class="px-6 py-4">
                            @if($trade->status == 'active')
                                <a href="{{ route('journal.edit', $trade->id) }}" 
                                class="inline-flex items-center gap-2 bg-red-500/20 text-red-400 px-3 py-1 rounded-lg hover:bg-red-500/30 transition-all group">
                                    <i class="fas fa-times-circle text-[10px] group-hover:rotate-90 transition-transform"></i>
                                    <span class="text-[10px] font-bold uppercase tracking-wider">Active</span>
                                </a>
                            @else
                                <div class="inline-flex items-center gap-2 bg-emerald-500/10 text-emerald-400 px-3 py-1 rounded-lg">
                                    <i class="fas fa-check-circle text-[10px]"></i>
                                    <span class="text-[10px] font-bold uppercase tracking-wider">Closed</span>
                                </div>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if($trade->final_pnl !== null)
                                <div class="flex items-center gap-1.5">
                                    <i class="fas {{ $trade->final_pnl >= 0 ? 'fa-arrow-trend-up text-emerald-400' : 'fa-arrow-trend-down text-red-400' }} text-xs"></i>
                                    <span class="font-bold font-mono {{ $trade->final_pnl >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                                        {{ $trade->final_pnl >= 0 ? '+' : '' }}${{ number_format($trade->final_pnl, 2) }}
                                    </span>
                                </div>
                            @else
                                <span class="text-gray-600 text-sm">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Optional: Table Footer with pagination info -->
        @if($journals->count() > 0)
        <div class="px-6 py-4 border-t border-gray-700/50 flex justify-between items-center text-xs text-gray-500">
            <span>Showing {{ $journals->count() }} {{ Str::plural('trade', $journals->count()) }}</span>
            <div class="flex gap-2">
                <i class="fas fa-chevron-left hover:text-gray-300 cursor-pointer transition"></i>
                <i class="fas fa-chevron-right hover:text-gray-300 cursor-pointer transition"></i>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .bg-gray-800\/40, .bg-gradient-to-br {
        animation: slideIn 0.3s ease-out;
    }
    
    tr {
        transition: all 0.2s ease;
    }
    
    tbody tr:hover {
        background: rgba(55, 65, 81, 0.2);
    }
</style>
@endsection