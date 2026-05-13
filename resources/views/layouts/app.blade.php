<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TradeMacro System | Intelligent Trading Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        * { transition: all 0.2s ease; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #111827; }
        ::-webkit-scrollbar-thumb { background: #374151; border-radius: 10px; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.5); }
        .sidebar-item-active { background: linear-gradient(90deg, rgba(59,130,246,0.15), rgba(16,185,129,0.05)); border-left: 3px solid #3b82f6; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800 text-white font-sans antialiased">

    <aside class="fixed left-0 top-0 z-30 w-72 h-screen bg-gray-900/95 backdrop-blur-sm border-r border-gray-800 shadow-2xl flex flex-col">
        <div class="p-6 pb-4 border-b border-gray-800/50">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-emerald-500 flex items-center justify-center shadow-lg">
                    <i class="fas fa-chart-simple text-white text-sm"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight bg-gradient-to-r from-blue-400 via-cyan-400 to-emerald-400 bg-clip-text text-transparent">TRADEMACRO</h1>
                    <p class="text-[10px] text-gray-500 tracking-wider">Intelligent Analytics</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 overflow-y-auto">
            <div class="mb-6">
                <p class="px-3 text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">MAIN</p>
                <a href="{{ route('macro.dashboard') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition-all mb-1 {{ request()->routeIs('macro.dashboard') ? 'sidebar-item-active text-blue-400' : 'text-gray-400 hover:text-white hover:bg-gray-800/50' }}">
                    <i class="fas fa-tachometer-alt w-5 text-sm"></i>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>
                <a href="{{ route('journal.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('journal.*') ? 'sidebar-item-active text-blue-400' : 'text-gray-400 hover:text-white hover:bg-gray-800/50' }}">
                    <i class="fas fa-book w-5 text-sm"></i>
                    <span class="font-medium text-sm">Trading Journal</span>
                </a>
            </div>

            <div class="mb-6">
                <p class="px-3 text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">MACRO ANALYSIS</p>
                <a href="{{ route('macro.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition-all mb-1 {{ request()->routeIs('macro.index') ? 'sidebar-item-active text-emerald-400' : 'text-gray-400 hover:text-white hover:bg-gray-800/50' }}">
                    <i class="fas fa-chart-line w-5 text-sm"></i>
                    <span class="font-medium text-sm">Monthly Overview</span>
                </a>
                <div class="space-y-0.5 mt-2">
                    @php
                        $subMenus = [
                            'CPI Data' => ['slug' => 'cpi', 'icon' => 'fa-chart-simple'],
                            'PPI Data' => ['slug' => 'ppi', 'icon' => 'fa-chart-simple'],
                            'PCE Inflation' => ['slug' => 'pce', 'icon' => 'fa-dollar-sign'],
                            'GDP Growth' => ['slug' => 'gdp', 'icon' => 'fa-globe'],
                            'Retail Sales' => ['slug' => 'retail', 'icon' => 'fa-shopping-cart'],
                            'NFP Report' => ['slug' => 'nfp', 'icon' => 'fa-chart-line'],
                            'Unemployment' => ['slug' => 'unemployment', 'icon' => 'fa-users'],
                            'Initial Claims' => ['slug' => 'initial-claims', 'icon' => 'fa-user-minus'],
                            'Cont. Claims' => ['slug' => 'cont-claims', 'icon' => 'fa-user-clock'],
                            'ISM PMI' => ['slug' => 'pmi', 'icon' => 'fa-industry'],
                        ];
                    @endphp
                    @foreach($subMenus as $label => $data)
                        <a href="{{ route('macro.detail', $data['slug']) }}" class="flex items-center px-8 py-1.5 text-xs rounded-lg transition-colors {{ request()->is('macro/'.$data['slug']) ? 'text-emerald-400 bg-emerald-400/5' : 'text-gray-500 hover:text-emerald-300' }}">
                            <i class="fas {{ $data['icon'] }} w-3 mr-3 text-[10px] opacity-60"></i> {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>
        </nav>

        <div class="p-5 border-t border-gray-800/60 mt-auto">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-emerald-500 flex items-center justify-center text-sm font-bold shadow-md">A</div>
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-200">Azriel Putra</p>
                    <p class="text-[10px] text-gray-500">Senior Trader</p>
                </div>
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
            </div>
        </div>
    </aside>

    <main class="ml-72 min-h-screen">
        <div class="sticky top-0 z-20 bg-gray-900/80 backdrop-blur-md border-b border-gray-800 px-8 py-4 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight bg-gradient-to-r from-gray-100 to-gray-400 bg-clip-text text-transparent">Market Terminal</h2>
                <p class="text-sm text-gray-500 mt-0.5">April 28, 2026 • Intelligent Macro Dashboard</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="relative"><i class="fas fa-search text-gray-500 absolute left-3 top-1/2 -translate-y-1/2 text-sm"></i><input type="text" placeholder="Search data..." class="bg-gray-800 border border-gray-700 rounded-xl pl-9 pr-4 py-2 text-sm w-64 focus:outline-none focus:border-blue-500 transition"></div>
                <button class="relative p-2 rounded-xl bg-gray-800 hover:bg-gray-700 transition"><i class="far fa-bell text-gray-300"></i><span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span></button>
            </div>
        </div>

        @yield('content')
    </main>

    <script>
        // CHART LOGIC DENGAN SAFETY CHECK
        document.addEventListener('DOMContentLoaded', function() {
            const macroCtx = document.getElementById('macroChart');
            if(macroCtx) {
                new Chart(macroCtx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($chartLabels ?? []) !!},
                        datasets: [{
                            label: 'CPI Inflation %',
                            data: {!! json_encode($chartData ?? []) !!},
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59,130,246,0.05)',
                            tension: 0.4, fill: true, borderWidth: 2
                        },
                        {
                            label: 'GDP Growth',
                            data: [3.2, 2.8, 3.5, 3.8, 3.3, 2.8, 2.5, 2.2], // Dummy fallback
                            borderColor: '#10b981', tension: 0.4, fill: true, borderWidth: 2
                        }]
                    },
                    options: { responsive: true, plugins: { legend: { labels: { color: '#9ca3af' } } }, scales: { y: { grid: { color: '#374151' }, ticks: { color: '#9ca3af' } }, x: { grid: { display: false }, ticks: { color: '#9ca3af' } } } }
                });
            }

            const sentCtx = document.getElementById('sentimentChart');
            if(sentCtx) {
                new Chart(sentCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Bullish', 'Neutral', 'Bearish'],
                        datasets: [{ data: [45, 30, 25], backgroundColor: ['#10b981', '#f59e0b', '#ef4444'], borderWidth: 0, cutout: '65%' }]
                    },
                    options: { responsive: true, plugins: { legend: { display: false } } }
                });
            }
        });
    </script>
</body>
</html>