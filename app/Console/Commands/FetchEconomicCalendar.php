<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\MacroIndicator;
use Carbon\Carbon;

class FetchEconomicCalendar extends Command
{
    protected $signature = 'fetch:macro-history';
    protected $description = 'Sinkronisasi data makro: FRED (Actual) + Finnhub (Forecast)';

    public function handle()
    {
        $finnhubKey = env('FINNHUB_API_KEY');
        $fredKey = env('FRED_API_KEY');

        if (!$finnhubKey || !$fredKey) {
            $this->error("API Key Finnhub atau FRED tidak ditemukan di file .env!");
            return;
        }

        $this->info("=== [TAHAP 1] MENGUMPULKAN FORECAST DARI FINNHUB ===");
        $forecastMap = $this->fetchFinnhubForecasts($finnhubKey);

        $this->info("\n=== [TAHAP 2] MENARIK & MENGHITUNG DATA DARI FRED ===");
        $this->fetchAndProcessFred($fredKey, $forecastMap);

        $this->info("\n=== SEMUA PROSES BERHASIL DISINKRONISASI ===");
    }

    private function fetchFinnhubForecasts($apiKey)
    {
        $from = '2026-01-01';
        $to = now()->addMonths(2)->format('Y-m-d');
        $url = "https://finnhub.io/api/v1/calendar/economic?from={$from}&to={$to}&token={$apiKey}";

        $response = Http::withoutVerifying()->get($url);
        $map = [];

        if ($response->successful()) {
            $data = $response->json()['economicCalendar'] ?? [];

            foreach ($data as $item) {
                $country = strtoupper($item['country'] ?? '');
                $eventName = strtoupper($item['event'] ?? '');

                if (in_array($country, ['US', 'USA', 'UNITED STATES'])) {
                    $month = (int)date('m', strtotime($item['time']));
                    $year = (int)date('Y', strtotime($item['time']));
                    $date = date('Y-m-d', strtotime($item['time']));

                    $isISM = str_contains($eventName, 'ISM') && str_contains($eventName, 'SERVICES');
                    $isSubIndex = str_contains($eventName, 'PRICES') || str_contains($eventName, 'EMPLOYMENT') || str_contains($eventName, 'ORDERS');

                    if ($isISM && !$isSubIndex) {
                        $this->line("<fg=green>Headline ISM PMI Found:</fg=green> {$eventName} | Value: " . ($item['actual'] ?? 'N/A'));

                        $this->saveToDb(
                            'ISM Non-Manufacturing PMI',
                            $date,
                            (float)($item['actual'] ?? 0),
                            (float)($item['estimate'] ?? 0),
                            (float)($item['prev'] ?? 0)
                        );
                    }

                    if (isset($item['estimate'])) {
                        $map[] = [
                            'name' => $eventName,
                            'estimate' => (float)$item['estimate'],
                            'month' => $month,
                            'year' => $year,
                        ];
                    }
                }
            }
        }
        return $map;
    }

    private function fetchAndProcessFred($apiKey, $forecastMap)
    {
        $indicators = [
            // --- 1. DATA INFLASI ---
            ['id' => 'CPIAUCSL', 'label' => 'CPI'],
            ['id' => 'CPILFESL', 'label' => 'Core CPI'],
            ['id' => 'PPIFIS',   'label' => 'PPI'],
            ['id' => 'PPIFES',   'label' => 'Core PPI'], // Tambahan Core PPI
            ['id' => 'PCEPI',    'label' => 'PCE'],      // Tambahan Headline PCE
            ['id' => 'PCEPILFE', 'label' => 'Core PCE'],

            // --- 2. DATA PERTUMBUHAN & KONSUMSI ---
            ['id' => 'A191RL1Q225SBEA', 'label' => 'GDP Growth'],
            ['id' => 'RSAFS',    'label' => 'Retail Sales'],

            // --- 3. DATA KETENAGAKERJAAN ---
            ['id' => 'PAYEMS',   'label' => 'Non-Farm Payrolls'],
            ['id' => 'ICSA',     'label' => 'Initial Jobless Claims'],     // Tambahan Initial Claims
            ['id' => 'CCSA',     'label' => 'Continuing Jobless Claims'],  // Tambahan Continuing Claims
            ['id' => 'UNRATE',   'label' => 'Unemployment Rate'],

        ];

        foreach ($indicators as $ind) {
            $this->warn("Memproses: " . $ind['label']);
            // observation_start kita mundurin sedikit ke Sep 2025 buat hitung MoM pertama di Jan 2026
            $url = "https://api.stlouisfed.org/fred/series/observations?series_id={$ind['id']}&units=lin&api_key={$apiKey}&file_type=json&observation_start=2025-09-01";

            $r = Http::withoutVerifying()->get($url);

            if ($r->successful()) {
                $observations = $r->json()['observations'] ?? [];
                $countSaved = 0;

                foreach ($observations as $key => $obs) {
                    // Lewati jika data kosong atau sebelum 2026
                    if ($obs['value'] == '.' || $obs['date'] < '2026-01-01') continue;

                    $currVal = (float)$obs['value'];
                    $date = $obs['date'];
                    $m = (int)date('m', strtotime($date));
                    $y = (int)date('Y', strtotime($date));
                    $vM1 = isset($observations[$key - 1]) ? (float)$observations[$key - 1]['value'] : null;

                    if (str_contains($ind['label'], 'Jobless Claims') || $ind['label'] === 'Non-Farm Payrolls') {
                        $actual = ($ind['label'] === 'Non-Farm Payrolls') ? ($vM1 ? ($currVal - $vM1) : 0) : $currVal;
                        $typeKey = str_contains($ind['label'], 'Initial') ? 'INITIAL' : (str_contains($ind['label'], 'Continuing') ? 'CONTINUING' : 'PAYROLL');
                        $forecast = $this->smartMatch($ind['label'], $typeKey, $m, $y, $forecastMap);

                        $this->saveToDb($ind['label'], $date, $actual, $forecast, $vM1);
                        $countSaved++;
                    } elseif (preg_match('/PMI|Rate|Growth/i', $ind['label'])) {
                        $type = str_contains($ind['label'], 'PMI') ? 'PMI' : 'RATE';
                        $forecast = $this->smartMatch($ind['label'], $type, $m, $y, $forecastMap);
                        $this->saveToDb($ind['label'], $date, $currVal, $forecast, $vM1);
                        $countSaved++;
                    } else {
                        // Inflasi & Retail (MoM)
                        $actualMoM = $vM1 ? (($currVal - $vM1) / $vM1) * 100 : 0;
                        $forecast = $this->smartMatch($ind['label'], 'MoM', $m, $y, $forecastMap);

                        $labelName = ($ind['label'] === 'Retail Sales') ? "Retail Sales (MoM)" : $ind['label'] . " (MoM)";
                        $this->saveToDb($labelName, $date, $actualMoM, $forecast, 0);
                        $countSaved++;
                    }
                }
                $this->info("✓ Berhasil menyimpan {$countSaved} data untuk {$ind['label']}");
            } else {
                $this->error("✗ Gagal menarik data {$ind['label']}: " . $r->status());
            }
        }
    }

    private function smartMatch($label, $type, $month, $year, $map)
    {
        foreach ($map as $item) {
            $name = strtoupper($item['name']);
            $type = strtoupper($type);

            // Cek apakah nama mengandung 'INITIAL' vs 'CONTINUING' secara spesifik
            $matchLabel = str_contains($name, $type) || str_contains($name, strtoupper($label));

            // Khusus ISM PMI
            if (str_contains(strtoupper($label), 'ISM') && str_contains($name, 'ISM')) {
                $matchLabel = true;
            }

            if ($matchLabel) {
                if ($item['year'] == $year && ($item['month'] == (int)$month || $item['month'] == (int)$month + 1)) {
                    return $item['estimate'];
                }
            }
        }
        return 0;
    }

    private function saveToDb($name, $date, $actual, $forecast, $previous)
    {
        $base = ($forecast != 0) ? $forecast : $previous;
        $impact = 'neutral';

        // Logika Inverse: Untuk data pengangguran/klaim, Actual > Forecast = WEAK USD
        $isInverse = preg_match('/Unemployment|Jobless/i', $name);

        if ($actual > $base) {
            $impact = $isInverse ? 'weak_usd' : 'strong_usd';
        } elseif ($actual < $base) {
            $impact = $isInverse ? 'strong_usd' : 'weak_usd';
        }

        \App\Models\MacroIndicator::updateOrCreate(
            ['name' => $name, 'release_date' => $date],
            [
                'actual' => round($actual, 2),
                'forecast' => round($forecast, 2),
                'previous' => round($previous, 2),
                'impact' => $impact
            ]
        );
    }
}
