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
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalQuantity',
            'lowStock',
            'recentMovements'
        ));
    }
}