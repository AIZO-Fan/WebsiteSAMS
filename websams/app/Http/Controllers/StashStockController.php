<?php

namespace App\Http\Controllers;

use App\Models\StashStock;
use Illuminate\Http\Request;

class StashStockController extends Controller
{
    public function index()
    {
        $stocks = StashStock::with('item')->get();
        return view('stash.index', compact('stocks'));
    }

    public function show(StashStock $stashStock)
    {
        return view('stash.show', compact('stashStock'));
    }
}
