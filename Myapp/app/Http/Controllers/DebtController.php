<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;

class DebtController extends Controller
{
    public function index()
    {
        $debts = StockMovement::with(['product.category', 'user'])
            ->where('type', 'OUT')
            ->where('price_rest', '>', 0)
            ->latest()
            ->get();

        $totalRest = $debts->sum('price_rest');
        $totalPaid = $debts->sum('price_paid');
        $totalPrice = $debts->sum('price_total');

        return view('debts.index', compact('debts', 'totalRest', 'totalPaid', 'totalPrice'));
    }
}
