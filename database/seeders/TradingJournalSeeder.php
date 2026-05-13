<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TradingJournalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\TradingJournal::create([
            'pair' => 'BTC/USDT',
            'type' => 'short',
            'entry_price' => 68000,
            'stop_loss' => 70000,
            'take_profit' => 60000,
            'margin' => 50,
            'leverage' => 2,
            'status' => 'open'
        ]);
    }
}
