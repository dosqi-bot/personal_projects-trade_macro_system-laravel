<?php

namespace App\Http\Controllers\Journal;

use App\Http\Controllers\Controller;
use App\Models\TradingJournal;
use Illuminate\Http\Request;

class TradingJournalController extends Controller
{
    public function index()
    {
        $journals = TradingJournal::latest()->get();

        // Hitung total P&L dari semua trade yang sudah ditutup (closed)
        $totalPnl = $journals->where('status', 'closed')->sum('final_pnl');

        // Equity = Modal Awal (100) + Hasil Trading
        $currentBalance = 100 + $totalPnl;

        return view('pages.journal.index', compact('journals', 'currentBalance', 'totalPnl'));
    }



    public function create()
    {
        $journals = TradingJournal::all();
        $totalPnL = $journals->sum('final_pnl');
        $currentBalance = 100 + $totalPnL; // Modal awal 100 USDT

        return view('pages.journal.create', compact('journals', 'currentBalance'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pair' => 'required|string',
            'type' => 'required|in:long,short',
            'leverage' => 'required|numeric',
            'entry_price' => 'required|numeric',
            'margin' => 'required|numeric',
            'stop_loss' => 'required|numeric',
            'take_profit' => 'required|numeric',
        ]);

        // Tambahkan status default saat buat trade baru
        $validated['status'] = 'active';

        \App\Models\TradingJournal::create($validated);

        return redirect()->route('journal.index')->with('success', 'Position opened!');
    }

    public function close($id)
    {
        $trade = TradingJournal::findOrFail($id);
        return view('pages.journal.close', compact('trade'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'exit_price' => 'required|numeric',
        ]);

        $trade = \App\Models\TradingJournal::findOrFail($id);
        $exitPrice = $request->exit_price;

        // --- LOGIKA MATEMATIKA TRADING ---
        // Persentase perubahan harga
        if ($trade->type === 'long') {
            $priceChangePercent = (($exitPrice - $trade->entry_price) / $trade->entry_price);
        } else {
            $priceChangePercent = (($trade->entry_price - $exitPrice) / $trade->entry_price);
        }

        // Hitung P&L Dolar: Margin * Leverage * % Perubahan
        $finalPnl = $trade->margin * $trade->leverage * $priceChangePercent;

        // Update data dan tutup posisi
        $trade->update([
            'exit_price' => $exitPrice,
            'final_pnl'  => $finalPnl,
            'status'     => 'closed', // Pastikan ada kolom status di DB
        ]);

        return redirect()->route('journal.index')->with('success', 'Position Closed! P&L: $' . round($finalPnl, 2));
    }
    public function edit($id)
    {
        // Cari data trade yang mau di-close
        $trade = \App\Models\TradingJournal::findOrFail($id);

        // Kirim ke view close.blade.php (view yang lo tunjukin tadi)
        return view('pages.journal.close', compact('trade'));
    }
}
