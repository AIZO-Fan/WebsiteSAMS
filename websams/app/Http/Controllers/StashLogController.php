<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StashStock;
use App\Models\StashLog;
use Illuminate\Http\Request;

class StashLogController extends Controller
{
    // =========================
    // DEPOSIT PAGE
    // =========================
    public function deposit()
    {
        $logs = StashLog::with('item', 'user')
            ->where('type', 'deposit')
            ->latest()
            ->get();

        $stocks = StashStock::with('item')->get();
        $items = Item::all();

        return view('stash.index', compact('logs', 'stocks', 'items'));
    }

    // =========================
    // WITHDRAW PAGE
    // =========================
    public function withdraw()
    {
        $logs = StashLog::with('item', 'user')
            ->where('type', 'withdraw')
            ->latest()
            ->get();

        $stocks = StashStock::with('item')->get();
        $items = Item::all();

        return view('stash.index', compact('logs', 'stocks', 'items'));
    }

    // =========================
    // STORE (DEPOSIT & WITHDRAW)
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:deposit,withdraw',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable'
        ]);

        $stock = StashStock::firstOrCreate(
            ['item_id' => $request->item_id],
            ['total_stock' => 0]
        );

        // 🔥 VALIDASI STOCK (ANTI MINUS)
        if ($request->type == 'withdraw' && $stock->total_stock < $request->quantity) {
            return back()->with('error', 'Stock tidak cukup!');
        }

        // 🔥 SIMPAN LOG
        $log = StashLog::create([
            'item_id' => $request->item_id,
            'user_id' => auth()->id(),
            'type' => $request->type,
            'quantity' => $request->quantity,
            'description' => $request->description,
        ]);

        // 🔥 UPDATE STOCK
        if ($request->type == 'deposit') {
            $stock->increment('total_stock', $request->quantity);
        } else {
            $stock->decrement('total_stock', $request->quantity);
        }

        return back()->with('success', 'Berhasil disimpan');
    }

    // =========================
    // DELETE LOG (BALIKIN STOCK)
    // =========================
    public function destroy(StashLog $stashLog)
    {
        $stock = StashStock::where('item_id', $stashLog->item_id)->first();

        if ($stock) {
            // 🔥 BALIKIN STOCK
            if ($stashLog->type == 'deposit') {
                $stock->decrement('total_stock', $stashLog->quantity);
            } else {
                $stock->increment('total_stock', $stashLog->quantity);
            }
        }

        $stashLog->delete();

        return back()->with('success', 'Log berhasil dihapus');
    }
}
