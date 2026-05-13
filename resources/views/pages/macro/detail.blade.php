@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb dengan Desain Modern -->
    <nav class="flex items-center gap-2 text-xs mb-8">
        <a href="{{ route('macro.index') }}" class="text-gray-500 hover:text-emerald-400 transition-all duration-200 flex items-center gap-1">
            <i class="fas fa-chart-line text-[10px]"></i>
            <span>Macro Overview</span>
        </a>
        <i class="fas fa-chevron-right text-gray-700 text-[8px]"></i>
        <a href="#" class="text-gray-500 hover:text-emerald-400 transition-all duration-200 flex items-center gap-1">
            <i class="fas fa-database text-[10px]"></i>
            <span>Historical Data</span>
        </a>
        <i class="fas fa-chevron-right text-gray-700 text-[8px]"></i>
        <span class="text-gray-300 font-semibold uppercase">{{ $slug }}</span>
    </nav>

    <!-- Header Section dengan Desain Premium -->
    <div class="mb-10">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-6">
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center shadow-xl shadow-emerald-500/30">
                        <i class="fas fa-history text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-white via-emerald-100 to-teal-400 bg-clip-text text-transparent uppercase tracking-tight">
                            Histori {{ strtoupper($slug) }}
                        </h1>
                        <div class="flex items-center gap-3 mt-2">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-calendar-alt text-emerald-400 text-xs"></i>
                                <span class="text-gray-400 text-sm">Data historis terkumpul sejak</span>
                                <span class="text-emerald-400 font-semibold text-sm bg-emerald-500/10 px-2 py-0.5 rounded">Januari 2026</span>
                            </div>
                            <div class="w-1 h-1 bg-gray-700 rounded-full"></div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-chart-simple text-blue-400 text-xs"></i>
                                <span class="text-gray-500 text-sm">Latest Release</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Records Counter dengan Desain Premium -->
            <div class="bg-gradient-to-r from-gray-800/60 via-gray-800/40 to-gray-900/60 backdrop-blur-md px-6 py-4 rounded-2xl border border-gray-700/50 shadow-xl">
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500/20 to-teal-500/20 flex items-center justify-center">
                            <i class="fas fa-chart-simple text-emerald-400 text-xl"></i>
                        </div>
                        <div class="absolute -top-1 -right-1 w-3 h-3 bg-emerald-500 rounded-full animate-pulse ring-2 ring-emerald-500/30"></div>
                    </div>
                    <div>
                        <p class="text-gray-500 text-[10px] uppercase font-bold tracking-wider">Total Records</p>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-mono font-bold text-emerald-400">{{ $indicators->total() }}</span>
                            <span class="text-xs text-gray-500">data points</span>
                        </div>
                        <div class="flex items-center gap-1 mt-1">
                            <i class="fas fa-chart-line text-emerald-400 text-[8px]"></i>
                            <span class="text-[9px] text-gray-500">historical entries</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar (Optional Visual Enhancement) -->
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
        <div class="flex items-center gap-2">
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                <input type="text" placeholder="Search indicators..." class="bg-gray-800/50 border border-gray-700 rounded-xl pl-9 pr-4 py-2 text-sm w-64 focus:border-emerald-500 focus:outline-none transition-all">
            </div>
            <button class="bg-gray-800/50 border border-gray-700 rounded-xl px-3 py-2 text-sm text-gray-400 hover:text-white hover:border-gray-600 transition-all">
                <i class="fas fa-filter text-xs"></i>
            </button>
        </div>
        <div class="flex items-center gap-2">
            <button class="bg-gray-800/50 border border-gray-700 rounded-xl px-3 py-2 text-xs text-gray-400 hover:text-white transition-all">
                <i class="fas fa-download mr-1"></i> Export Data
            </button>
            <div class="flex items-center gap-1 bg-gray-800/30 rounded-lg px-2 py-1">
                <i class="fas fa-chart-line text-emerald-400 text-[8px]"></i>
                <span class="text-[9px] text-gray-500">Last updated: {{ now()->format('d/m/Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Main Table dengan Desain Premium -->
    <div class="bg-gradient-to-br from-gray-800/40 to-gray-900/40 rounded-2xl border border-gray-700/50 shadow-2xl overflow-hidden">
        <!-- Table Header -->
        <div class="bg-gradient-to-r from-gray-800/80 to-gray-900/80 px-6 py-4 border-b border-gray-700/50">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                        <i class="fas fa-table-list text-emerald-400 text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-white">Historical Data Timeline</h3>
                        <p class="text-[10px] text-gray-500 mt-0.5">Chronological release records</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-[10px] text-gray-500">
                    <i class="fas fa-sort-amount-down-alt text-emerald-400"></i>
                    <span>Sorted by date</span>
                </div>
            </div>
        </div>

        <!-- Table Content -->
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-900/50 text-[10px] text-gray-400 uppercase font-bold tracking-wider border-b border-gray-700/50">
                        <th class="px-6 py-4 w-40">
                            <div class="flex items-center gap-1">
                                <i class="far fa-calendar-alt text-[10px]"></i>
                                Release Date
                            </div>
                        </th>
                        <th class="px-6 py-4">
                            <div class="flex items-center gap-1">
                                <i class="fas fa-chart-line text-[10px]"></i>
                                Indicator Event
                            </div>
                        </th>
                        <th class="px-4 py-4 text-center w-24">Actual</th>
                        <th class="px-4 py-4 text-center w-20">Forecast</th>
                        <th class="px-4 py-4 text-center w-24">Previous</th>
                        <th class="px-6 py-4 text-right w-28">Result</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700/30">
                    @forelse($indicators as $item)
                    @php
                        $isPercentage = preg_match('/MoM|YoY|Rate|Growth|PCE|CPI|PPI|Sales/i', $item->name);
                        $isK = preg_match('/Payrolls|Claims/i', $item->name);
                        $unit = $isPercentage ? '%' : ($isK ? 'K' : '');
                        $impactColor = $item->impact == 'strong_usd' ? 'emerald' : 'red';
                        $impactIcon = $item->impact == 'strong_usd' ? 'fa-arrow-up' : 'fa-arrow-down';
                        
                        // Calculate performance vs forecast
                        $vsForecast = $item->forecast != 0 ? (($item->actual - $item->forecast) / $item->forecast) * 100 : 0;
                    @endphp
                    <tr class="hover:bg-gray-700/20 transition-all duration-200 group">
                        <!-- Date Column -->
                        <td class="px-6 py-5">
                            <div class="flex flex-col">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-lg bg-gray-700/30 flex items-center justify-center">
                                        <span class="text-xs font-bold text-gray-300">{{ \Carbon\Carbon::parse($item->release_date)->format('d') }}</span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-200">
                                            {{ \Carbon\Carbon::parse($item->release_date)->format('M Y') }}
                                        </div>
                                        <div class="text-[10px] text-gray-500 font-mono flex items-center gap-1">
                                            <i class="far fa-clock text-[8px]"></i>
                                            {{ \Carbon\Carbon::parse($item->release_date)->format('H:i') }} WIB
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Indicator Name -->
                        <td class="px-6 py-5">
                            <div class="space-y-1">
                                <div class="font-medium text-gray-200 group-hover:text-emerald-400 transition-colors text-sm">
                                    {{ $item->name }}
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-tag text-gray-600 text-[8px]"></i>
                                        <span class="text-[9px] text-gray-500">Release #{{ $loop->iteration }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Actual Value -->
                        <td class="px-4 py-5 text-center">
                            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-{{ $impactColor }}-500/10 border border-{{ $impactColor }}-500/20">
                                <i class="fas {{ $impactIcon }} text-{{ $impactColor }}-400 text-[9px]"></i>
                                <span class="font-mono font-bold text-sm text-{{ $impactColor }}-400">
                                    {{ number_format($item->actual, 1) }}{{ $unit }}
                                </span>
                            </div>
                        </td>
                        
                        <!-- Forecast -->
                        <td class="px-4 py-5 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-gray-400 font-mono text-sm">
                                    {{ $item->forecast != 0 ? number_format($item->forecast, 1) . $unit : '—' }}
                                </span>
                                @if($item->forecast != 0 && abs($vsForecast) > 0)
                                    <span class="text-[9px] {{ $vsForecast > 0 ? 'text-emerald-500' : 'text-red-500' }} mt-0.5">
                                        {{ $vsForecast > 0 ? '▲' : '▼' }} {{ number_format(abs($vsForecast), 1) }}%
                                    </span>
                                @endif
                            </div>
                        </td>
                        
                        <!-- Previous -->
                        <td class="px-4 py-5 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-gray-500 font-mono text-sm">
                                    {{ number_format($item->previous, 1) }}{{ $unit }}
                                </span>
                                @php
                                    $change = $item->actual - $item->previous;
                                @endphp
                                @if(abs($change) > 0)
                                    <span class="text-[9px] {{ $change > 0 ? 'text-emerald-500' : 'text-red-500' }} mt-0.5">
                                        {{ $change > 0 ? '↑' : '↓' }} {{ number_format(abs($change), 1) }}{{ $unit }}
                                    </span>
                                @endif
                            </div>
                        </td>
                        
                        <!-- Impact Result -->
                        <td class="px-6 py-5 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[9px] font-bold uppercase tracking-wider
                                    {{ $item->impact == 'strong_usd' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400' }}">
                                    <i class="fas {{ $impactIcon }} text-[8px]"></i>
                                    <span>{{ str_replace('_', ' ', $item->impact) }}</span>
                                </div>
                                <div class="w-2 h-2 rounded-full {{ $item->impact == 'strong_usd' ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.6)]' : 'bg-red-400 shadow-[0_0_8px_rgba(248,113,113,0.6)]' }}"></div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <div class="w-20 h-20 rounded-full bg-gray-700/30 flex items-center justify-center">
                                    <i class="fas fa-database text-gray-600 text-3xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-400 font-medium">No historical data available</p>
                                    <p class="text-gray-600 text-sm mt-1">Data will appear when releases are recorded</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Table Footer with Pagination Info -->
        <div class="bg-gray-900/30 px-6 py-4 border-t border-gray-700/50 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3 text-xs text-gray-500">
                <div class="flex items-center gap-1">
                    <i class="fas fa-chart-line text-emerald-400/50 text-[9px]"></i>
                    <span>Showing <span class="text-white font-semibold">{{ $indicators->firstItem() ?? 0 }}</span> to <span class="text-white font-semibold">{{ $indicators->lastItem() ?? 0 }}</span> of <span class="text-emerald-400 font-semibold">{{ $indicators->total() }}</span> entries</span>
                </div>
                <div class="w-px h-3 bg-gray-700"></div>
                <div class="flex items-center gap-1">
                    <i class="fas fa-chart-simple text-blue-400/50 text-[9px]"></i>
                    <span>{{ $indicators->count() }} records this page</span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                {{ $indicators->links() }}
            </div>
        </div>
    </div>

    <!-- Quick Stats Mini Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8">
        <div class="bg-gray-800/30 rounded-xl p-4 border border-gray-700/50">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Latest Release</p>
                    @if($indicators->isNotEmpty())
                        <p class="text-sm font-semibold text-white mt-1">{{ $indicators->first()->name }}</p>
                        <p class="text-[10px] text-gray-500 mt-0.5">{{ \Carbon\Carbon::parse($indicators->first()->release_date)->format('d M Y') }}</p>
                    @else
                        <p class="text-sm text-gray-500 mt-1">—</p>
                    @endif
                </div>
                <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                    <i class="fas fa-clock text-emerald-400 text-sm"></i>
                </div>
            </div>
        </div>
        <div class="bg-gray-800/30 rounded-xl p-4 border border-gray-700/50">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Strong USD Events</p>
                    <p class="text-2xl font-bold text-emerald-400 mt-1">{{ $indicators->where('impact', 'strong_usd')->count() }}</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                    <i class="fas fa-arrow-up text-emerald-400 text-sm"></i>
                </div>
            </div>
        </div>
        <div class="bg-gray-800/30 rounded-xl p-4 border border-gray-700/50">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Weak USD Events</p>
                    <p class="text-2xl font-bold text-red-400 mt-1">{{ $indicators->where('impact', 'weak_usd')->count() }}</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-red-500/10 flex items-center justify-center">
                    <i class="fas fa-arrow-down text-red-400 text-sm"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .bg-gradient-to-br, .bg-gray-800\/40, table {
        animation: fadeInUp 0.4s ease-out;
    }
    
    nav {
        animation: slideIn 0.3s ease-out;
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
    
    /* Table hover effect */
    tbody tr {
        transition: all 0.2s ease;
    }
    
    /* Pagination styling */
    .pagination {
        display: flex;
        gap: 0.5rem;
    }
    
    .pagination .page-item .page-link {
        padding: 0.5rem 0.75rem;
        border-radius: 0.5rem;
        background: rgba(55, 65, 81, 0.3);
        color: #9ca3af;
        font-size: 0.75rem;
        transition: all 0.2s;
    }
    
    .pagination .page-item.active .page-link {
        background: #10b981;
        color: white;
    }
    
    .pagination .page-item .page-link:hover {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
    }
</style>

<script>
    // Search functionality (visual only - doesn't affect backend)
    const searchInput = document.querySelector('input[placeholder="Search indicators..."]');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                if (row.cells && row.cells[1]) {
                    const indicatorName = row.cells[1].textContent.toLowerCase();
                    if (indicatorName.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });
    }
    
    // Add fade-in animation for rows
    document.querySelectorAll('tbody tr').forEach((row, index) => {
        row.style.opacity = '0';
        setTimeout(() => {
            row.style.transition = 'opacity 0.3s ease';
            row.style.opacity = '1';
        }, index * 30);
    });
</script>
@endsection