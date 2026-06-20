<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts   = Product::count();
        $totalCategories = Category::count();
        $totalQuantity   = Product::sum('quantity');
        $lowStock        = Product::whereColumn('quantity', '<=', 'minimum_quantity')->count();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->latest()
            ->take(6)
            ->get();

        // Chart: last 7 days IN vs OUT
        $chartLabels = [];
        $chartIn     = [];
        $chartOut    = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->format('d M');

            $chartIn[] = StockMovement::where('type', 'IN')
                ->whereDate('created_at', $date)
                ->sum('quantity');

            $chartOut[] = StockMovement::where('type', 'OUT')
                ->whereDate('created_at', $date)
                ->sum('quantity');
        }

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalQuantity',
            'lowStock',
            'recentMovements',
            'chartLabels',
            'chartIn',
            'chartOut'
        ));
    }
}