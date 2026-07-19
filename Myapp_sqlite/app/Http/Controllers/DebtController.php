<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use App\Models\User;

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
        $totalRestShort = $this->compactAmount($totalRest);
        $totalPaidShort = $this->compactAmount($totalPaid);
        $totalPriceShort = $this->compactAmount($totalPrice);
        $products = Product::whereIn('id', $debts->pluck('product_id')->filter()->unique())
            ->orderBy('name')
            ->get();
        $users = User::whereIn('id', $debts->pluck('user_id')->filter()->unique())
            ->orderBy('name')
            ->get();

        return view('debts.index', compact(
            'debts',
            'products',
            'users',
            'totalRest',
            'totalPaid',
            'totalPrice',
            'totalRestShort',
            'totalPaidShort',
            'totalPriceShort'
        ));
    }

    private function compactAmount(float|int $value): string
    {
        $abs = abs((float) $value);

        if ($abs >= 1000000) {
            return $this->formatCompactNumber($value / 1000000) . 'M';
        }

        if ($abs >= 1000) {
            return $this->formatCompactNumber($value / 1000) . 'K';
        }

        return number_format((float) $value, 2, ',', ' ');
    }

    private function formatCompactNumber(float $value): string
    {
        $formatted = abs($value) >= 100
            ? number_format($value, 0, ',', ' ')
            : number_format($value, 1, ',', ' ');

        return rtrim(rtrim($formatted, '0'), ',');
    }
}
