<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Close Position - {{ $trade->pair }} | TradeMacro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes pulseWarning {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }
        
        .animate-fadeInScale {
            animation: fadeInScale 0.3s ease-out;
        }
        
        .animate-slideLeft {
            animation: slideInLeft 0.4s ease-out;
        }
        
        .animate-slideRight {
            animation: slideInRight 0.4s ease-out;
        }
        
        .animate-pulseWarning {
            animation: pulseWarning 2s ease-in-out infinite;
        }
        
        input:focus {
            transform: translateY(-1px);
            transition: all 0.2s ease;
        }
        
        .glow-effect {
            box-shadow: 0 0 20px rgba(234, 179, 8, 0.2);
        }
        
        .card-hover {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800 text-white min-h-screen flex items-center justify-center p-4 md:p-8">
    
    <div class="max-w-lg w-full animate-fadeInScale">
        <!-- Header with Icon -->
        <div class="text-center mb-8 animate-slideLeft">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-yellow-500 to-orange-500 shadow-lg shadow-yellow-500/20 mb-4">
                <i class="fas fa-door-closed text-white text-2xl"></i>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-yellow-400 to-orange-400 bg-clip-text text-transparent">
                Close Position
            </h1>
            <p class="text-gray-400 mt-2 text-sm">Confirm your exit price to close this trade</p>
        </div>
        
        <!-- Trade Details Card -->
        <div class="bg-gray-800/40 backdrop-blur-sm rounded-2xl border border-gray-700/50 p-6 mb-6 card-hover animate-slideRight">
            <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-700/50">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center">
                        <i class="fas fa-chart-line text-blue-400 text-sm"></i>
                    </div>
                    <span class="text-gray-400 text-sm font-medium">Trading Pair</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xl font-bold text-white">{{ $trade->pair }}</span>
                    <span class="text-xs bg-blue-500/20 text-blue-400 px-2 py-0.5 rounded-full">Active</span>
                </div>
            </div>
            
            <div class="space-y-3">
                <!-- Entry Price -->
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-sign-in-alt text-blue-400 text-xs w-4"></i>
                        <span class="text-gray-400 text-sm">Entry Price</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <span class="text-gray-500 text-xs">$</span>
                        <span class="text-white font-mono font-semibold text-lg">{{ number_format($trade->entry_price, 2) }}</span>
                    </div>
                </div>
                
                <!-- Position Type & Leverage -->
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-arrow-trend-up text-purple-400 text-xs w-4"></i>
                        <span class="text-gray-400 text-sm">Position Type</span>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($trade->type == 'long')
                            <span class="text-emerald-400 font-bold uppercase text-sm flex items-center gap-1">
                                <i class="fas fa-arrow-up text-xs"></i> LONG
                            </span>
                        @else
                            <span class="text-red-400 font-bold uppercase text-sm flex items-center gap-1">
                                <i class="fas fa-arrow-down text-xs"></i> SHORT
                            </span>
                        @endif
                        <span class="text-gray-500 text-xs bg-gray-700/50 px-2 py-0.5 rounded">x{{ $trade->leverage }}</span>
                    </div>
                </div>
                
                <!-- Divider -->
                <div class="my-3 border-t border-gray-700/50"></div>
                
                <!-- Stop Loss & Take Profit Quick View -->
                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div class="bg-red-900/10 rounded-xl p-2 border border-red-500/20">
                        <div class="flex items-center gap-1 mb-1">
                            <i class="fas fa-shield-alt text-red-400 text-[10px]"></i>
                            <span class="text-gray-500 text-[10px] uppercase">Stop Loss</span>
                        </div>
                        <span class="text-red-400 font-mono text-sm">${{ number_format($trade->stop_loss, 2) }}</span>
                    </div>
                    <div class="bg-emerald-900/10 rounded-xl p-2 border border-emerald-500/20">
                        <div class="flex items-center gap-1 mb-1">
                            <i class="fas fa-bullseye text-emerald-400 text-[10px]"></i>
                            <span class="text-gray-500 text-[10px] uppercase">Take Profit</span>
                        </div>
                        <span class="text-emerald-400 font-mono text-sm">${{ number_format($trade->take_profit, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Warning Card -->
        <div class="bg-yellow-500/10 border border-yellow-500/30 rounded-xl p-4 mb-6 animate-pulseWarning">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-lg bg-yellow-500/20 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-yellow-400">Important Notice</p>
                    <p class="text-xs text-gray-400 mt-1">
                        Closing this position will calculate your final P&L based on current market price. 
                        This action cannot be undone.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Close Position Form -->
        <div class="bg-gradient-to-br from-gray-800/50 to-gray-900/50 backdrop-blur-sm rounded-2xl border border-gray-700/50 overflow-hidden">
            <div class="px-6 py-4 bg-gray-900/30 border-b border-gray-700/50">
                <div class="flex items-center gap-2">
                    <i class="fas fa-calculator text-yellow-400 text-sm"></i>
                    <span class="text-sm font-semibold text-gray-200">Exit Price Configuration</span>
                </div>
            </div>
            
            <form action="{{ route('journal.update', $trade->id) }}" method="POST" class="p-6">
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-500/20 border border-red-500/50 rounded-xl animate-shake">
                        <ul class="list-disc list-inside text-red-400 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @csrf
                @method('PATCH')
                
                <!-- Exit Price Input -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        <i class="fas fa-sign-out-alt mr-2 text-yellow-400 text-xs"></i>
                        Exit Price (Market Price)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 text-lg font-semibold">$</span>
                        </div>
                        <input type="number" step="any" name="exit_price" 
                               class="w-full bg-gray-900/50 border-2 border-gray-600 focus:border-yellow-500 rounded-xl pl-8 pr-4 py-3.5 text-white text-lg font-mono outline-none transition-all duration-200 focus:ring-2 focus:ring-yellow-500/20"
                               placeholder="0.00"
                               autofocus
                               required>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Enter the current market price for {{ $trade->pair }}
                    </p>
                </div>
                
                <!-- Live P&L Preview (Optional visual feedback) -->
                <div class="bg-gray-900/30 rounded-xl p-3 mb-6 border border-gray-700/50">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-gray-500">Estimated P&L Preview</span>
                        <span class="text-gray-500 text-[10px]">Based on exit price</span>
                    </div>
                    <div class="mt-2" id="pnlPreview">
                        <span class="text-gray-500 text-sm">Enter price to calculate →</span>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-yellow-600 to-orange-600 hover:from-yellow-700 hover:to-orange-700 text-white font-bold py-3.5 rounded-xl transition-all duration-200 shadow-lg shadow-yellow-500/20 hover:shadow-xl hover:shadow-yellow-500/30 flex items-center justify-center gap-2 group">
                        <i class="fas fa-check-circle text-sm group-hover:scale-110 transition-transform"></i>
                        <span>CONFIRM CLOSE</span>
                        <i class="fas fa-lock-open text-xs group-hover:translate-x-0.5 transition-transform"></i>
                    </button>
                    
                    <a href="{{ route('journal.index') }}" 
                       class="flex-1 bg-gray-700/50 hover:bg-gray-700 text-gray-300 font-semibold py-3.5 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 border border-gray-600">
                        <i class="fas fa-times"></i>
                        <span>Cancel</span>
                    </a>
                </div>
            </form>
        </div>
        
        <!-- Additional Stats Footer -->
        <div class="mt-6 text-center">
            <p class="text-[10px] text-gray-600 flex items-center justify-center gap-2">
                <i class="fas fa-chart-line"></i>
                <span>Position will be moved to closed trades history</span>
                <i class="fas fa-history"></i>
            </p>
        </div>
    </div>
    
    <script>
        // Live P&L Preview Calculator (purely visual, doesn't affect backend)
        const exitPriceInput = document.querySelector('input[name="exit_price"]');
        const pnlPreviewDiv = document.getElementById('pnlPreview');
        
        const entryPrice = {{ $trade->entry_price }};
        const type = '{{ $trade->type }}';
        const leverage = {{ $trade->leverage }};
        const margin = {{ $trade->margin }};
        
        function calculatePnL(exitPrice) {
            if (!exitPrice || isNaN(exitPrice)) return null;
            
            let priceDiff;
            if (type === 'long') {
                priceDiff = exitPrice - entryPrice;
            } else {
                priceDiff = entryPrice - exitPrice;
            }
            
            const priceChangePercent = (priceDiff / entryPrice) * 100;
            const finalPnL = margin * leverage * (priceChangePercent / 100);
            
            return {
                pnl: finalPnL,
                percent: priceChangePercent,
                isProfit: finalPnL > 0
            };
        }
        
        function updatePnLPreview() {
            const exitPrice = parseFloat(exitPriceInput.value);
            const pnl = calculatePnL(exitPrice);
            
            if (pnl && !isNaN(exitPrice)) {
                pnlPreviewDiv.innerHTML = `
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-400">Est. P&L:</span>
                        <div class="flex items-center gap-2">
                            <span class="text-xs ${pnl.isProfit ? 'text-emerald-400' : 'text-red-400'} font-mono font-bold">
                                ${pnl.isProfit ? '+' : ''}$${pnl.pnl.toFixed(2)}
                            </span>
                            <span class="text-xs ${pnl.isProfit ? 'text-emerald-400' : 'text-red-400'}">
                                (${pnl.percent > 0 ? '+' : ''}${pnl.percent.toFixed(2)}%)
                            </span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center mt-1">
                        <span class="text-xs text-gray-500">Exit: $${exitPrice.toFixed(2)}</span>
                        <span class="text-xs text-gray-500">Entry: $${entryPrice.toFixed(2)}</span>
                    </div>
                `;
            } else {
                pnlPreviewDiv.innerHTML = '<span class="text-gray-500 text-sm">Enter price to calculate →</span>';
            }
        }
        
        if (exitPriceInput) {
            exitPriceInput.addEventListener('input', updatePnLPreview);
            exitPriceInput.addEventListener('blur', function() {
                if (this.value) {
                    let num = parseFloat(this.value);
                    if (!isNaN(num)) {
                        this.value = num.toFixed(2);
                        updatePnLPreview();
                    }
                }
            });
        }
    </script>
</body>
</html>