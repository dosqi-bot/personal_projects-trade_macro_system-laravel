<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TradingJournal extends Model
{
    use HasFactory;

    protected $fillable = [
        'pair',
        'type',
        'leverage',
        'entry_price',
        'margin',
        'stop_loss',
        'take_profit',
        'exit_price',
        'final_pnl',
        'status'
    ];

    /**
     * Logika perhitungan Profit/Loss (PnL)
     * Rumus: ((Exit - Entry) / Entry) * Margin * Leverage
     */
    public function calculateClosingPnL($exitPrice)
    {
        // Hitung selisih harga berdasarkan tipe posisi
        $priceDiff = ($this->type == 'long')
            ? ($exitPrice - $this->entry_price)
            : ($this->entry_price - $exitPrice);

        // Hitung persentase perubahan dari harga entry
        $percentageChange = $priceDiff / $this->entry_price;

        // Hasil akhir dikalikan dengan margin dan daya ungkit (leverage)
        return $percentageChange * $this->margin * $this->leverage;
    }
}
