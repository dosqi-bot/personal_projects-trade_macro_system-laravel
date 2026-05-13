@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Section dengan Desain Modern -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-blue-500 flex items-center justify-center shadow-lg">
                    <i class="fas fa-pen-fancy text-white text-sm"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">
                        New Trading Log
                    </h1>
                    <p class="text-gray-500 text-sm mt-0.5">Record your trading position details</p>
                </div>
            </div>
            <a href="{{ route('journal.index') }}" 
               class="inline-flex items-center gap-2 text-gray-400 hover:text-white transition-all duration-200 group w-full sm:w-auto justify-center sm:justify-start">
                <i class="fas fa-arrow-left text-xs group-hover:-translate-x-1 transition-transform"></i>
                <span>Back to Journal</span>
            </a>
        </div>
    </div>

    <!-- Form Card dengan Desain Modern -->
    <div class="bg-gradient-to-br from-gray-800/50 to-gray-900/50 backdrop-blur-sm rounded-2xl border border-gray-700/50 shadow-2xl overflow-hidden">
        <!-- Form Header -->
        <div class="px-8 py-5 border-b border-gray-700/50 bg-gray-900/30">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center">
                    <i class="fas fa-chart-line text-blue-400 text-sm"></i>
                </div>
                <div>
                    <h2 class="text-white font-semibold">Trade Configuration</h2>
                    <p class="text-gray-500 text-xs mt-0.5">Fill in the details of your trading position</p>
                </div>
            </div>
        </div>

        <form action="{{ route('journal.store') }}" method="POST" class="p-8">
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-500/20 border border-red-500/50 rounded-xl">
                    <ul class="list-disc list-inside text-red-400 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @csrf
            
            <div class="space-y-6">
                <!-- Trading Pair Field -->
                <div class="group">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        <i class="fas fa-coins mr-2 text-blue-400 text-xs"></i>
                        Trading Pair
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-500 text-xs"></i>
                        </div>
                        <input type="text" name="pair" 
                               placeholder="e.g., BTC/USDT, EUR/USD, AAPL" 
                               class="w-full bg-gray-900/50 border border-gray-600 rounded-xl pl-10 pr-4 py-3 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all duration-200"
                               required>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Enter the trading pair symbol</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Position Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            <i class="fas fa-arrow-trend-up mr-2 text-emerald-400 text-xs"></i>
                            Position Type
                        </label>
                        <div class="relative">
                            <select name="type" class="w-full bg-gray-900/50 border border-gray-600 rounded-xl px-4 py-3 text-white appearance-none cursor-pointer focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all duration-200">
                                <option value="long" class="bg-gray-900">📈 LONG (Buy)</option>
                                <option value="short" class="bg-gray-900">📉 SHORT (Sell)</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-500 text-xs"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Select your position direction</p>
                    </div>

                    <!-- Leverage -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            <i class="fas fa-charging-station mr-2 text-purple-400 text-xs"></i>
                            Leverage
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm">x</span>
                            </div>
                            <input type="number" name="leverage" value="2" step="0.5" 
                                   class="w-full bg-gray-900/50 border border-gray-600 rounded-xl pl-7 pr-4 py-3 text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all duration-200"
                                   required>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Trading leverage multiplier</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Entry Price -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            <i class="fas fa-sign-in-alt mr-2 text-blue-400 text-xs"></i>
                            Entry Price
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm">$</span>
                            </div>
                            <input type="number" step="any" name="entry_price" 
                                   placeholder="0.00"
                                   class="w-full bg-gray-900/50 border border-gray-600 rounded-xl pl-7 pr-4 py-3 text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all duration-200"
                                   required>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Price at which you entered the trade</p>
                    </div>

                    <!-- Margin -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            <i class="fas fa-dollar-sign mr-2 text-yellow-400 text-xs"></i>
                            Margin (USDT)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm">$</span>
                            </div>
                            <input type="number" step="any" name="margin" 
                                   placeholder="0.00"
                                   class="w-full bg-gray-900/50 border border-gray-600 rounded-xl pl-7 pr-4 py-3 text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all duration-200"
                                   required>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Amount of capital used for this trade</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Stop Loss -->
                    <div class="group">
                        <label class="block text-sm font-medium text-red-400 mb-2">
                            <i class="fas fa-shield-alt mr-2 text-red-400 text-xs"></i>
                            Stop Loss
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm">$</span>
                            </div>
                            <input type="number" step="any" name="stop_loss" 
                                   placeholder="0.00"
                                   class="w-full bg-red-900/10 border border-red-500/30 rounded-xl pl-7 pr-4 py-3 text-white focus:border-red-500 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                                   required>
                        </div>
                        <p class="text-xs text-red-400/70 mt-1">⚠️ Price level to limit losses</p>
                    </div>

                    <!-- Take Profit -->
                    <div class="group">
                        <label class="block text-sm font-medium text-emerald-400 mb-2">
                            <i class="fas fa-bullseye mr-2 text-emerald-400 text-xs"></i>
                            Take Profit
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm">$</span>
                            </div>
                            <input type="number" step="any" name="take_profit" 
                                   placeholder="0.00"
                                   class="w-full bg-emerald-900/10 border border-emerald-500/30 rounded-xl pl-7 pr-4 py-3 text-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none transition-all duration-200"
                                   required>
                        </div>
                        <p class="text-xs text-emerald-400/70 mt-1">🎯 Price target to secure profits</p>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-8 pt-6 border-t border-gray-700/50">
                <div class="flex flex-col sm:flex-row gap-4">
                    <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-4 rounded-xl transition-all duration-200 shadow-lg shadow-blue-500/20 hover:shadow-xl hover:shadow-blue-500/30 flex items-center justify-center gap-2 group">
                        <i class="fas fa-save text-sm group-hover:scale-110 transition-transform"></i>
                        <span>SAVE TRANSACTION</span>
                        <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                    </button>
                    <a href="{{ route('journal.index') }}" 
                       class="flex-1 bg-gray-700/50 hover:bg-gray-700 text-gray-300 font-semibold py-4 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 border border-gray-600">
                        <i class="fas fa-times"></i>
                        <span>Cancel</span>
                    </a>
                </div>
                
                <!-- Security Note -->
                <div class="mt-4 text-center">
                    <p class="text-xs text-gray-500 flex items-center justify-center gap-2">
                        <i class="fas fa-lock text-[10px]"></i>
                        <span>Your trading data is securely stored</span>
                        <i class="fas fa-shield-alt text-[10px]"></i>
                    </p>
                </div>
            </div>
        </form>
    </div>

    <!-- Quick Tips Card -->
    <div class="mt-6 bg-gradient-to-r from-blue-900/20 to-emerald-900/20 rounded-xl border border-gray-700/50 p-4">
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-lightbulb text-yellow-400 text-sm"></i>
            </div>
            <div class="flex-1">
                <p class="text-sm font-semibold text-gray-200">Trading Tips</p>
                <p class="text-xs text-gray-400 mt-1">
                    Always set your Stop Loss to manage risk. A good risk-reward ratio is typically 1:2 or higher.
                    Position size should not exceed 2-5% of your total equity.
                </p>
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
    
    .bg-gradient-to-br, .bg-gray-800\/50, form {
        animation: fadeInUp 0.4s ease-out;
    }
    
    input:focus, select:focus {
        transform: translateY(-1px);
    }
    
    input:hover, select:hover {
        border-color: #4b5563;
    }
    
    /* Custom number input styling */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        opacity: 0.5;
    }
    
    input[type="number"]:hover::-webkit-inner-spin-button,
    input[type="number"]:hover::-webkit-outer-spin-button {
        opacity: 1;
    }
</style>

<script>
    // Optional: Auto-formatting for price inputs
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value) {
                let num = parseFloat(this.value);
                if (!isNaN(num)) {
                    this.value = num.toFixed(2);
                }
            }
        });
    });
    
    // Real-time preview of potential risk/reward (optional feature)
    const entryPrice = document.querySelector('input[name="entry_price"]');
    const stopLoss = document.querySelector('input[name="stop_loss"]');
    const takeProfit = document.querySelector('input[name="take_profit"]');
    const typeSelect = document.querySelector('select[name="type"]');

    
    
        
    function updateRiskReward() {
        if (entryPrice && entryPrice.value && stopLoss && stopLoss.value && takeProfit && takeProfit.value) {
            const entry = parseFloat(entryPrice.value);
            const sl = parseFloat(stopLoss.value);
            const tp = parseFloat(takeProfit.value);
            const type = typeSelect ? typeSelect.value : 'long';
            
            if (!isNaN(entry) && !isNaN(sl) && !isNaN(tp) && sl !== 0) {
                let risk, reward;
                if (type === 'long') {
                    risk = Math.abs(entry - sl);
                    reward = Math.abs(tp - entry);
                } else {
                    risk = Math.abs(sl - entry);
                    reward = Math.abs(entry - tp);
                }
                
                const ratio = risk > 0 ? (reward / risk).toFixed(2) : '∞';
                
                // You can display this somewhere or keep it as a hidden feature
                console.log(`Risk: ${risk}, Reward: ${reward}, Ratio: 1:${ratio}`);
            }
        }
    }
    
    if (entryPrice) entryPrice.addEventListener('input', updateRiskReward);
    if (stopLoss) stopLoss.addEventListener('input', updateRiskReward);
    if (takeProfit) takeProfit.addEventListener('input', updateRiskReward);
    if (typeSelect) typeSelect.addEventListener('change', updateRiskReward);
</script>
@endsection