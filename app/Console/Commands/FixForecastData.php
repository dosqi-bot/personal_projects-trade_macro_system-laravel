<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MacroIndicator;

class FixForecastData extends Command
{
    protected $signature = 'fix:forecast';
    protected $description = 'Isi manual forecast yang hilang dari API';

    public function handle()
    {
        // Data Forecast Resmi (Contoh angka dari Investing.com untuk periode tersebut)
        $manualData = [
            // CPI MoM
            ['name' => 'CPI (MoM)', 'date' => '2026-03-01', 'forecast' => 1.0],
            ['name' => 'CPI (MoM)', 'date' => '2026-02-01', 'forecast' => 0.4],
            ['name' => 'CPI (MoM)', 'date' => '2026-01-01', 'forecast' => 0.2],

            // Core CPI MoM
            ['name' => 'Core CPI (MoM)', 'date' => '2026-03-01', 'forecast' => 0.3],
            ['name' => 'Core CPI (MoM)', 'date' => '2026-02-01', 'forecast' => 0.3],
            ['name' => 'Core CPI (MoM)', 'date' => '2026-01-01', 'forecast' => 0.3],

            // Unemployment
            ['name' => 'Unemployment Rate', 'date' => '2026-03-01', 'forecast' => 4.3],
            ['name' => 'Unemployment Rate', 'date' => '2026-02-01', 'forecast' => 4.4],

            // Core PCE MoM Maret
            ['name' => 'Core PCE (MoM)', 'date' => '2026-03-01', 'forecast' => 0.3],

            // Non-Farm Payrolls Maret (Contoh: Ekspektasi penambahan 200rb pekerjaan)
            ['name' => 'Non-Farm Payrolls', 'date' => '2026-03-01', 'forecast' => 200.0],

            // GDP Growth Maret
            ['name' => 'GDP Growth', 'date' => '2026-03-01', 'forecast' => 3.2],
            ['name' => 'ISM Non-Manufacturing PMI', 'date' => '2026-03-01', 'forecast' => 51.4, 'actual' => 51.2],
        ];

        foreach ($manualData as $data) {
            $indicator = MacroIndicator::where('name', $data['name'])
                ->whereDate('release_date', $data['date'])
                ->first();

            if ($indicator) {
                // Update forecast dan hitung ulang impact
                $indicator->forecast = $data['forecast'];

                $isInverse = str_contains(strtolower($data['name']), 'unemployment');
                if ($indicator->actual > $data['forecast']) {
                    $indicator->impact = $isInverse ? 'weak_usd' : 'strong_usd';
                } else {
                    $indicator->impact = $isInverse ? 'strong_usd' : 'weak_usd';
                }

                $indicator->save();
                $this->info("Updated: {$data['name']} for {$data['date']}");
            }
        }
        $this->info("Done! Refresh dashboard kamu sekarang.");
    }
}
