@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Modern Header dengan Desain Lebih Luas -->
    <div class="mb-12">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-6">
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center shadow-xl shadow-emerald-500/30">
                        <i class="fas fa-chart-line text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-white via-emerald-100 to-gray-400 bg-clip-text text-transparent">
                            Monthly Macro Overview
                        </h1>
                        <div class="flex items-center gap-3 mt-2">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-calendar-alt text-emerald-400 text-xs"></i>
                                <span class="text-gray-400 text-sm">Periode</span>
                                <span class="text-emerald-400 font-semibold text-sm bg-emerald-500/10 px-2 py-0.5 rounded">{{ now()->format('F Y') }}</span>
                            </div>
                            <div class="w-1 h-1 bg-gray-700 rounded-full"></div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-chart-simple text-blue-400 text-xs"></i>
                                <span class="text-gray-500 text-sm">Latest Economic Indicators</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Equity Card dengan Desain Premium -->
            <div class="bg-gradient-to-r from-gray-800/60 via-gray-800/40 to-gray-900/60 backdrop-blur-md px-6 py-4 rounded-2xl border border-gray-700/50 shadow-xl">
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500/20 to-teal-500/20 flex items-center justify-center">
                            <i class="fas fa-wallet text-emerald-400 text-xl"></i>
                        </div>
                        <div class="absolute -top-1 -right-1 w-3 h-3 bg-emerald-500 rounded-full animate-pulse ring-2 ring-emerald-500/30"></div>
                    </div>
                    <div>
                        <p class="text-gray-500 text-[10px] uppercase font-bold tracking-wider">Current Equity</p>
                        <div class="flex items-baseline gap-2">
                            <span class="text-2xl font-mono font-bold text-emerald-400">${{ number_format($currentBalance, 2) }}</span>
                            <span class="text-xs text-gray-500">USD</span>
                        </div>
                        <div class="flex items-center gap-1 mt-1">
                            <i class="fas fa-chart-line text-emerald-400 text-[8px]"></i>
                            <span class="text-[9px] text-emerald-400">+2.4% MTD</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards dengan Spacing Lebih Baik -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-12">
        <div class="group relative overflow-hidden bg-gray-800/40 rounded-2xl p-5 border border-gray-700/50 hover:border-gray-600 transition-all duration-300 hover:scale-[1.02]">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center">
                    <i class="fas fa-chart-line text-blue-400 text-lg"></i>
                </div>
                <i class="fas fa-chevron-right text-gray-700 text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
            </div>
            <p class="text-gray-400 text-sm mb-1">Total Indicators</p>
            <p class="text-3xl font-bold text-white">{{ collect($categories)->sum(fn($items) => $items->count()) }}</p>
            <p class="text-[10px] text-gray-600 mt-2">All categories</p>
        </div>
        
        <div class="group relative overflow-hidden bg-gray-800/40 rounded-2xl p-5 border border-gray-700/50 hover:border-emerald-500/30 transition-all duration-300 hover:scale-[1.02]">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center">
                    <i class="fas fa-arrow-up text-emerald-400 text-lg"></i>
                </div>
                <span class="text-[10px] text-emerald-400/60 bg-emerald-500/10 px-2 py-0.5 rounded-full">Bullish</span>
            </div>
            <p class="text-gray-400 text-sm mb-1">Strong USD Impact</p>
            <p class="text-3xl font-bold text-emerald-400">{{ collect($categories)->sum(fn($items) => $items->where('impact', 'strong_usd')->count()) }}</p>
            <p class="text-[10px] text-gray-600 mt-2">Positive for dollar</p>
        </div>
        
        <div class="group relative overflow-hidden bg-gray-800/40 rounded-2xl p-5 border border-gray-700/50 hover:border-red-500/30 transition-all duration-300 hover:scale-[1.02]">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-red-500/10 flex items-center justify-center">
                    <i class="fas fa-arrow-down text-red-400 text-lg"></i>
                </div>
                <span class="text-[10px] text-red-400/60 bg-red-500/10 px-2 py-0.5 rounded-full">Bearish</span>
            </div>
            <p class="text-gray-400 text-sm mb-1">Weak USD Impact</p>
            <p class="text-3xl font-bold text-red-400">{{ collect($categories)->sum(fn($items) => $items->where('impact', 'weak_usd')->count()) }}</p>
            <p class="text-[10px] text-gray-600 mt-2">Negative for dollar</p>
        </div>
        
        <div class="group relative overflow-hidden bg-gray-800/40 rounded-2xl p-5 border border-gray-700/50 hover:border-purple-500/30 transition-all duration-300 hover:scale-[1.02]">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center">
                    <i class="fas fa-layer-group text-purple-400 text-lg"></i>
                </div>
            </div>
            <p class="text-gray-400 text-sm mb-1">Data Categories</p>
            <p class="text-3xl font-bold text-white">{{ count($categories) }}</p>
            <p class="text-[10px] text-gray-600 mt-2">Macro groups</p>
        </div>
    </div>

    <!-- Macro Categories dengan Layout Accordion Style -->
    <div class="space-y-5">
        @foreach($categories as $title => $items)
        <div class="bg-gray-800/30 rounded-2xl border border-gray-700/50 overflow-hidden hover:border-gray-600 transition-all duration-300">
            <!-- Category Header - Clickable Accordion Style -->
            <div class="category-header bg-gradient-to-r from-gray-800/60 to-gray-900/60 px-6 py-4 cursor-pointer transition-all duration-300 hover:bg-gray-800/80">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500/20 to-teal-500/20 flex items-center justify-center">
                            @if($loop->index % 3 == 0)
                                <i class="fas fa-chart-simple text-emerald-400 text-lg"></i>
                            @elseif($loop->index % 3 == 1)
                                <i class="fas fa-chart-bar text-blue-400 text-lg"></i>
                            @else
                                <i class="fas fa-chart-pie text-purple-400 text-lg"></i>
                            @endif
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-white">{{ $title }}</h2>
                            <div class="flex items-center gap-3 mt-1">
                                <span class="text-[10px] text-gray-500">
                                    <i class="far fa-chart-bar mr-1"></i>{{ $items->count() }} indicators
                                </span>
                                @php
                                    $strongCount = $items->where('impact', 'strong_usd')->count();
                                    $weakCount = $items->where('impact', 'weak_usd')->count();
                                @endphp
                                @if($strongCount > 0)
                                    <span class="text-[9px] text-emerald-400">▲ {{ $strongCount }} strong</span>
                                @endif
                                @if($weakCount > 0)
                                    <span class="text-[9px] text-red-400">▼ {{ $weakCount }} weak</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="hidden sm:flex items-center gap-2 text-[10px] text-gray-500">
                            <span>Latest: {{ \Carbon\Carbon::parse($items->first()->release_date)->format('d M') }}</span>
                        </div>
                        <i class="fas fa-chevron-down text-gray-500 transition-transform duration-300 category-chevron"></i>
                    </div>
                </div>
            </div>
            
            <!-- Category Content - Toggle Panel -->
            <div class="category-content hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-900/50">
                            <tr class="text-[11px] text-gray-500 uppercase font-bold tracking-wider">
                                <th class="px-6 py-4">Economic Indicator</th>
                                <th class="px-4 py-4 text-center w-24">Actual</th>
                                <th class="px-4 py-4 text-center w-20">Forecast</th>
                                <th class="px-4 py-4 text-center w-20">Previous</th>
                                <th class="px-6 py-4 text-center w-28">Impact</th>
                             </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700/30">
                            @forelse($items as $item)
                            @php
                                $isPercentage = preg_match('/MoM|YoY|Rate|Growth|PCE|CPI|PPI|Sales/i', $item->name);
                                $isK = preg_match('/Payrolls|Claims|Initial|Continuing/i', $item->name);
                                $unit = $isPercentage ? '%' : ($isK ? 'K' : '');
                                $impactIcon = $item->impact == 'strong_usd' ? 'fa-arrow-up' : 'fa-arrow-down';
                                $impactColor = $item->impact == 'strong_usd' ? 'emerald' : 'red';
                            @endphp
                            <tr class="hover:bg-gray-700/20 transition-all duration-200">
                                <td class="px-6 py-5">
                                    <div class="space-y-1.5">
                                        <div class="font-semibold text-gray-100 text-sm">
                                            {{ $item->name }}
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <div class="flex items-center gap-1">
                                                <i class="far fa-calendar-alt text-gray-600 text-[9px]"></i>
                                                <span class="text-[10px] text-gray-500 font-mono">
                                                    {{ \Carbon\Carbon::parse($item->release_date)->format('d M Y, H:i') }} WIB
                                                </span>
                                            </div>
                                            @php
                                                $change = $item->actual - $item->previous;
                                            @endphp
                                            @if(abs($change) > 0)
                                                <div class="flex items-center gap-0.5">
                                                    <span class="text-[9px] {{ $change > 0 ? 'text-emerald-500' : 'text-red-500' }}">
                                                        {{ $change > 0 ? '↑' : '↓' }}
                                                    </span>
                                                    <span class="text-[9px] text-gray-500">
                                                        vs prev {{ number_format(abs($change), 1) }}{{ $unit }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                 </td>
                                <td class="px-4 py-5">
                                    <div class="flex flex-col items-center">
                                        <div class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-{{ $impactColor }}-500/10">
                                            <i class="fas {{ $impactIcon }} text-{{ $impactColor }}-400 text-[9px]"></i>
                                            <span class="font-mono font-bold text-sm text-{{ $impactColor }}-400">
                                                {{ number_format($item->actual, 1) }}{{ $unit }}
                                            </span>
                                        </div>
                                    </div>
                                 </td>
                                <td class="px-4 py-5 text-center">
                                    <span class="text-gray-400 font-mono text-xs">
                                        {{ $item->forecast != 0 ? number_format($item->forecast, 1) . $unit : '—' }}
                                    </span>
                                 </td>
                                <td class="px-4 py-5 text-center">
                                    <span class="text-gray-500 font-mono text-sm">
                                        {{ number_format($item->previous, 1) }}{{ $unit }}
                                    </span>
                                 </td>
                                <td class="px-6 py-5 text-center">
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                        {{ $item->impact == 'strong_usd' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400' }}">
                                        <i class="fas {{ $impactIcon }} text-[9px]"></i>
                                        <span>{{ str_replace('_', ' ', $item->impact) }}</span>
                                    </div>
                                 </td>
                             </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="w-16 h-16 rounded-full bg-gray-700/30 flex items-center justify-center">
                                            <i class="fas fa-database text-gray-600 text-2xl"></i>
                                        </div>
                                        <p class="text-gray-500">No economic indicators available for this category</p>
                                    </div>
                                 </td>
                             </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Compact Footer per Category -->
                <div class="bg-gray-900/30 px-6 py-3 border-t border-gray-700/50 flex justify-between items-center">
                    <div class="flex items-center gap-4 text-[10px] text-gray-500">
                        <div class="flex items-center gap-1">
                            <i class="fas fa-chart-line text-emerald-400/50 text-[9px]"></i>
                            <span>Strong: <span class="text-emerald-400">{{ $items->where('impact', 'strong_usd')->count() }}</span></span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i class="fas fa-chart-line text-red-400/50 text-[9px]"></i>
                            <span>Weak: <span class="text-red-400">{{ $items->where('impact', 'weak_usd')->count() }}</span></span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-[9px] text-gray-500">
                        <i class="fas fa-chart-simple"></i>
                        <span>{{ $items->count() }} data points</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    @keyframes slideRight {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-slideRight {
        animation: slideRight 0.5s ease-out;
    }
    
    .category-content {
        animation: fadeInUp 0.3s ease-out;
    }
    
    /* Custom scrollbar */
    .overflow-x-auto::-webkit-scrollbar {
        height: 5px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-track {
        background: #1f2937;
        border-radius: 10px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: #4b5563;
        border-radius: 10px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb:hover {
        background: #6b7280;
    }
    
    /* Number formatting */
    .font-mono {
        font-feature-settings: "tnum";
        font-variant-numeric: tabular-nums;
    }
    
    /* Smooth transitions */
    .category-content {
        transition: all 0.3s ease;
    }
    
    /* Table row improvements */
    tbody tr {
        transition: background-color 0.2s ease;
    }
</style>

<script>
    // Accordion functionality for category sections
    document.querySelectorAll('.category-header').forEach(header => {
        header.addEventListener('click', () => {
            const content = header.nextElementSibling;
            const chevron = header.querySelector('.category-chevron');
            
            // Toggle visibility
            if (content.classList.contains('hidden')) {
                // Close all other open sections first
                document.querySelectorAll('.category-content').forEach(item => {
                    if (item !== content && !item.classList.contains('hidden')) {
                        item.classList.add('hidden');
                        const otherChevron = item.previousElementSibling?.querySelector('.category-chevron');
                        if (otherChevron) otherChevron.style.transform = 'rotate(0deg)';
                    }
                });
                
                // Open current section
                content.classList.remove('hidden');
                chevron.style.transform = 'rotate(180deg)';
                
                // Smooth scroll to content
                setTimeout(() => {
                    content.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 100);
            } else {
                content.classList.add('hidden');
                chevron.style.transform = 'rotate(0deg)';
            }
        });
    });
    
    // Optional: Open first category by default
    setTimeout(() => {
        const firstHeader = document.querySelector('.category-header');
        if (firstHeader) {
            firstHeader.click();
        }
    }, 500);
</script>
@endsection