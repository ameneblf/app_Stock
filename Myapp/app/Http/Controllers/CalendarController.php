<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;

class CalendarController extends Controller
{
    public function index()
    {
        // جيب جميع الحركات مع المنتج
        $movements = StockMovement::with('product')
            ->whereIn('type', ['IN', 'OUT'])
            ->get();

        // المنتجات اللي وصلات للـ minimum
        $lowStockProducts = Product::whereColumn('quantity', '<=', 'minimum_quantity')
            ->where('status', 1)
            ->get();

        // بناء events للـ calendar
        $events = collect();

        // ── Stock IN (أخضر) ──────────────────────────────────────────────────
        foreach ($movements->where('type', 'IN') as $m) {
            $date = optional($m->date_entre_stock)->format('Y-m-d')
                  ?? $m->created_at->format('Y-m-d');

            $events->push([
                'id'          => 'in-' . $m->id,
                'calendarId'  => 'IN',
                'title'       => ($m->product->name ?? '—') . ' +' . $m->quantity,
                'category'    => 'allday',
                'start'       => $date,
                'end'         => $date,
                'bgColor'     => '#51bb25',
                'borderColor' => '#3d8f1c',
                'color'       => '#ffffff',
                'raw'         => [
                    'type'       => 'IN',
                    'product'    => $m->product->name ?? '—',
                    'quantity'   => $m->quantity,
                    'bon'        => $m->bon_number ?? '—',
                    'user'       => $m->user->name ?? '—',
                ],
            ]);
        }

        // ── Stock OUT (أحمر) ─────────────────────────────────────────────────
        foreach ($movements->where('type', 'OUT') as $m) {
            $date = optional($m->date_sortee_stock)->format('Y-m-d')
                  ?? $m->created_at->format('Y-m-d');

            $events->push([
                'id'          => 'out-' . $m->id,
                'calendarId'  => 'OUT',
                'title'       => ($m->product->name ?? '—') . ' -' . $m->quantity,
                'category'    => 'allday',
                'start'       => $date,
                'end'         => $date,
                'bgColor'     => '#dc3545',
                'borderColor' => '#a71d2a',
                'color'       => '#ffffff',
                'raw'         => [
                    'type'        => 'OUT',
                    'product'     => $m->product->name ?? '—',
                    'quantity'    => $m->quantity,
                    'bon'         => $m->bon_number ?? '—',
                    'block'       => $m->block_number ?? '—',
                    'price_total' => $m->price_total ?? '—',
                    'price_paid'  => $m->price_paid ?? '—',
                    'price_rest'  => $m->price_rest ?? '—',
                    'user'        => $m->user->name ?? '—',
                ],
            ]);
        }

        // ── Low Stock Alerts (برتقالي) ────────────────────────────────────────
        $today = now()->format('Y-m-d');
        foreach ($lowStockProducts as $p) {
            $events->push([
                'id'          => 'low-' . $p->id,
                'calendarId'  => 'LOW',
                'title'       => '⚠ ' . $p->name . ' — stock bas (' . $p->quantity . ')',
                'category'    => 'allday',
                'start'       => $today,
                'end'         => $today,
                'bgColor'     => '#ffc107',
                'borderColor' => '#d39e00',
                'color'       => '#212529',
                'raw'         => [
                    'type'    => 'LOW',
                    'product' => $p->name,
                    'stock'   => $p->quantity,
                    'min'     => $p->minimum_quantity,
                ],
            ]);
        }

        return view('calendar.index', [
            'events' => $events->values()->toJson(),
        ]);
    }
}